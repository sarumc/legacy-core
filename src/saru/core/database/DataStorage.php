<?php

declare(strict_types=1);

namespace saru\core\database;

use pocketmine\Server;
use saru\core\database\provider\IProvider;
use saru\core\database\provider\mysql\MySQLProvider;
use vennv\vapm\Async;
use vennv\vapm\EventLoop;
use vennv\vapm\FiberManager;
use vennv\vapm\Promise;

/**
 * DataStorage is a final class responsible for managing structured data with nested key support and asynchronous operations.
 * The class integrates provider mechanisms and allows for encoding and decoding stored data.
 */
final class DataStorage {

    private const LIMIT_DATA = 4294967295;
    private array $data = [];

    private ?Async $promise = null;

    public function __construct(
        private readonly string     $name,
        private readonly ?IProvider $provider = null,
        private readonly mixed      $hashData = false,
    ){}

    public function getName(): string {
        return $this->name;
    }

    public function getProvider(): IProvider {
        return $this->provider;
    }

    public function getAll(): \Generator {
        foreach ($this->data as $key => $value) {
            yield $key => $value;
        }
    }

    public function setData(array $data): void {
        $this->data = $data;
    }

    public function reload(): void {
        $this->data = [];
    }

    public function getAsync(string $key, mixed $default = null): Async {
        return new Async(function () use ($key, $default): mixed {
            $data = $this->data[$key] ?? $default;
            if ($data === $default) $data = Async::await(Async::await($this->loadDataByKey($key, $default)));
            return $data;
        });
    }

