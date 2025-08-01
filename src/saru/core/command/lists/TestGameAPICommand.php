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

namespace saru\core\command\lists;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\Server;
use saru\core\Core;
use saru\core\database\provider\rest\RESTProvider;
use saru\core\player\CustomPlayer;
use saru\gameAPI\exception\GameAPIException;
use saru\gameAPI\GameAPI;
use saru\gameAPI\GameType;

class TestGameAPICommand extends BaseCommand {
	protected function prepare(): void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		$orchestrator = Core::getInstance()->getOrchestrator();
		if (!$orchestrator instanceof RESTProvider) {
			$sender->sendMessage("§cOrchestrator not available");
			return;
		}

		$senderUUID = $sender->getUUID();

		try {
			$gameAPI = new GameAPI($orchestrator);
			$serverInfo = $gameAPI->createServerForGame(GameType::UHC_CLASSIC, $senderUUID, 1);

			$sender->sendMessage("§aServer created: " . $serverInfo->id);
			$sender->sendMessage("§eEndpoint: " . $serverInfo->endpoint);
			$sender->sendMessage("§ePort: " . $serverInfo->port);
			$sender->sendMessage("§eStatus: " . $serverInfo->status->value);

			$gameAPI->markPlayerReady($serverInfo->id, $senderUUID);

			sleep(10);
			$sender->transfer("192.168.1.18", $serverInfo->port);
			Server::getInstance()->broadcastMessage($sender->getName() . " vient d'etre envoyé sur le serveur {$serverInfo->endpoint} !!");

		} catch (GameAPIException $e) {
			$sender->sendMessage("§cGame API Error: " . $e->getMessage());
		} catch (\Exception $e) {
			$sender->sendMessage("§cUnexpected error: " . $e->getMessage());
		}
	}
}
