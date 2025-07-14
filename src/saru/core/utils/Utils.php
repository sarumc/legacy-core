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
use saru\core\player\CustomPlayer;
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
	 * Checks whether a sanction can be applied from $mod to $target.
	 *
	 * @param CustomPlayer $mod     The player attempting to apply the sanction.
	 * @param CustomPlayer $target  The target of the sanction.
	 * @param string        $type   The type of sanction: 'ban', 'mute', or 'warn'.
	 *
	 * @return bool  True if the sanction can be applied, false otherwise.
	 */
	public static function canApplySanction(CustomPlayer $mod, CustomPlayer $target, string $type): bool {
		if ($mod->getUUID() === $target->getUUID()) {
			$mod->sendMessage("SANCTION_BAN_HIMSELF");
			return false;
		}

		if (!$mod->getRank()->isStaff()) {
			$mod->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return false;
		}

		if ($target->getRank()->isStaff() ) {
			if ($mod->getRank()->getHierarchyLevel() <= $target->getRank()->getHierarchyLevel()) {
				$mod->sendMessage("SANCTION_BAN_STAFF");
				return false;
			}
		}

		$requiredCommand = match ($type) {
			'ban' => 'ban.command',
			'mute' => 'mute.command',
			'warn' => 'warn.command',
			default => null // same as 'unknown'
		};

		if ($requiredCommand === null || !in_array($requiredCommand, $mod->getRank()->getPermissions())) {
			$mod->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return false;
		}

		return true;
	}

	/**
	 * Retrieves the name of the calling function (the function that called the function which calls this).
	 *
	 * @return string The name of the caller function, or 'unknown' if it cannot be determined.
	 */
	public static function retrieveFunctionName() : string {
		$backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
		return $backtrace[1]['function'] ?? 'unknown';
	}
}