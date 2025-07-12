<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerJoinEvent;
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

	public function onCreation(PlayerCreationEvent $event): void {
		$event->setPlayerClass(CustomPlayer::class);
	}

	public function onJoin(PlayerJoinEvent $event): void {
		$player = $event->getPlayer();
		$playerSkin = $player->getSkin();
		$name = $player instanceof CustomPlayer ? $player->getDisplayName() : $player->getName();

		if($player instanceof CustomPlayer) {
			$uuid = $player->getUniqueId()->toString();

			self::$skin[$uuid] = $playerSkin;
			self::$target[$uuid] = $name;

			$name = $player->getName();
			$this->provider->execute(Queries::get("player.create"), [$uuid, $name, "fr"]);

			$player->addPermissions();
		}
	}
}