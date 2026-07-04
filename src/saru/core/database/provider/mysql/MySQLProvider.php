<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\database\provider\mysql;

use http\Exception\InvalidArgumentException;
use poggit\libasynql\DataConnector;
use poggit\libasynql\libasynql;
use saru\core\Core;
use saru\core\database\provider\Provider;

use function microtime;
use function strlen;
use function substr;

final class MySQLProvider extends Provider
{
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

    public function getConnector(): DataConnector
    {
        return $this->connector;
    }

    public function execute(string $query, array $parameters = []): mixed
    {
        throw new InvalidArgumentException(
            "The execute() method is deprecated in the MySQLProvider class and should not be used. " .
            "Please use one of the specific query methods instead:\n" .
            "- executeSelect(\$queryName, \$parameters) for SELECT queries - returns array of rows\n" .
            "- executeInsert(\$queryName, \$parameters) for INSERT queries - returns [insertId, affectedRows]\n" .
            "- executeChange(\$queryName, \$parameters) for UPDATE/DELETE queries - returns affected rows count\n" .
            "- executeGeneric(\$queryName, \$parameters) for other queries (CREATE TABLE, etc.) - returns boolean\n" .
            "Query attempted: " . substr($query, 0, 100) . (strlen($query) > 100 ? "..." : "")
        );
    }

    public function executeSelect(string $queryName, array $parameters = []): array
    {
        $result = null;
        $error = null;
        $completed = false;

        $this->connector->executeSelect(
            $queryName,
            $parameters,
            function (array $resultRows) use (&$result, &$completed) {
                $result = $resultRows;
                $completed = true;
            },
            function ($sqlError) use (&$error, &$completed, $queryName) {
                $error = "SELECT query '$queryName' failed: " . $sqlError->getMessage();
                $completed = true;
            }
        );

        // Wait for the async operation to complete
        while (!$completed) {
            // This allows other async operations to continue while we wait
            \pocketmine\Server::getInstance()->getTickSleeper()->sleepUntil(microtime(true) + 0.001);
        }

        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        return $result ?? [];
    }

    public function executeInsert(string $queryName, array $parameters = []): array
    {
        $insertId = null;
        $affectedRows = null;
        $error = null;
        $completed = false;

        $this->connector->executeInsert(
            $queryName,
            $parameters,
            function (int $id, int $affected) use (&$insertId, &$affectedRows, &$completed) {
                $insertId = $id;
                $affectedRows = $affected;
                $completed = true;
            },
            function ($sqlError) use (&$error, &$completed, $queryName) {
                $error = "INSERT query '$queryName' failed: " . $sqlError->getMessage();
                $completed = true;
            }
        );

        // Wait for the async operation to complete
        while (!$completed) {
            \pocketmine\Server::getInstance()->getTickSleeper()->sleepUntil(microtime(true) + 0.001);
        }

        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        return [$insertId, $affectedRows];
    }

    public function executeChange(string $queryName, array $parameters = []): int
    {
        $affectedRows = null;
        $error = null;
        $completed = false;

        $this->connector->executeChange(
            $queryName,
            $parameters,
            function (int $affected) use (&$affectedRows, &$completed) {
                $affectedRows = $affected;
                $completed = true;
            },
            function ($sqlError) use (&$error, &$completed, $queryName) {
                $error = "CHANGE query '$queryName' failed: " . $sqlError->getMessage();
                $completed = true;
            }
        );

        // Wait for the async operation to complete
        while (!$completed) {
            \pocketmine\Server::getInstance()->getTickSleeper()->sleepUntil(microtime(true) + 0.001);
        }

        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        return $affectedRows ?? 0;
    }

    public function executeGeneric(string $queryName, array $parameters = []): bool
    {
        $success = false;
        $error = null;
        $completed = false;

        $this->connector->executeGeneric(
            $queryName,
            $parameters,
            function () use (&$success, &$completed) {
                $success = true;
                $completed = true;
            },
            function ($sqlError) use (&$error, &$completed, $queryName) {
                $error = "GENERIC query '$queryName' failed: " . $sqlError->getMessage();
                $completed = true;
            }
        );

        // Wait for the async operation to complete
        while (!$completed) {
            \pocketmine\Server::getInstance()->getTickSleeper()->sleepUntil(microtime(true) + 0.001);
        }

        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        return $success;
    }

    public function close(): void
    {
        $this->connector->close();
    }

    public function __destruct()
    {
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
