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
use saru\core\player\CustomPlayer;
use saru\core\task\async\WebPageFetchTask;

class RulesCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		return; // Function is not ready ATM so we're gonna skip problems below xD

		if(!$sender instanceof CustomPlayer) {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
			return;
		}

		$plugin = $this->getOwningPlugin();
		$url = "https://saru.fr/" . $sender->getLang() . "/rules";

		$plugin->getScheduler()->scheduleAsyncTask(new WebPageFetchTask($url, $sender->getName()));
		$plugin->getScheduler()->scheduleDelayedRepeatingTask(new ClosureTask(function(int $tick) use ($plugin, $sender) : void {
			// Récupérer le résultat (simulé)
			// Dans la vraie implémentation, il faudrait un système pour partager le résultat entre threads,
			// ici c’est un exemple didactique.

			// Supposons qu’on ait un singleton dans le plugin pour stocker les résultats des tâches
			$result = $plugin->getWebPageFetchResultForPlayer($sender->getName());

			if($result !== null) {
				// Stopper la tâche de polling
				$plugin->getScheduler()->cancelTask($this->getTaskId());

				if($result["content"] === null) {
					$sender->sendMessage("§cImpossible de récupérer le règlement.");
					return;
				}

				// Créer le livre
				$book = ItemFactory::getInstance()->get(WrittenBook::class)->setTitle("Règlement")->setAuthor("Serveur");
				// Découper en pages (max 255 chars par page conseillé, ici 220)
				$pages = str_split($result["content"], 220);
				foreach($pages as $page) {
					$book->addPage(new WrittenBookPage($page));
				}

				$sender->getInventory()->addItem($book);
				$sender->sendMessage("§aLe règlement vous a été remis sous forme de livre.");
			}
		}), 10, 5);
	}
}
