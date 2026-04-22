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

namespace saru\core\command\lists\cosmetics;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\EventListener;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;

class UnDisguiseCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission(CustomPermissions::DISGUISE_COMMAND->value);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		if (!$sender->hasPermission(CustomPermissions::DISGUISE_COMMAND->value)) {
			$sender->sendErrorMessage("CMD_DEFAULT_MISSING_PERMISSION");
			return;
		}

		$sender->setDisplayName($sender->getName());
		$sender->setNameTag(
			TextFormat::GRAY . "[" . $sender->getRank()->getDisplayName() . TextFormat::GRAY . "] " .
			$sender->getRank()->getColor() . $sender->getName() . TextFormat::RESET
		);

		$uuid = $sender->getUniqueId()->toString();
		if (isset(EventListener::$skin[$uuid])) {
			$sender->setSkin(EventListener::$skin[$uuid]);
			$sender->sendSkin(Server::getInstance()->getOnlinePlayers());
		}

		$sender->sendLocalizedMessage("CMD_UNDISGUISE_SUCCESS");
	}
}
