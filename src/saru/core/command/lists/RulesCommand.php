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
use pocketmine\item\WrittenBook;
use pocketmine\permission\DefaultPermissions;
use pocketmine\scheduler\ClosureTask;
use pocketmine\utils\TextFormat;
use saru\core\Core;
use saru\core\player\CustomPlayer;
use saru\core\task\async\WebPageFetchTask;

class RulesCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if(!$sender instanceof CustomPlayer) {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
			return;
		}

		$plugin = Core::getInstance();
		$url = "https://saru.fr/" . $sender->getLang() . "/rules";

		$plugin->getScheduler()->scheduleTask(new WebPageFetchTask($url, $sender->getName()));
		$plugin->getScheduler()->scheduleDelayedRepeatingTask(new ClosureTask(function(int $tick) use ($plugin, $sender) : void {
			$result = $plugin->getWebPageFetchResultForPlayer($sender->getName());

			if($result !== null) {
				$plugin->getScheduler()->cancelTask($this->getTaskId());

				if($result["content"] === null) {
					$sender->sendMessage("§cImpossible de récupérer le règlement.");
					return;
				}

				$book = ItemFactory::getInstance()->get(WrittenBook::class)->setTitle("Règlement")->setAuthor("Serveur");
				$pages = str_split($result["content"], 220);
				foreach($pages as $page) {
					$book->addPage($page);
				}

				$sender->getInventory()->addItem($book);
				$sender->sendMessage(TextFormat::GREEN . "Le règlement vous a été remis sous forme de livre.");
			}
		}), 10, 5);
	}
}
