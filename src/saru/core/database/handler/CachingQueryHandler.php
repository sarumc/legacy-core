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

use saru\core\database\ResultQuery;

final class CachingQueryHandler {
	private static array $cache = [];

	public static function get(string $query) : ?ResultQuery {
		return self::$cache[$query] ?? null;
	}

	public static function set(string $query, ResultQuery $result) : void {
		self::$cache[$query] = $result;
	}

	public static function clear() : void {
		self::$cache = [];
	}

	public static function clearQuery(string $query) : void {
		unset(self::$cache[$query]);
	}

	public static function getResultFromCache(string $query) : ?ResultQuery {
		$cached = self::get($query);
		if ($cached !== null) {
			if (!$cached->isExpired()) {
				return $cached;
			}
			self::clearQuery($query);
		}
		return null;
	}
}
