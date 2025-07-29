<?php

declare(strict_types=1);

namespace saru\core\database\provider\mysql;

use poggit\libasynql\DataConnector;
use poggit\libasynql\libasynql;
use saru\core\Core;
use saru\core\database\provider\Provider;
use saru\core\utils\Promise;

final class MySQLProvider extends Provider {

	private DataConnector $connector;
	private array $cache = [];

	public function __construct(
		string $host,
		string $username,
		string $password,
		string $databaseName,
	) {
		parent::__construct();

		$this->connector = libasynql::create(Core::getInstance(), [
			"type" => "mysql",
			"mysql" => [
				"host" => $host,
				"username" => $username,
				"password" => $password,
				"schema" => $databaseName,
			]
		], ["mysql" => "mysql.sql"], true);
	}

	public function getConnector(): DataConnector {
		return $this->connector;
	}

	public function execute(string $query, array $params = [], string $mode = 'select'): Promise {
		return match (strtolower($mode)) {
			'select' => $this->executeSelect($query, $params),
			'insert' => $this->executeInsert($query, $params),
			'change' => $this->executeChange($query, $params),
			'generic' => $this->executeGeneric($query, $params),
			'multi' => $this->executeMulti($query, $params),
			'raw' => $this->executeRaw($query, $params),
			default => throw new \InvalidArgumentException("Unknown execution mode: $mode"),
		};
	}

	private function executeSelect(string $query, array $params = []): Promise {
		return $this->runQuery('executeSelect', $query, $params);
	}

	private function executeInsert(string $query, array $params = []): Promise {
		return $this->runQuery('executeInsert', $query, $params);
	}

	private function executeChange(string $query, array $params = []): Promise {
		return $this->runQuery('executeChange', $query, $params);
	}

	private function executeGeneric(string $query, array $params = []): Promise {
		return $this->runQuery('executeGeneric', $query, $params);
	}

	private function executeMulti(string $query, array $params = []): Promise {
		return $this->runQuery('executeMulti', $query, $params);
	}

	private function executeRaw(string $query, array $params = []): Promise {
		return $this->runQuery('executeImplRaw', $query, $params);
	}

	private function runQuery(string $method, string $query, array $params): Promise {
		return new Promise(function ($resolve, $reject) use ($method, $query, $params) {
			try {
				$this->connector->{$method}($query, $params,
					function ($result) use ($resolve) {
						$resolve($result);
					},
					function (\Throwable $e) use ($query, $reject, $method) {
						error_log("[$method] Query failed: $query - " . $e->getMessage());
						$reject($e);
					}
				);
			} catch (\Throwable $e) {
				error_log("[$method] Exception caught during query: $query - " . $e->getMessage());
				$reject($e);
			}
		});
	}

	public function executeCached(string $cacheKey, string $query, array $params, callable $transform): void {
		$this->executeSelect($query, $params)->then(
			fn($result) => $this->cache[$cacheKey] = $transform($result),
			fn($e) => [
				error_log("Cache query failed for $cacheKey: " . $e->getMessage()),
				$this->cache[$cacheKey] = null
			]
		);
	}

	public function getCached(string $cacheKey) {
		return $this->cache[$cacheKey] ?? null;
	}

	public function close(): void {
		$this->connector->close();
	}

	public function __destruct() {
		$this->close();
	}

	public function getConnectionState(): bool
	{
		// libasynql does not provide explicit connection indicators,
		// we return true if the object is present.
		return isset($this->connector);
	}

	public function reconnect(): bool
	{
		// In libasynql, there is no official mechanism for reconnecting
		// on the fly without restarting or relaunching an instance of the connector.
		// So here we simply return true;
		return true;
	}
}