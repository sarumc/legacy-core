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

namespace saru\core\player;

use pocketmine\entity\Location;
use pocketmine\lang\Translatable;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use saru\core\Core;
use saru\core\database\Database;
use saru\core\database\provider\IProvider;
use saru\core\database\Queries;
use saru\core\Language;
use function str_replace;

final class CustomPlayer extends Player {

	private Language $lang;
	private ?IProvider $provider;

	public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag) {
		$this->provider = Core::getInstance()->getProvider();
		$this->lang = Language::get($this->provider->execute(Queries::GET_PLAYER_LANG, [$playerInfo->getUsername()]));
		parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);
	}

	public function getName() : string {
		return str_replace(" ", "_", parent::getName());
	}

	public function sendMessage(Translatable|string $message, array $params = []): void {
		if (is_string($message) && $message === strtoupper($message)) {
			$message = $this->lang->translate($message, $params);
		}

		parent::sendMessage($message);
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

	public function getLang() : Language {
		return $this->lang;
	}

	public function setLang(Language $lang): void {
		$this->provider->execute(Queries::UPDATE_PLAYER_LANG, [$lang->getLang(), $this->getName()]);
	}
}
