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

namespace saru\core\database\models\player;

use pocketmine\entity\Location;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use function str_replace;

final class CustomPlayer extends Player {

	public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag)
	{
		parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);
	}

	public function getName() : string {
		return str_replace(" ", "_", parent::getName());
	}

	public function getUuid() : string {
		return $this->getUniqueId()->toString();
	}

	public function playSound(string $name, float $volume = 0.5) : void {
		$pk = new PlaySoundPacket();
		$pk->soundName = $name;
		$pk->pitch = 1;
		$pk->x = $this->getPosition()->x;
		$pk->y = $this->getPosition()->y;
		$pk->z = $this->getPosition()->z;
		$pk->volume = $volume;
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	// public function sendPrivateMessage(CustomPlayer $target, string $message) : void {
	//     if(!$this->cache->getPrivateMessage()) return;
	//     if($this->cache->getPrivateMessageNotificationSound()) $target->playSound("note.bell");

	//     if($this->cache->getPrivateMessageNotification()) {
	//         $target->sendToastNotification("{$this->getName()} just sent you a message.", "{$message}");

	//     } else {
	//         $target->sendMessage(TextFormat::GRAY . "(" . TextFormat::GRAY . "From {$this->rank->getColor()}{$this->getName()}" . TextFormat::GRAY . ") » " . TextFormat::WHITE . $message);
	//         $this->sendMessage(TextFormat::GRAY . "(" . TextFormat::GRAY . "To {$target->rank->getColor()}{$target->getName()}" . TextFormat::GRAY . ") » " . TextFormat::WHITE . $message);
	//     }
	// }
}
