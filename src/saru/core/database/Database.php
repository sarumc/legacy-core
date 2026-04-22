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

use Exception;
use pocketmine\utils\Config;
use RuntimeException;
use saru\core\database\provider\IProvider;
use saru\core\database\provider\mysql\MySQLProvider;
use saru\core\database\provider\redis\RedisProvider;
use saru\core\database\provider\rest\RESTProvider;
use saru\core\utils\Internet;
use function trim;

class Database {

	/** @throws Exception */
	public function init(Config $config) : IProvider {
		$type = trim((string) $config->get("db_type"));
		if ($type === "") {
			throw new Exception("Database type not specified in config.yml");
		}

		$providers = [
			'rest' => fn() => $this->initRestProvider($config),
			'mysql' => fn() => $this->initMySQLProvider($config),
			'redis' => fn() => $this->initRedisProvider($config),
		];

		if (!isset($providers[$type])) {
			throw new RuntimeException("Unsupported database type: $type");
		}

		return $providers[$type]();
	}

	private function initRestProvider(Config $config) : IProvider {
		$restConfig = [
			'host' => (string) $config->getNested("database.rest.host"),
			'api_key' => (string) $config->getNested("database.rest.api_key"),
			'port' => (int) $config->getNested("database.rest.port"),
		];

		if (!Internet::isOnline($restConfig["host"])) {
			throw new RuntimeException("REST database provider is unreachable: {$restConfig['host']}");
		}

		return new RESTProvider($restConfig["host"], $restConfig["api_key"], $restConfig["port"]);
	}

	private function initMySQLProvider(Config $config) : IProvider {
		$mysqlConfig = [
			'host' => (string) $config->getNested("database.mysql.host"),
			'username' => (string) $config->getNested("database.mysql.username"),
			'password' => (string) $config->getNested("database.mysql.password"),
			'schema' => (string) $config->getNested("database.mysql.schema")
		];

		return new MySQLProvider(
			$mysqlConfig["host"], $mysqlConfig["username"],
			$mysqlConfig["password"], $mysqlConfig["schema"]
		);
	}

	private function initRedisProvider(Config $config) : IProvider {
		$redisConfig = [
			'host' => (string) $config->getNested("database.redis.host"),
			'port' => (int) $config->getNested("database.redis.port")
		];

		return new RedisProvider($redisConfig["host"], $redisConfig["port"]);
	}
}
