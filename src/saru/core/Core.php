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

use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandLoader;
use saru\core\database\Database;
use saru\core\database\provider\IProvider;
use saru\core\database\provider\mysql\MySQLProvider;
use saru\core\database\provider\rest\RESTProvider;
use saru\core\utils\Internet;

class Core extends PluginBase {
	use SingletonTrait;

	private ?IProvider $provider;

	public function onLoad() : void {
		self::setInstance($this);
		$this->saveDefaultConfig();
	}

	public function onEnable() : void {
		$commandManager = new CommandLoader();
		$commandManager->loadCommands($this);

		$database = new Database();
		$this->provider = $database->initProvider($this->getConfig());
	}

	public function getProvider() : ?IProvider {
		return $this->provider;
	}
}