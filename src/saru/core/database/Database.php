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

namespace saru\core\database;

use Minestrate\ClientInterface as MinestrateClient;
use Minestrate\MinestrateClient as MinestrateClientImpl;
use pocketmine\utils\Config;
use RuntimeException;
use saru\core\database\provider\IProvider;
use saru\core\database\provider\mysql\MySQLProvider;
use saru\core\database\provider\redis\RedisProvider;
use saru\core\database\provider\rest\RESTProvider;

use function trim;

/**
 * Central database / external-service registry.
 *
 * Initialise once via {@link init()} — afterwards any code can
 * obtain the active provider or orchestrator through the static
 * getters.
 */
final class Database
{
    private static ?IProvider $provider = null;
    private static ?MinestrateClient $orchestrator = null;
    private static bool $initialized = false;

    /** @throws RuntimeException */
    public static function init(Config $config): void
    {
        if (self::$initialized) {
            return;
        }

        self::$provider      = self::createProvider($config);
        self::$orchestrator  = self::createOrchestrator($config);
        self::$initialized   = true;
    }

    public static function getProvider(): ?IProvider
    {
        return self::$provider;
    }

    public static function getOrchestrator(): ?MinestrateClient
    {
        return self::$orchestrator;
    }

    public static function isInitialized(): bool
    {
        return self::$initialized;
    }

    //  Factory methods

    /** @throws RuntimeException */
    private static function createProvider(Config $config): IProvider
    {
        $type = trim((string) $config->get('db_type'));
        if ($type === '') {
            throw new RuntimeException('Database type not specified in config.yml');
        }

        return match ($type) {
            'rest'  => self::createRestProvider($config),
            'mysql' => self::createMySQLProvider($config),
            'redis' => self::createRedisProvider($config),
            default => throw new RuntimeException("Unsupported database type: $type"),
        };
    }

    private static function createRestProvider(Config $config): IProvider
    {
        $host   = (string) $config->getNested('database.rest.host');
        $apiKey = (string) $config->getNested('database.rest.api_key');
        $port   = (int) $config->getNested('database.rest.port', 8080);

        if ($host === '') {
            throw new RuntimeException('REST provider host not configured');
        }

        $provider = new RESTProvider($host, $apiKey, $port);

        if (!$provider->getConnectionState()) {
            throw new RuntimeException("REST provider unreachable: {$host}:{$port}");
        }

        return $provider;
    }

    private static function createMySQLProvider(Config $config): IProvider
    {
        return new MySQLProvider(
            (string) $config->getNested('database.mysql.host'),
            (string) $config->getNested('database.mysql.username'),
            (string) $config->getNested('database.mysql.password'),
            (string) $config->getNested('database.mysql.schema'),
        );
    }

    private static function createRedisProvider(Config $config): IProvider
    {
        return new RedisProvider(
            (string) $config->getNested('database.redis.host'),
            (int) $config->getNested('database.redis.port', 6379),
        );
    }

    private static function createOrchestrator(Config $config): ?MinestrateClient
    {
        $host  = (string) $config->getNested('minestrate.host', '');
        $token = (string) $config->getNested('minestrate.token', '');

        if ($host === '' || $token === '') {
            return null;
        }

        return new MinestrateClientImpl($host, $token);
    }
}
