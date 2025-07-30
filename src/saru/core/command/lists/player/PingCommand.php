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

namespace saru\core\command\lists\player;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\utils\TextFormat;
use saru\core\player\CustomPlayer;

class PingCommand extends BaseCommand {

	protected function prepare() : void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			$sender->sendMessage("CMD_DEFAULT_NOT_PLAYER");
			return;
		}

		$player = $this->getPlayerFromArgs($sender, $args);
		if ($player === null) return;

		$ping = $player->getNetworkSession()->getPing();
		$pingFormatted = $this->formatPing($ping);

		if ($player === $sender) {
			$sender->sendMessage(["INFO", "CMD_PING_YOURS"], [$pingFormatted]);
			return;
		}

		$sender->sendMessage(["INFO", "CMD_PING_THEIR"], [$player->getDisplayName(), $pingFormatted]);
	}

	private function getPlayerFromArgs(CustomPlayer $sender, array $args) : ?CustomPlayer {
		if (empty($args)) return $sender;

		$player = $this->plugin->getServer()->getPlayerByPrefix($args[0]);
		if (!($player instanceof CustomPlayer)) {
			$sender->sendMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
			return null;
		}

		return $player;
	}

	// maybe need a conf or some maths, calculating ping
	private function formatPing(int $ping) : string {
		return match(true) {
			$ping < 100 => TextFormat::GREEN . $ping,
			$ping < 300 => TextFormat::GOLD . $ping,
			default => TextFormat::RED . $ping
		};
	}
}
