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

namespace saru\core\command\lists\staff;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use saru\core\player\CustomPlayer;

final class VanishCommand extends BaseCommand
{
	protected function prepare() : void
	{
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		if (!$sender->getRank()->isStaff()) {
			$sender->sendErrorMessage('CMD_DEFAULT_MISSING_PERMISSION');
			return;
		}

		$sender->setVanished(!$sender->isVanished());

		if ($sender->isVanished()) {
			$sender->sendLocalizedMessage('CMD_VANISH_ON');
		} else {
			$sender->sendLocalizedMessage('CMD_VANISH_OFF');
		}
	}
}
