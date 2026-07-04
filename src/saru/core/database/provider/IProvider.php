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

namespace saru\core\database\provider;

interface IProvider
{
    /**
     * Check whether the underlying connection is alive.
     */
    public function getConnectionState(): bool;

    /**
     * Execute a named SELECT-like query.
     *
     * @param string               $query      Named query key (e.g. "player.check")
     * @param array<string, mixed> $parameters Bound parameters
     * @return array<int, array<string, mixed>> Result rows
     */
    public function executeSelect(string $query, array $parameters = []): array;

    /**
     * Execute a named INSERT-like query.
     *
     * @param string               $query      Named query key
     * @param array<string, mixed> $parameters Bound parameters
     * @return array{0: int, 1: int} [insertId, affectedRows]
     */
    public function executeInsert(string $query, array $parameters = []): array;

    /**
     * Execute a named UPDATE / DELETE query.
     *
     * @param string               $query      Named query key
     * @param array<string, mixed> $parameters Bound parameters
     * @return int Affected rows count
     */
    public function executeChange(string $query, array $parameters = []): int;

    /**
     * Execute a generic named query (DDL, etc.).
     *
     * @param string               $query      Named query key
     * @param array<string, mixed> $parameters Bound parameters
     * @return bool Whether the query succeeded
     */
    public function executeGeneric(string $query, array $parameters = []): bool;

    /**
     * Attempt to reconnect to the data source.
     */
    public function reconnect(): bool;

    /**
     * Close the connection and release resources.
     */
    public function close(): void;
}
