<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\item\EnderPearl;
use pocketmine\player\chat\StandardChatFormatter;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\database\provider\IProvider;
use saru\core\database\QueryManager;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

class EventListener implements  Listener {

	public static array $skin = [];
	public static array $target = [];

	private Core	   $plugin;
	private ?IProvider $provider;

	public function __construct() {
		$this->plugin = Core::getInstance();
		$this->provider = $this->plugin->getProvider();
	}

	public function onCreation(PlayerCreationEvent $event): void {
		$event->setPlayerClass(CustomPlayer::class);
	}

	public function onJoin(PlayerJoinEvent $event): void {
		$player = $event->getPlayer();
		if (!$player instanceof CustomPlayer)
			$player->kick("An error occurred while registering/identifying your account", "If it occurs again, contact an admin.");

		$uuid = $player->getUUID();
		self::$skin[$uuid] = $player->getSkin();
		self::$target[$uuid] = $player->getDisplayName();

		$event->setJoinMessage("");

		$player->createPlayerInDatabase()->then(function () use ($player) {
			$name = $player->getName();
			$this->plugin->getLogger()->debug("Created player {$name}");

		})->catch(function (\Throwable $e) {
			$this->plugin->getLogger()->error("Failed to insert player: " . $e->getMessage());
		});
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