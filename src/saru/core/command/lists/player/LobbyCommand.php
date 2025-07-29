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
use saru\core\game\GameAPI;
use saru\core\player\CustomPlayer;
use saru\core\utils\Internet;

class LobbyCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if (!($sender instanceof CustomPlayer)) {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
			return;
		}

		$gameApi = GameAPI::class;
		$lobbyServers = $gameApi->getLobbyServers();

		if (empty($lobbyServers)) {
			$sender->sendMessage("CMD_LOBBY_NO_SERVERS");
			return;
		}

		$playerLang = $sender->getLang();
		$playerIp = $sender->getNetworkSession()->getIp();
		$playerGeo = Internet::getGeolocalisation($playerIp);

		$bestServer = null;
		$bestPing = PHP_INT_MAX;

		foreach ($lobbyServers as $server) {
			if (isset($server->region) && $server->region !== $playerGeo['country']) {
				continue;
			}

			// ToDo : ça n'existe pas encore mais ça pourrait etre une bonne idée ce truc.
			$ping = $gameApi->getPingToServer($playerIp, $server->address);

			if ($ping < $bestPing) {
				$bestPing = $ping;
				$bestServer = $server;
			}
		}

		if ($bestServer === null) {
			$sender->sendMessage("CMD_LOBBY_NO_BEST_SERVER");
			$sender->transfer("0.0.0.0"); // 19132 is set by default as port in transfer function

			return;
		}

		$sender->transfer($bestServer->address);
		$sender->sendMessage("CMD_LOBBY_TRANSFER_TO " . $bestServer->name);
	}
}
