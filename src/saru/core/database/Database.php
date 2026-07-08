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

use saru\core\Core;
use saru\core\orchestrator\MinestrateClient;

/**
 * Facade for accessing Core services from other plugins.
 *
 * Delegates to Core::getInstance() — safe to call after Core is loaded.
 */
final class Database
{
	public static function getProvider() : ?RestApi
	{
		return Core::getInstance()->getApi();
	}

	public static function getOrchestrator() : ?MinestrateClient
	{
		return Core::getInstance()->getOrchestrator();
	}
}
