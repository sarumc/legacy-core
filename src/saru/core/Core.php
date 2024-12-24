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

use CortexPE\Commando\PacketHooker;
use pocketmine\permission\DefaultPermissions;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandListener;
use saru\core\command\CommandLoader;
use saru\core\database\DataStorage;
use saru\core\database\handler\DataStorageTrait;
use saru\core\network\NetworkListener;

class Core extends PluginBase {
	use SingletonTrait, DataStorageTrait;

	private static DataStorage $storage;

	public function onLoad() : void {
		self::setInstance($this);
	}

	public function onEnable() : void {
		$this->saveResource("config.yml");
		$this->saveDefaultConfig();

		// $config = $this->getConfig();
		// self::setPeriod(10 * 60);

		// $storage = self::createStorage(
		//  name: "database",
		//  provider: Internet::isOnline("") ? new RESTProvider() : new MySQLProvider(
		//      (string)$config->getNested("database.mysql.host"),
		//      (string)$config->getNested("database.mysql.username"),
		//      (string)$config->getNested("database.mysql.password"),
		//      (string)$config->getNested("database.mysql.databaseName"),
		//      (int)$config->getNested("database.mysql.port")
		//  ),
		// );

		// self::initStorage($this, $storage);

		$this->loadEvents();
		$this->loadCommands();
	}

	private function loadCommands() : void {
		DefaultPermissions::registerCorePermissions();

		if(!PacketHooker::isRegistered()) {
			PacketHooker::register($this);
		}

		$commandManager = new CommandLoader();
		$commandManager->loadCommands($this);
	}

	private function loadEvents() : void {
		$pluginManager = $this->getServer()->getPluginManager();

		$pluginManager->registerEvents(new NetworkListener($this), $this);
		$pluginManager->registerEvents(new CommandListener(), $this);
	}

	public function onDisable() : void {
		self::saveAll();
	}
}
