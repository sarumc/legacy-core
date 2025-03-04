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
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandLoader;
use saru\core\database\Database;
use saru\core\database\provider\IProvider;
use saru\core\player\PlayerListener;

class Core extends PluginBase {
	use SingletonTrait;

	private ?IProvider $provider;

	public function onLoad() : void {
		self::setInstance($this);
		$this->saveDefaultConfig();
	}

	public function onEnable() : void {
		// Command initialization
		$commandManager = new CommandLoader();
		$commandManager->loadCommands($this);

		// Database initialization
		try {
			$database = new Database();
			$this->provider = $database->init($this->getConfig());
		} catch (\Exception $e) {
			$this->getLogger()->error($e->getMessage());
		}

		// Event registration
		$this->getServer()->getPluginManager()->registerEvents(new PlayerListener(), $this);
	}

	public function getProvider() : ?IProvider {
		return $this->provider;
	}
}