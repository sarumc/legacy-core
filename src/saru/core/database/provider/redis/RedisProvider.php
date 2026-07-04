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

namespace saru\core\database\provider\redis;

use Redis;
use RuntimeException;
use saru\core\database\provider\Provider;

use function is_array;
use function method_exists;

class RedisProvider extends Provider
{
    private ?Redis $connection = null;

    public function __construct(
        private readonly string $host,
        private readonly int    $port = 6379,
    ) {
        parent::__construct();
        $this->connection = new Redis();
        $this->connection->connect($this->host, $this->port);
    }

    public function getConnectionState(): bool
    {
        return $this->connection !== null && $this->connection->ping();
    }

    /**
     * Execute a Redis command and return the result as rows.
     *
     * If the Redis result is already an array of associative arrays,
     * it is returned as-is.  Scalar results are wrapped in a single row.
     */
    public function executeSelect(string $query, array $parameters = []): array
    {
        $result = $this->execute($query, $parameters);
        if ($result === null || $result === false) {
            return [];
        }
        if (is_array($result) && !empty($result) && is_array($result[0] ?? null)) {
            return $result;
        }
        return [$result];
    }

    /**
     * Execute a Redis write command and return [result, 1].
     */
    public function executeInsert(string $query, array $parameters = []): array
    {
        $result = $this->execute($query, $parameters);
        return [(int) $result, 1];
    }

    /**
     * Execute a Redis mutation and return the result cast to int.
     */
    public function executeChange(string $query, array $parameters = []): int
    {
        return (int) $this->execute($query, $parameters);
    }

    /**
     * Execute a generic Redis command and return whether it succeeded.
     */
    public function executeGeneric(string $query, array $parameters = []): bool
    {
        return (bool) $this->execute($query, $parameters);
    }

    /**
     * Low-level Redis command execution.
     *
     * The "query" is the Redis method name (e.g. "hGet", "set").
     */
    private function execute(string $query, array $parameters = []): mixed
    {
        if (!$this->connection) {
            throw new RuntimeException('Redis connection is not established');
        }

        if (method_exists($this->connection, $query)) {
            return $this->connection->$query(...$parameters);
        }

        throw new RuntimeException('Method ' . $query . ' does not exist in Redis class');
    }

    public function reconnect(): bool
    {
        $this->close();
        $this->connection = new Redis();
        return $this->connection->connect($this->host, $this->port);
    }

    public function close(): void
    {
        $this->connection?->close();
    }

    public function __destruct()
    {
        $this->close();
        $this->connection = null;
    }
}
