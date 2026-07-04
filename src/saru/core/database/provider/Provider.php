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
 * Project made by SaruTeam for PocketMine-PM servers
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

use pocketmine\Server;
use pocketmine\utils\TextFormat;

use function end;
use function explode;
use function get_class;

abstract class Provider implements IProvider
{
    public function __construct()
    {
        Server::getInstance()->getLogger()->info("[SARU] Provider " . TextFormat::GREEN . $this . TextFormat::RESET . " started");
    }

    public function __destruct()
    {
        Server::getInstance()->getLogger()->info("[SARU] Provider " . TextFormat::GREEN . $this . TextFormat::RESET . " stopped");
    }

    abstract public function getConnectionState(): bool;
    abstract public function executeSelect(string $query, array $parameters = []): array;
    abstract public function executeInsert(string $query, array $parameters = []): array;
    abstract public function executeChange(string $query, array $parameters = []): int;
    abstract public function executeGeneric(string $query, array $parameters = []): bool;

    abstract public function reconnect(): bool;
    abstract public function close(): void;

    public function __toString(): string
    {
        $arr = explode("\\", get_class($this));
        return end($arr);
    }
}
