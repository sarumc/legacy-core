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

namespace saru\core\command\lists\settings\cosmetics;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\database\models\player\CustomPlayer;

class UnDisguiseCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission("disguise.command");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		// if($sender instanceof CustomPlayer) {
		//  if($sender->getServer()->isOp($sender->getName())) {
		//      $sender->setDisplayName($sender->getName());
		//      $sender->setNameTag(TextFormat::BLUE . "[" . SPlayer::RANK[$sender->getRank()] . TextFormat::BLUE ."] " . $sender->getRankColor() . "{$sender->getName()}" . TextFormat::RESET);

		//              $sender->setSkin(PlayerListener::$skin[$sender->getUniqueId()->toString()]);
		//   $sender->sendSkin(Server::getInstance()->getOnlinePlayers());

		//      $sender->sendMessage($sender->translateMessage("UNDISGUISE"));
		//  } else {
		//      $sender->sendMessage(self::MISSING_PERMISSION);
		//  }
		//} else {
		//   $sender->sendMessage(self::NOT_PLAYER);
		//}
	}
}
