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

namespace saru\core\command\staff;

use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use saru\core\command\args\RankArgument;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\network\Network;
use saru\core\player\CustomPermissions;
use saru\core\player\CustomPlayer;
use saru\core\player\ERank;

final class RankCommand extends BaseCommand
{
	protected function prepare() : void
	{
		try {
			$this->registerArgument(0, new TargetPlayerArgument(false));
			$this->registerArgument(1, new RankArgument(true));
		} catch (ArgumentOrderException $exception) {
			Server::getInstance()->getLogger()->error($exception->getMessage());
		}

		$this->setPermission(CustomPermissions::RANK_COMMAND->value);
	}

	public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
	{
		if (!$sender instanceof CustomPlayer) {
			return;
		}

		$targetName = $args['player'] ?? null;
		if ($targetName === null) {
			$sender->sendErrorMessage('CMD_RANK_USAGE');
			return;
		}

		$target = Network::getOnlinePlayerByPrefix($targetName);
		if (!$target instanceof CustomPlayer) {
			$sender->sendErrorMessage('CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS');
			return;
		}

		// Get mode: display current rank
		if (!isset($args['rank'])) {
			$rank = $target->getRank();
			$sender->sendLocalizedMessage('CMD_RANK_INFO', params: [
				$target->getName(),
				$rank->getDisplayName(),
			]);
			return;
		}

		// Set mode: change player rank
		$newRank = ERank::tryFrom($args['rank']);
		if ($newRank === null) {
			$sender->sendErrorMessage('CMD_RANK_INVALID_RANK');
			return;
		}

		if ($target->getRank()->getHierarchyLevel() >= $sender->getRank()->getHierarchyLevel()) {
			$sender->sendErrorMessage('CMD_RANK_CANNOT_MODIFY');
			return;
		}

		$target->setRank($newRank);

		$target->sendLocalizedMessage('CMD_RANK_UPDATED_TARGET', params: [
			$newRank->getDisplayName(),
		]);

		$sender->sendLocalizedMessage('CMD_RANK_UPDATED', params: [
			$target->getName(),
			$newRank->getDisplayName(),
		]);
	}
}
