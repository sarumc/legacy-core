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

namespace saru\core;

use pocketmine\utils\Config;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandLoader;
use saru\core\provider\IProvider;
use saru\core\provider\mysql\MySQLProvider;
use saru\core\provider\rest\RESTProvider;
use saru\core\utils\Internet;

class Core extends PluginBase {
	use SingletonTrait;

	public ?IProvider $provider = null;

	public function onLoad() : void {
		self::setInstance($this);
		$this->saveDefaultConfig();
	}

	public function onEnable() : void {
		$this->loadCommands();

		$config = $this->getConfig();
		$this->provider = $this->initProvider($config);
	}

	private function loadCommands() : void {
		$commandManager = new CommandLoader();
		$commandManager->loadCommands($this);
	}

	private function initProvider(Config $config): IProvider {
		$restConfig = [
			'host' => (string) $config->getNested("database.rest.host"),
			'api_key' => (string) $config->getNested("database.rest.api_key"),
			'port' => (int) $config->getNested("database.rest.port"),
		];

		$mysqlConfig = [
			'host' => (string) $config->getNested("database.mysql.host"),
			'username' => (string) $config->getNested("database.mysql.username"),
			'password' => (string) $config->getNested("database.mysql.password"),
			'database' => (string) $config->getNested("database.mysql.database"),
			'port' => (int) $config->getNested("database.mysql.port"),
		];

		if (Internet::isOnline($restConfig['host'])) {
			return new RESTProvider($restConfig['host'], $restConfig['api_key'], $restConfig['port']);
		}

		// TODO (Alexis): Implémenter Redis et optimiser la gestion des providers
		// if (Redis::isAvailable($redisConfig)) {
		//     return new RedisProvider(...);
		// }

		if (Internet::isOnline($mysqlConfig['host'])) {
			return new MySQLProvider(
				$mysqlConfig['host'],
				$mysqlConfig['username'],
				$mysqlConfig['password'],
				$mysqlConfig['database'],
				$mysqlConfig['port']
			);
		}

		throw new \RuntimeException("Aucun provider de base de données disponible.");
	}

	public function getProvider() : IProvider {
		return $this->provider;
	}
}