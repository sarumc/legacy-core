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

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\args\TargetPlayerArgument;
use CortexPE\Commando\BaseCommand;
use horus\utils\ChatUtils;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\command\args\RankArgument;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

class DisguiseCommand extends BaseCommand {

	protected function prepare() : void
	{
		$this->registerArgument(0, new RawStringArgument("nickame", true));
		$this->registerArgument(1, new TargetPlayerArgument(true));

		$this->setPermission("disguise.command");
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if($sender instanceof CustomPlayer) {
			if($sender->getServer()->isOp($sender->getName())) {
				if(!isset($args[0]) || !isset($args[1])) $this->sendError(BaseCommand::ERR_INSUFFICIENT_ARGUMENTS);

				if(isset($args[1])) {
					$player = Network::getOnlinePlayerByPrefix($args[0]);
					if (!$player instanceof CustomPlayer) return;

					if ($player->getRank()->isStaff() || ChatUtils::isBanword($args[0])) {
						$sender->sendMessage("CMD_DIGUISE_INVALID_NICKNAME");
						return;
					}

					$sender->setDisplayName($args[0]);
					$sender->setNameTag(TextFormat::GRAY . "{$args[0]}" . TextFormat::RESET);

					$target = Network::getOnlinePlayerByPrefix($args[1]);
					if($target instanceof CustomPlayer) {
						$sender->setSkin($target->getSkin()); $sender->sendSkin(Server::getInstance()->getOnlinePlayers());
						$sender->sendMessage("CMD_DISGUISE_SUCCESS");
					} else {
						$sender->sendMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
					}
				}
			} else {
				$sender->sendMessage("CMD_DEFAULT_MISSING_PERMISSION");
			}
		} else {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
		}
	}
}
