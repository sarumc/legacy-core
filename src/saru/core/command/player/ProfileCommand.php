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

namespace saru\core\command\player;

use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\Core;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

final class ProfileCommand extends BaseCommand
{
	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new TargetPlayerArgument(true));
		} catch (ArgumentOrderException $e) {
			Server::getInstance()->getLogger()->error($e->getMessage());
		}

		$this->setPermission(DefaultPermissions::ROOT_USER);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		$targetName = $args['player'] ?? null;
			$target = $targetName !== null ? Network::getOnlinePlayerByPrefix($targetName) : $sender;
		if (!($target instanceof CustomPlayer)) {
			$sender->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
			return;
		}

		$provider = Core::getInstance()->getApi();
		if ($provider === null) {
			return;
		}

		$playerId = $target->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$summary = $provider->getPlayerSummary((int) $playerId);
		$data = $summary ?? [];

		$rank = $target->getRank();
		$lang = $target->getLang() ?? 'en';
		$hosts = $target->getHosts();
		$bananas = $target->getBananas();

		$sender->sendMessage(TextFormat::GOLD . '=== ' . TextFormat::GREEN . $target->getDisplayName() . TextFormat::GOLD . ' ===');
		$sender->sendMessage(TextFormat::YELLOW . 'Rank: ' . $rank->getColor() . $rank->getDisplayName());
		$sender->sendMessage(TextFormat::YELLOW . 'Language: ' . TextFormat::WHITE . $lang);
		$sender->sendMessage(TextFormat::YELLOW . 'Bananas: ' . TextFormat::GOLD . $bananas . ' 🍌');
		$sender->sendMessage(TextFormat::YELLOW . 'Hosts: ' . TextFormat::AQUA . $hosts);
		$sender->sendMessage(TextFormat::YELLOW . 'Warns: ' . TextFormat::RED . ($data['warn_count'] ?? '0'));
		$sender->sendMessage(TextFormat::YELLOW . 'Reports: ' . TextFormat::RED . ($data['report_count'] ?? '0'));
		$sender->sendMessage(TextFormat::YELLOW . 'Mutes: ' . TextFormat::GOLD . ($data['mute_count'] ?? '0'));
		$sender->sendMessage(TextFormat::YELLOW . 'Bans: ' . TextFormat::DARK_RED . ($data['ban_count'] ?? '0'));
	}
}
