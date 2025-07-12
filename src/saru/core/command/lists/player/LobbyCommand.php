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

declare(strict_types = 1);

namespace saru\core\command\lists\player;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\Core;
use saru\core\player\CustomPlayer;

class LobbyCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		$server = $this->plugin->getServer();

		if($sender instanceof CustomPlayer) {
			if($server->getPort() == 19132) { // default lobby port
				$world = $server->getWorldManager()->getDefaultWorld();
				$pos = $world->getSafeSpawn();
				$sender->teleport($pos, 0, 0);
				$sender->sendMessage("CMD_LOBBY_TP");
			} else {
				$sender->transfer("saru.fr"); // need to be in a conf or something else
				$sender->sendMessage("CMD_LOBBY_TRANSFER");
			}
		} else {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
		}
	}
}
