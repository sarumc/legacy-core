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
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use function array_slice;
use function count;
use function implode;

class PrivateMessageCommand extends BaseCommand {
	public static array $last = [];

	private const ERROR_SELF_MESSAGE = "You can't send a message to yourself.";
	private const ERROR_PLAYER_OFFLINE = "Player is offline or does not exist.";
	private const ERROR_USAGE = "Usage: /msg <player> (text)";
	private const ERROR_NOT_PLAYER = "This command can only be used by a player.";
	private const YOURSELF = "You";

	protected function prepare() : void {
		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void {
		if (!$sender instanceof Player) {
			$sender->sendMessage(self::ERROR_NOT_PLAYER);
			return;
		}

		if (!isset($args[0]) || count($args) < 2) {
			$sender->sendMessage(self::ERROR_USAGE);
			return;
		}

		$targetName = $args[0];
		$target = $this->plugin->getServer()->getPlayerExact($targetName);

		if (!$target instanceof Player) {
			$sender->sendMessage(self::ERROR_PLAYER_OFFLINE);
			return;
		}

		if ($sender->getName() === $target->getName()) {
			$sender->sendMessage(self::ERROR_SELF_MESSAGE);
			return;
		}

		$message = implode(" ", array_slice($args, 1));
		self::$last[$sender->getName()] = $target->getName();
		self::$last[$target->getName()] = $sender->getName();

		$target->sendMessage(TextFormat::AQUA . "[{$sender->getName()} -> " . self::YOURSELF . "] " . TextFormat::WHITE . $message);
		$sender->sendMessage(TextFormat::AQUA . "[" . self::YOURSELF . " -> {$target->getName()}] " . TextFormat::WHITE . $message);
	}
}
