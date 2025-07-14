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

use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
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
	 * Transforms a query with named parameters into a query with ? placeholders
	 * and returns an indexed array of values in the correct order.
	 *
	 * @param string $query SQL query with named parameters (:name, :id, ...)
	 * @param array $params Associative array [ "name" => "Player1", ... ]
	 * @return array [ string $queryWithPlaceholders, array $indexedParams ]
	 */
	public static function prepareNamedQuery(string $query, array $params): array {
		$paramsIndexed = [];
		$queryPrepared = preg_replace_callback('/:(\w+)/', function($matches) use ($params, &$paramsIndexed) {
			$key = $matches[1];
			if (!array_key_exists($key, $params)) {
				throw new \InvalidArgumentException("Missing parameter '$key'");
			}
			$paramsIndexed[] = $params[$key];
			return '?';
		}, $query);
		return [$queryPrepared, $paramsIndexed];
	}

	/**
	 * Checks whether a sanction can be applied from $mod to $target.
	 *
	 * @param CustomPlayer|CommandSender $mod     The player attempting to apply the sanction.
	 * @param CustomPlayer $target  The target of the sanction.
	 * @param string        $type   The type of sanction: 'ban-unban', 'mute-unmute', or 'warn'.
	 *
	 * @return bool  True if the sanction can be applied, false otherwise.
	 */
	public static function canApplySanction(CustomPlayer|CommandSender $mod, CustomPlayer $target, string $type): bool {
		if ($mod instanceof ConsoleCommandSender) {
			return true;
		}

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
}