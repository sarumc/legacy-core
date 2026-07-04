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
use saru\core\events\PlayerListener;
use saru\core\events\ProjectileListener;
use saru\core\games\GameManager;
use saru\core\network\NetworkListener;
use saru\core\translation\TranslationManager;
use function implode;

final class Core extends PluginBase
{
	use SingletonTrait;

	public function onLoad() : void
	{
		self::setInstance($this);
	}

	public function onEnable() : void
	{
		$this->saveDefaultConfig();

		$resPath = __DIR__ . '/../../../resources/';

		try {
			Database::init($this->getConfig());
			$this->getLogger()->info('[DB] Provider initialized');
		} catch (\Exception $e) {
			$this->getLogger()->error('[DB] ' . $e->getMessage());
		}

		TranslationManager::load($resPath . 'lang/');
		$this->getLogger()->info('[Lang] Loaded: ' . implode(', ', TranslationManager::availableLanguages()));

		GameManager::getInstance();

		CommandLoader::loadCommands($this);

		$pm = $this->getServer()->getPluginManager();
		$pm->registerEvents(new PlayerListener(), $this);
		$pm->registerEvents(new ProjectileListener(), $this);
		$pm->registerEvents(new NetworkListener($this), $this);
	}
}
