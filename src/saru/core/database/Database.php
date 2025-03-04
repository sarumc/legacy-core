<?php

declare(strict_types=1);

namespace saru\core\database;

use pocketmine\utils\Config;
use saru\core\database\provider\IProvider;
use saru\core\database\provider\mysql\MySQLProvider;
use saru\core\database\provider\redis\RedisProvider;
use saru\core\database\provider\rest\RESTProvider;
use saru\core\utils\Internet;
use RuntimeException;
use Exception;

class Database {

	/** @throws Exception */
	public function init(Config $config): IProvider {
		$type = trim((string) $config->get("db_type"));
		if ($type === "") {
			throw new Exception("Database type not specified in config.yml");
		}

		$providers = [
			'rest' => fn() => $this->initRestProvider($config),
			'mysql' => fn() => $this->initMySQLProvider($config),
			'redis' => fn() => $this->initRedis($config),
		];

		if (!isset($providers[$type])) {
			throw new RuntimeException("Unsupported database type: $type");
		}

		return $providers[$type]();
	}

	private function initRestProvider(Config $config): IProvider {
		$restConfig = [
			'host' => (string) $config->getNested("database.rest.host"),
			'api_key' => (string) $config->getNested("database.rest.api_key"),
			'port' => (int) $config->getNested("database.rest.port"),
		];

		if (!Internet::isOnline($restConfig["host"])) {
			throw new RuntimeException("REST database provider is unreachable: ${restConfig['host']}");
		}

		return new RESTProvider($restConfig["host"], $restConfig["api_key"], $restConfig["port"]);
	}

	private function initMySQLProvider(Config $config): IProvider {
		$mysqlConfig = [
			'host'     => (string) $config->getNested("database.mysql.host"),
			'username' => (string) $config->getNested("database.mysql.username"),
			'password' => (string) $config->getNested("database.mysql.password"),
			'database' => (string) $config->getNested("database.mysql.schema"),
			'port'     => (int)    $config->getNested("database.mysql.port"),
		];

		if (!Internet::isOnline($mysqlConfig["host"])) {
			throw new RuntimeException("MySQL database provider is unreachable: ${mysqlConfig['host']}");
		}

		return new MySQLProvider(
			$mysqlConfig["host"], $mysqlConfig["username"], $mysqlConfig["password"],
			$mysqlConfig["database"], $mysqlConfig["port"]
		);
	}

	private function initRedis(Config $config): IProvider {
		$redisConfig = [
			'host' => (string) $config->getNested("database.redis.host"),
			'port' => (int)    $config->getNested("database.redis.port")
		];

		if(!Internet::isOnline($redisConfig["host"])) {
			throw new RuntimeException("Redis database provider is unreachable: ${redisConfig['host']}");
		}

		return new RedisProvider($redisConfig["host"], $redisConfig["port"]);
	}
}