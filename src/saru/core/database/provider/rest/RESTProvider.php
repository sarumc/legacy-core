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

namespace saru\core\database\provider\rest;

use saru\core\database\provider\Provider;

class RESTProvider extends Provider {

	public function getProvider() : mixed
	{
		return null; // TODO: Implement getProvider() method.
	}

	public function execute(string $query, array $parameters = []) : mixed
	{
		return null;// TODO: Implement execute() method.
	}

	public function reconnect() : bool
	{
		return false; // TODO: Implement reconnect() method.
	}

	public function close() : bool
	{
		return true; // TODO: Implement close() method.
	}
}
