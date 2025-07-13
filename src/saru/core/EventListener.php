<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\item\EnderPearl;
use pocketmine\player\Player;
use saru\core\database\provider\IProvider;
use saru\core\database\Queries;
use saru\core\player\CustomPlayer;

class EventListener implements  Listener {

	public static array $skin = [];
	public static array $target = [];

	private ?IProvider $provider;

	public function __construct() {
		$this->provider = Core::getInstance()->getProvider();
	}

	public function onLogin(PlayerLoginEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) return;

		if ($player->isBan())
			$player->kick();
	}

	public function onCreation(PlayerCreationEvent $event): void {
		$event->setPlayerClass(CustomPlayer::class);
	}

	public function onJoin(PlayerJoinEvent $event): void {
		$player = $event->getPlayer();
		$playerSkin = $player->getSkin();
		$name = $player instanceof CustomPlayer ? $player->getDisplayName() : $player->getName();

		if($player instanceof CustomPlayer) {
			$uuid = $player->getUUID();

			self::$skin[$uuid] = $playerSkin;
			self::$target[$uuid] = $name;

			$name = $player->getName();
			$this->provider->execute(Queries::get("player.create"), [$uuid, $name]);
			$player->addPermissions();
		}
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
					$projectile->setOwningEntity(null);
				}
			}
		}
	}

	public function onPlayerChat(PlayerChatEvent $event): void {
		$player = $event->getPlayer();
		$message = $event->getMessage();
		$name = $player instanceof CustomPlayer ? $player->getDisplayName() : $player->getName();

		if($player instanceof CustomPlayer) {
			if($player->getDisplayName() != $player->getName()) {
				$event->setFormat(TextFormat::DARK_GRAY . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}");
			}

			if(str_starts_with($message, "@")) {
				$event->cancel();
				$message = str_replace("@", "", $message);

				foreach(Server::getInstance()->getOnlinePlayers() as $p) {
					if(!$p instanceof SPlayer) return;
					if($p->isStaff()) $p->sendMessage("§9[§cStaffChat§9] §b: " . TextFormat::BLUE . "[" . SPlayer::RANK[$player->getRank()] . TextFormat::BLUE ."] " . $player->getRankColor() . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}");
				}
			}

			$player->getRank() === SPlayer::RANK_GUEST ? $event->setFormat($player->getRankColor() . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}") : $event->setFormat(TextFormat::BLUE . "[" . SPlayer::RANK[$player->getRank()] . TextFormat::BLUE ."] " . $player->getRankColor() . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}");
		}
	}

	public function onQuit(PlayerQuitEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) return;

		$uuid = $player->getUUID();
	}
}