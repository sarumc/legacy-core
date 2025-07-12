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
use pocketmine\network\mcpe\protocol\EmotePacket;
use pocketmine\network\mcpe\protocol\OnScreenTextureAnimationPacket;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\SetActorDataPacket;
use pocketmine\network\mcpe\protocol\ToastRequestPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataTypes;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\Core;
use saru\core\database\provider\IProvider;
use saru\core\database\Queries;
use function str_replace;

final class CustomPlayer extends Player {

	private string $lang;
	private ?ERank $rank = null;
	private ?IProvider $provider;

	public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag) {
		$this->provider = Core::getInstance()->getProvider();

		// $this->rank = $this->provider->execute(Queries::get("player."));

		parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);
	}

	public function getName() : string {
		return str_replace(" ", "_", parent::getName());
	}

	public function sendMessage(Translatable|string $message, array $params = []): void {
		if (is_string($message) && $message === strtoupper($message)) {
            $message = Core::getInstance()->getTranslations()[$this->lang][$message] ?? $message;
            if (is_array($params)) {
                foreach ($params as $key => $value) {
                    $message = preg_replace("/%/", $value, $message, 1);
                }
            }
		}

		parent::sendMessage($message);
	}

	public function sendSound(string $name, float $volume = 0.5) : void {
		$pk = new PlaySoundPacket();
		$pk->soundName = $name;
		$pk->pitch = 1;
		$pk->x = $this->getPosition()->x;
		$pk->y = $this->getPosition()->y;
		$pk->z = $this->getPosition()->z;
		$pk->volume = $volume;
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function sendScreenAnimation(int $animationType) : void {
		$pk = new OnScreenTextureAnimationPacket();
		$pk->effectId = $animationType;
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function sendToastPacket(string $title, string $body) : void {
		$pk = ToastRequestPacket::create($title, $body);
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function doEmote(string $emote) : void {
		return;

		// $pk = EmotePacket::create($this->getId(), $emote, 1 << 0);
		// Server::getInstance()->broadcastPackets($this->getViewers(), [$pk]);
	}

	public function sendParticularNameTag(Player $target, string $nameTag) : void {
		$pk = new SetActorDataPacket();
		$pk->actorRuntimeId = $target->getId();
		$pk->metadata = [EntityMetadataProperties::NAMETAG => [EntityMetadataTypes::STRING, $nameTag]];
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function addPermissions(array $supplements = []) : void {
		$rank = $this->getRank();
		$permissions = $rank->getPermissions();

		if (count($supplements) > 0) {
			$permissions = array_merge($permissions, $supplements);
		}

		foreach ($permissions as $permission) {
			$attachment = $this->addAttachment(Core::getInstance());
			$attachment->setPermission($permission, true);
			$this->addAttachment(Core::getInstance(), $permission);
		}

		$this->recalculatePermissions();
	}

	public function removePermissions(array $supplements = []) : void {
		$rank = $this->getRank();
		$permissions = $rank->getPermissions();

		if (count($supplements) > 0) {
			$permissions = array_merge($permissions, $supplements);
		}

		foreach ($permissions as $permission) {
			$attachment = $this->addAttachment(Core::getInstance());
			$attachment->unsetPermission($permission);
			$attachment->clearPermissions();
			$this->addAttachment(Core::getInstance(), $permission);
		}

		$this->recalculatePermissions();
	}

	public function getRank() : ERank {
		return $this->rank;
	}

	public function setLang(string $lang): void {
		$this->provider->execute(Queries::get("player.update.lang"), [$lang, $this->getName()]);
	}
}
