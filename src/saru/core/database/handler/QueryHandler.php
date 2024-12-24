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

namespace saru\core\database\handler;

use function microtime;

final class QueryHandler {
	private static float $timeExpire = 1.5;
	private static array $queryHandler = [];

	public function addQuery(string $query) : void {
		self::$queryHandler[$query] = microtime(true);
	}

	public function removeQuery(string $query) : void {
		unset(self::$queryHandler[$query]);
	}

	public function setExpireTime(float $time) : void {
		self::$timeExpire = $time;
	}

	public function getExpireTime() : float {
		return self::$timeExpire;
	}

	public function processQuery(string $query, callable $callable) : mixed {
		if (isset(self::$queryHandler[$query]) && microtime(true) - self::$queryHandler[$query] > self::$timeExpire) {
			unset(self::$queryHandler[$query]);
		}

		if (!isset(self::$queryHandler[$query])) {
			self::$queryHandler[$query] = microtime(true);
			return $callable();
		}

		return false;
	}
}
