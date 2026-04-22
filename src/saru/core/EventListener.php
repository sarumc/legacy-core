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

namespace saru\core;

use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\item\EnderPearl;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\database\provider\IProvider;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use function str_starts_with;
use function substr;

class EventListener implements  Listener {

	public static array $skin = [];
	public static array $target = [];

	private Core	   $plugin;
	private ?IProvider $provider;

	public function __construct() {
		$this->plugin = Core::getInstance();
		$this->provider = $this->plugin->getProvider();
	}

	public function onCreation(PlayerCreationEvent $event) : void {
		$event->setPlayerClass(CustomPlayer::class);
	}

	public function onJoin(PlayerJoinEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer)
			$player->kick("An error occurred while registering/identifying your account", "If it occurs again, contact an admin.");

		$uuid = $player->getUUID();
		self::$skin[$uuid] = $player->getSkin();
		self::$target[$uuid] = $player->getDisplayName();

		$event->setJoinMessage("");
		$player->initPlayer();
	}

	public function onProjectileHit(ProjectileHitEvent $event) : void {
		$projectile = $event->getEntity();
		$entity = $projectile->getOwningEntity();

		if($projectile instanceof EnderPearl && $entity instanceof Player) {
			$vector = $event->getRayTraceResult()->getHitVector();
			if($entity->getWorld()->getDisplayName() !== "Lobby") {
				(function() use($vector, $entity) : void {
					$setPosition = new \ReflectionMethod($entity, 'setPosition');
					$setPosition->invoke($entity, $vector);
				})->call($entity);

				$location = $entity->getLocation();
				if($entity instanceof CustomPlayer) {
					$entity->getNetworkSession()->syncMovement($location, $location->yaw, $location->pitch);

					// Method seems to don't exist anymore?
					$projectile->setOwningEntity(null);
				}
			}
		}
	}

	public function onPlayerChat(PlayerChatEvent $event) : void {
		$player = $event->getPlayer();
		$message = $event->getMessage();

		if (!$player instanceof CustomPlayer )return;

		$nickname = $player->getDisplayName();
		$rank = $player->getRank();

		// Nickname case
		if ($nickname !== $player->getName()) {
			$event->setFormatter($player->getDisguiseChatFormat());
			return;
		}

		// Staff chat
		if (str_starts_with($message, "@")) {
			$event->cancel();
			$message = substr($message, 1);

			foreach (Network::getOnlinePlayers() as $p) {
				if (!$p instanceof CustomPlayer) {
					continue;
				}
				$targetRank = $p->getRank();
				if ($targetRank?->isStaff()) {
					$p->sendMessage("§9[StaffChat] §7: " .
						"{$rank->getColor()}[{$rank->getDisplayName()}] [{$player->getName()}]" . TextFormat::RESET . TextFormat::GRAY . " » §f{$message}"
					);
				}
			}
			return;
		}

		// Format de chat normal
		$event->setFormatter($player->getChatFormat());
	}

	public function onQuit(PlayerQuitEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) return;

		$uuid = $player->getUUID();
		unset(self::$skin[$uuid], self::$target[$uuid]);
	}
}
