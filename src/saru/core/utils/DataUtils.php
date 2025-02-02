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

namespace saru\core\utils;

use function array_keys;
use function array_map;
use function array_values;
use function str_replace;

/**
 * Utility class for handling data-related operations.
 * This class contains static methods for working with data processing and transformation.
 */
final class DataUtils {
	/**
	 * Replaces placeholders in the given query with corresponding parameter values.
	 *
	 * @param string $query      The SQL query containing placeholders in the format `:key`.
	 * @param array  $parameters An associative array where keys correspond to placeholder names (without `:`)
	 *                           and values are the replacements.
	 *
	 * @return string The SQL query with placeholders replaced by their respective parameter values.
	 */
	public static function buildSQLQueryByParameters(string $query, array $parameters) : string {
		$placeholders = array_map(static fn ($key) => ':' . $key, array_keys($parameters));
		return str_replace($placeholders, array_values($parameters), $query);
	}

	public static function buildRedisQueryByParameters(string $query, array $parameters) : string {
		// ToDo(Alexis): implements Redis queries
		return "";
	}

	public static function buildRestQueryByParameters(string $query, array $parameters) : string {
		// ToDo(Alexis): implements REST queries
		return "";
	}
}
