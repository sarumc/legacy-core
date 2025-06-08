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

use saru\core\Core;
use function array_map;
use function error_log;
use function explode;
use function file_get_contents;
use function in_array;
use function strtolower;

/**
 * Utility class containing helpful methods for various operations.
 * Provides static methods for commonly-used functionalities.
 */
final class Utils {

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

	/**
	 * Checks whether the given word is listed as a banned word.
	 *
	 * @param string $word The word to check against the list of banned words.
	 * @return bool Returns true if the word is a banned word; false otherwise.
	 */
	public static function isBanword(string $word) : bool {
		$banWords = Core::getBanwords();
		return in_array(strtolower($word), array_map('strtolower', $banWords), true);
	}
}