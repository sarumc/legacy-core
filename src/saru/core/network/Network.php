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

namespace saru\core\network;

use Minestrate\Models\Server as MinestrateServer;
use Minestrate\Models\ServerState;
use pocketmine\Server;
use saru\core\database\Database;
use saru\core\player\CustomPlayer;

use function count;
use function str_starts_with;
use function strlen;
use function strtolower;

use const PHP_INT_MAX;

/**
 * Network-wide player utilities.
 *
 * Local players come from PocketMine.  Remote player
 * counts are aggregated from the Minestrate orchestrator.
 */
final class Network
{
    /**
     * All online players on this server instance.
     *
     * @return CustomPlayer[]
     */
    public static function getOnlinePlayers(): array
    {
        $players = [];
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            if ($player instanceof CustomPlayer) {
                $players[] = $player;
            }
        }
        return $players;
    }

    /**
     * Number of players online on this local server.
     */
    public static function getLocalPlayerCount(): int
    {
        return count(self::getOnlinePlayers());
    }

    /**
     * Find an online player on this server by name prefix
     * (case-insensitive).  Returns the closest match or null.
     *
     * Only searches the local server — remote Minestrate
     * servers do not expose individual player objects.
     */
    public static function getOnlinePlayerByPrefix(string $name): ?CustomPlayer
    {
        $name            = strtolower($name);
        $bestMatch       = null;
        $bestMatchLength = PHP_INT_MAX;

        foreach (self::getOnlinePlayers() as $player) {
            $playerName = strtolower($player->getName());
            if (!str_starts_with($playerName, $name)) {
                continue;
            }

            $matchLength = strlen($playerName) - strlen($name);
            if ($matchLength < $bestMatchLength) {
                $bestMatch       = $player;
                $bestMatchLength = $matchLength;
                if ($matchLength === 0) {
                    break;
                }
            }
        }

        return $bestMatch;
    }

    /**
     * Total players across the entire network.
     *
     * Sums local players + player counts from every running
     * Minestrate-managed game server.
     */
    public static function getNetworkPlayerCount(): int
    {
        return self::getLocalPlayerCount() + self::getRemotePlayerCount();
    }

    /**
     * Player count on remote Minestrate game servers only.
     */
    public static function getRemotePlayerCount(): int
    {
        $total = 0;
        foreach (self::getRemoteServers() as $server) {
            $total += $server->players;
        }
        return $total;
    }

    /**
     * All running remote Minestrate servers.
     *
     * @return MinestrateServer[]
     */
    public static function getRemoteServers(): array
    {
        $orchestrator = Database::getOrchestrator();
        if ($orchestrator === null) {
            return [];
        }

        try {
            $list = $orchestrator->listServers();
        } catch (\Throwable) {
            return [];
        }

        $running = [];
        foreach ($list->servers as $server) {
            if ($server->state !== ServerState::Stopped) {
                $running[] = $server;
            }
        }

        return $running;
    }

    /**
     * Per-server player counts (server ID → count).
     *
     * Includes the local server as "local".
     *
     * @return array<string, int>
     */
    public static function getServerPlayerCounts(): array
    {
        $counts = [
            'local' => self::getLocalPlayerCount(),
        ];

        foreach (self::getRemoteServers() as $server) {
            $counts[$server->id] = $server->players;
        }

        return $counts;
    }


    /**
     * Look up a player by name from the REST database.
     *
     * Returns the raw player row, or an empty array if not found.
     *
     * @return array<string, mixed>
     */
    public static function getOfflinePlayerInformation(string $name): array
    {
        $provider = Database::getProvider();
        if ($provider === null) {
            return [];
        }
        return $provider->executeSelect('player.offline', [
            'name' => $name,
        ])[0] ?? [];
    }


    /**
     * Average ping across all online players on this server.
     */
    public static function getAveragePing(): int
    {
        $players = self::getOnlinePlayers();
        if (count($players) === 0) {
            return 0;
        }

        $total = 0;
        foreach ($players as $player) {
            $total += $player->getNetworkSession()->getPing();
        }

        return (int) ($total / count($players));
    }

    /**
     * Get a specific player's ping in milliseconds.
     */
    public static function getPlayerPing(CustomPlayer $player): int
    {
        return $player->getNetworkSession()->getPing();
    }


    /**
     * Transfer a player to another server by address:port.
     */
    public static function transferToServer(CustomPlayer $player, string $address, int $port): void
    {
        $player->transfer($address, $port);
    }

    /**
     * Send all online local players to another server.
     */
    public static function transferAllToServer(string $address, int $port): void
    {
        foreach (self::getOnlinePlayers() as $player) {
            self::transferToServer($player, $address, $port);
        }
    }

    /**
     * Transfer a player to a Minestrate-managed game server
     * by its orchestrator server ID.
     */
    public static function transferToGameServer(CustomPlayer $player, string $serverId): void
    {
        $orchestrator = Database::getOrchestrator();
        if ($orchestrator === null) {
            return;
        }

        try {
            $server = $orchestrator->getServer($serverId);
        } catch (\Throwable) {
            return;
        }

        self::transferToServer($player, $server->address, $server->port);
    }


    /**
     * Send a message to every online player on this server.
     */
    public static function broadcast(string $message): void
    {
        foreach (self::getOnlinePlayers() as $player) {
            $player->sendMessage($message);
        }
    }

    /**
     * Send a localized message to every online player on this server.
     */
    public static function broadcastLocalized(string $key, array $params = []): void
    {
        foreach (self::getOnlinePlayers() as $player) {
            $player->sendLocalizedMessage($key, params: $params);
        }
    }
}
