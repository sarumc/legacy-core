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
use function in_array;

/**
 * Utility class containing helpful methods for various operations.
 * Provides static methods for commonly used functionalities.
 */
final class PlayerUtils {

	/**
	 * Checks whether a sanction can be applied by a moderator on a given target.
	 *
	 * @param ?CustomPlayer $mod The moderator or console sender
	 * @param CustomPlayer $target The target player of the sanction
	 * @param string $type The type of sanction: 'ban', 'mute', or 'warn'
	 * @return bool True if the sanction can be applied; false otherwise
	 */
	public static function canApplySanction(?CustomPlayer $mod, CustomPlayer $target, string $type): bool {
		if ($mod === null) {
			return true; // Horus
		}

		if ($mod->getUUID() === $target->getUUID()) {
			$mod->sendMessage("SANCTION_BAN_HIMSELF");
			return false;
		}

		if (!$mod->getRank()->isStaff()) {
			$mod->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return false;
		}

		if ($target->getRank()->isStaff() && $mod->getRank()->getHierarchyLevel() <= $target->getRank()->getHierarchyLevel()) {
			$mod->sendMessage("SANCTION_BAN_STAFF");
			return false;
		}

		$requiredCommand = in_array($type, ['ban', 'mute', 'warn'], true) ? "{$type}.command" : null;

		if ($requiredCommand === null || !in_array($requiredCommand, $mod->getRank()->getPermissions())) {
			$mod->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return false;
		}

		return true;
	}

	public static function isNameOwnedByAnyStaff(string $name) : bool {
		$results = Core::getInstance()->getProvider()->executeSelect("player.select.staffs", [
			"nickname" => $name,
		]);

		return !empty($results);
	}
}