    public function get(string $key, mixed $default = null): mixed {
        return $this->data[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void {
        $this->data[$key] = $value;
    }

    public function addData(array $data): void {
        $this->data = array_merge($this->data, $data);
    }

    public function removeData(array $data): void {
        $this->data = array_diff($this->data, $data);
    }

    public function clearData(): void {
        $this->data = [];
    }

    /**
     * @param string $key
     * @param $value
     * @return Promise
     * @throws \Throwable
     */
    public function setNestedAsync(string $key, $value): Promise {
        return Promise::c(function ($resolve, $reject) use ($key, $value) {
            try {
                $keys = explode('.', $key);
                $data = &$this->data;
                foreach ($keys as $key) {
                    $data = &$data[$key];
                    FiberManager::wait();
                }
                $data = $value;
                $resolve(true);
            } catch (\Exception $e) {
                $reject($e);
            }
        });
    }

    /**
     * @param string $key
     * @param mixed|null $default
     * @return Async
     * @throws \Throwable
     */
    public function getNestedAsync(string $key, mixed $default = null): Async {
        return new Async(function () use ($key, $default): mixed {
            $keys = explode('.', $key);
            $keyFirst = explode('.', $key)[0];
            $data = $this->data[$keyFirst] ?? $default;
            if ($data === $default) Async::await($this->loadDataByKey($keyFirst, $default));
            $data = &$this->data;
            foreach ($keys as $key) {
                if (!isset($data[$key])) return $default;
                $data = $data[$key];
                FiberManager::wait();
            }
            return $data;
        });
    }

    /**
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public function getNested(string $key, mixed $default = null): mixed {
        $keys = explode('.', $key);
        $data = $this->data[$keys[0]] ?? $default;
        if ($data === $default) $data = $this->get($keys[0], $default);
        foreach ($keys as $key) {
            if (!isset($data[$key])) return $default;
            $data = $data[$key];
        }
        return $data;
    }

    /**
     * @param string $key
     * @param $value
     * @return void
     */
    public function setNested(string $key, $value): void {
        $keys = explode('.', $key);
        $data = &$this->data;
        foreach ($keys as $key) $data = &$data[$key];
        $data = $value;
    }

    /**
     * @param string $data
     * @return string
     */
    private function encodeData(string $data): string {
        if ($this->hashData === true) {
            return base64_encode(gzcompress($data));
        } elseif (is_callable($this->hashData)) {
            return call_user_func($this->hashData, $data);
        }
        return $data;
    }

    /**
     * @param string $data
     * @return string
     */
    private function decodeData(string $data): string {
        if ($this->hashData === true) {
            return gzuncompress(base64_decode($data));
        } elseif (is_callable($this->hashData)) {
            return call_user_func($this->hashData, $data);
        }
        return $data;
    }

    /**
     * @param string $key
     * @return string
     */
    private function generateKey(string $key): string {
        return md5($key);
    }

    /**
     * Loads data associated with the specified key from the database or returns the default value.
     *
     * @param string $key The key used to identify and retrieve data from the database.
     * @param mixed $default An optional default value to return if the data cannot be retrieved.
     * @return Async An asynchronous result that contains the retrieved data or the default value.
     * @throws \Throwable
     */
    private function loadDataByKey(string $key, mixed $default = null): Async {
        return new Async(function () use ($key, $default): mixed {
            if ($this->provider instanceof MySQLProvider) {
                try {
                    $data = Async::await($this->provider->execute("SELECT * FROM `{$key}`"));
                    if ($data instanceof ResultQuery && $data->getStatus() === "success" && count($data->getResult()) > 0) {
                        $result = array_column($data->getResult(), "value");
                        if (count($result) > 0) {
                            $this->data[$key] = json_decode($this->decodeData(implode("", $result)), true, 512, JSON_THROW_ON_ERROR);
                        }
                        return $this->data[$key];
                    }
                } catch (\Throwable $e) {
                    Server::getInstance()->getLogger()->error($e->getMessage());
                }
            } else {
                throw new \Exception("DataStorage: The database is not supported.");
            }

            return $default;
        });
    }

    /**
     * @return void
     * @throws \Throwable
     */
    public function save(): void
    {
        // ToDo : need to save cache into the correct table
        // At the moment, A LOT of new and useless tables are being created, the goal is to associate the cache with tables and save into them
        // Otherwise, data management will be horrible asf, and since i'm the only one doing it....

        if ($this->provider !== null && $this->promise === null) {
            $this->promise = new Async(function (): void {
                try {
                    foreach ($this->data as $key => $value) {
                        $generateKey = $this->generateKey($key);
                        try {
                            if ($this->provider instanceof MySQLProvider) {
                                Async::await($this->provider->execute("CREATE TABLE IF NOT EXISTS `{$key}` (`key` VARCHAR(255) PRIMARY KEY, `value` LONGTEXT UNIQUE, FULLTEXT (`value`))"));
                            }
                        } catch (\Throwable $e) {
                            Server::getInstance()->getLogger()->error($e->getMessage());
                        }

                        $dataEncoded = $this->encodeData(json_encode($value, JSON_THROW_ON_ERROR));
                        $i = 0;
                        foreach (str_split($dataEncoded, self::LIMIT_DATA) as $data) {
                            $keyData = $generateKey . "_" . $i;
                            try {
                                $result = null;
                                $checkExists = Async::await($this->provider->execute("SELECT * FROM `{$key}` WHERE `key` = '{$keyData}'"));
                                if ($checkExists instanceof ResultQuery && $checkExists->getStatus() === ResultQuery::SUCCESS && is_array($checkExists->getResult()) && count($checkExists->getResult()) > 0) {
                                    $result = Async::await($this->provider->execute("UPDATE `{$key}` SET `value` = '{$data}' WHERE `key` = '{$keyData}'"));
                                } else {
                                    if ($this->provider instanceof MySQLProvider) {
                                        $result = Async::await($this->provider->execute("INSERT IGNORE INTO `{$key}` (`key`, `value`) VALUES ('{$keyData}', '{$data}')"));
                                    }
                                }
                                if ($result instanceof ResultQuery && $result->getStatus() === ResultQuery::ERROR) throw new \Exception($result->getReason());
                            } catch (\Throwable $e) {
                                Server::getInstance()->getLogger()->error($e->getMessage());
                            }
                            $i++;
                        }
                    }
                    Server::getInstance()->getLogger()->debug("DataStorage: The data has been saved successfully.");
                } catch (\Throwable $e) {
                    Server::getInstance()->getLogger()->error($e->getMessage());
                }
            });
        } else {
            if ($this->promise !== null && EventLoop::getQueue($this->promise->getId()) === null) $this->promise = null;
        }
    }

    /**
     * @param string $key
     * @return Async
     * @throws \Throwable
     */
    public function remove(string $key): Async
    {
        return new Async(function () use ($key): bool {
            try {
                if (isset($this->data[$key])) {
                    unset($this->data[$key]);
                } else {
                    $data = Async::await($this->loadDataByKey($key));
                    if ($data !== null) unset($this->data[$key]);
                }
                return true;
            } catch (\Throwable $e) {
                Server::getInstance()->getLogger()->error($e->getMessage());
                return false;
            }
        });
    }

    /**
     * @return Async
     * @throws \Throwable
     */
    public function getAllAsync(): Async
    {
        return new Async(function (): array {
            $handler = [];
            try {
                if ($this->provider !== null) {
                    if ($this->provider instanceof MySQLProvider) {
                        $data = Async::await($this->provider->execute("SHOW TABLES"));
                        if ($data instanceof ResultQuery && $data->getStatus() === ResultQuery::SUCCESS) {
                            $tables = array_column($data->getResult(), "Tables_in_" . $this->provider->getDatabaseName());
                            foreach ($tables as $table) {
                                $data = Async::await($this->provider->execute("SELECT * FROM `{$table}`"));
                                if ($data instanceof ResultQuery && $data->getStatus() === ResultQuery::SUCCESS) {
                                    $result = array_column($data->getResult(), "value");
                                    if (count($result) > 0) {
                                        $handler[$table] = json_decode($this->decodeData(implode("", $result)), true, 512, JSON_THROW_ON_ERROR);
                                    }
                                }
                            }
                        }
                    } else {
                        throw new \Exception("DataStorage: The database is not supported.");
                    }
                }
                Server::getInstance()->getLogger()->debug("DataStorage: The data has been loaded successfully.");
            } catch (\Throwable $e) {
                Server::getInstance()->getLogger()->error($e->getMessage());
            }
            return $handler;
        });
    }

    /**
     * Loads all data asynchronously and logs a debug message upon successful loading.
     *
     * @return Async The asynchronous operation that resolves with the loaded data.
     * @throws \Throwable
     */
    public function loadAllData(): Async
    {
        return new Async(function (): array {
            $this->data = Async::await($this->getAllAsync());
            Server::getInstance()->getLogger()->debug("DataStorage: The data has been loaded successfully.");
            return $this->data;
        });
    }
}