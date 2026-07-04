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

namespace saru\core\events;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\utils\TextFormat;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

use function str_starts_with;
use function substr;

final class PlayerListener implements Listener
{
	public function onCreation(PlayerCreationEvent $event) : void
	{
		$event->setBaseClass(CustomPlayer::class);
	}

	public function onJoin(PlayerJoinEvent $event) : void
	{
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) {
			$player->kick(
				'An error occurred while registering your account',
				'If it occurs again, contact an admin.',
			);
			return;
		}

		$player->saveOriginalAppearance();
		$event->setJoinMessage('');
		$player->initPlayer();

		foreach (Network::getOnlinePlayers() as $online) {
			if ($online->isVanished() && $online->getUUID() !== $player->getUUID()) {
				$player->hidePlayer($online);
			}
		}
	}

	public function onQuit(PlayerQuitEvent $event) : void
	{
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) {
			return;
		}
		$event->setQuitMessage('');
	}

	public function onChat(PlayerChatEvent $event) : void
	{
		$player = $event->getPlayer();
		$message = $event->getMessage();

		if (!$player instanceof CustomPlayer) {
			return;
		}

		$player->touchActivity();

		if ($player->getDisplayName() !== $player->getName()) {
			$event->setFormatter($player->getDisguiseChatFormat());
			return;
		}

		if (str_starts_with($message, '@')) {
			$event->cancel();
			$message = substr($message, 1);
			$rank = $player->getRank();

			foreach (Network::getOnlinePlayers() as $target) {
				if (!$target instanceof CustomPlayer) {
					continue;
				}
				if ($target->getRank()?->isStaff()) {
					$target->sendMessage(
						'§9[StaffChat] §7: ' .
						$rank->getColor() . '[' . $rank->getDisplayName() . '] [' . $player->getName() . ']' .
						TextFormat::RESET . TextFormat::GRAY . ' » §f' . $message
					);
				}
			}
			return;
		}

		$event->setFormatter($player->getChatFormat());
	}
}
