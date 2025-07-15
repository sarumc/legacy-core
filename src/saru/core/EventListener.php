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
use pocketmine\player\chat\ChatFormatter;
use pocketmine\player\chat\StandardChatFormatter;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\database\provider\IProvider;
use saru\core\database\QueryManager;
use saru\core\network\Network;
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

			$player->initializeAsync()->then(function () use ($player) {
				Core::getInstance()->getServer()->getLogger()->info($player->getName() . "is connected");
			});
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

		if (!$player instanceof CustomPlayer )return;

		$name = $player->getDisplayName();
		$rank = $player->getRank();

		// Nickname case
		if ($name !== $player->getName()) {
			$formatter = new StandardChatFormatter();
			$formatter->format(TextFormat::DARK_GRAY . $name, TextFormat::AQUA . " » §f{$message}");
			$event->setFormatter($formatter);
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
					$p->sendMessage("§9[§cStaffChat§9] §b: " .
						TextFormat::BLUE . "[" . ($rank?->getDisplayName() ?? "Guest") . "] " .
						($rank?->getColor() ?? TextFormat::GRAY) . $name .
						TextFormat::RESET . TextFormat::AQUA . " » §f{$message}"
					);
				}
			}
			return;
		}

		// Format de chat normal
		$event->setFormatter($player->getChatFormat($message));
	}

	public function onQuit(PlayerQuitEvent $event) : void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer) return;

		$uuid = $player->getUUID();
	}
}