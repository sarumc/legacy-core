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
use pocketmine\network\mcpe\protocol\OnScreenTextureAnimationPacket;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\SetActorDataPacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataTypes;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use saru\core\api\Scoreboard;
use saru\core\Core;
use saru\core\database\provider\IProvider;
use saru\core\database\QueryManager;
use function str_replace;

final class CustomPlayer extends Player {

	private int $host;
	private int $banana;
	private string $lang;
	private ?ERank $rank = null;

	public string $playerId;
	private ?IProvider $provider;
	private ?Scoreboard $scoreboard;

	public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag) {
		$this->scoreboard = null;

		$this->provider = Core::getInstance()->getProvider();

		$this->createPlayerInDatabase();
		$this->playerId = $this->getPlayerID();

		$this->rank = $this->getRank();
		$this->lang = $this->getLang();

		$this->banana = $this->getBananas();
		$this->host   = $this->getHosts();

		parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);
	}

	public function getName() : string {
		return str_replace(" ", "_", parent::getName());
	}

	public function getUUID() : string {
		return $this->getUniqueId()->toString();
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

	public function getScoreboard() : ?Scoreboard {
		return $this->scoreboard;
	}

	public function setScoreboard(?Scoreboard $scoreboard) : ?Scoreboard {
		return $this->scoreboard = $scoreboard;
	}

	public function sendScoreboard() : void {
		if(!is_null($this->scoreboard)) {
			$scoreboard = new SetDisplayObjectivePacket();

			$scoreboard->displayName = $this->scoreboard->getDisplayName();
			$scoreboard->objectiveName = $this->scoreboard->getObjectiveName();
			$scoreboard->displaySlot = $this->scoreboard->getDisplaySlot();
			$scoreboard->sortOrder = $this->scoreboard->getSortOrder();
			$scoreboard->criteriaName = $this->scoreboard->getCriteriaName();

			$this->getNetworkSession()->sendDataPacket($scoreboard);

			$scorePacket = new SetScorePacket();
			$scorePacket->type = SetScorePacket::TYPE_CHANGE;

			foreach ($this->scoreboard->getLines() as $index => $line) {
				$entry = new ScorePacketEntry();
				$entry->objectiveName = $this->scoreboard->getObjectiveName();
				$entry->customName = $line;
				$entry->score = $index + 1;
				$entry->scoreboardId = $index + 1;
				$entry->type = ScorePacketEntry::TYPE_FAKE_PLAYER;

				$scorePacket->entries[] = $entry;
			}

			$this->getNetworkSession()->sendDataPacket($scorePacket);
		}
	}

	private function createPlayerInDatabase() : void {
		if ($this->hasPlayedBefore()) return;

		$this->provider->execute(QueryManager::get("player.create"), [
			"uuid" => $this->getUUID(),
			"name" => $this->getName(),
		]);
	}

	private function getPlayerID() : string {
		return $this->playerId ?? $this->provider->execute(QueryManager::get("player.select.id"), [$this->getUUID()]);
	}

	public function getLang() : string {
		return $this->lang ?? $this->provider->execute("player.select.lang", [$this->playerId]);
	}

	public function setLang(string $lang) : void {
		$this->lang = $lang;
		$this->provider->execute(QueryManager::get("player.update.lang"), [$lang, $this->getUUID()]);
	}

	public function getRank() : ERank {
		return $this->rank ?? ERank::from($this->provider->execute("player.select.rank", [$this->playerId]));
	}

	public function setRank(ERank $rank) : void {
		$this->rank = $rank;
		$this->provider->execute(QueryManager::get("player.update.role"), [$rank->value, $this->getUUID()]);
		$this->recalculatePermissions();
	}

	public function getSummary() : string {
		return "";
	}

	public function getBananas() : int {
		return;
	}

	public function warn(CustomPlayer $mod, string $reason) : void {
		$this->provider->execute(QueryManager::get("sanction.warn.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod->playerId,
			"reason" => $reason,
			"created_at" => new \DateTime(),
		]);
	}

	public function report(CustomPlayer $victim, string $reason) : void {
		$this->provider->execute(QueryManager::get("sanction.report.apply"), [
			"player_id" => $this->playerId,
			"victim_id" => $victim->playerId,
			"reason" => $reason,
			"created_at" => new \DateTime(),
		]);
	}

	public function isBan() : bool {
		$result = $this->provider->execute(QueryManager::get("sanction.ban.check"), [
			"player_id" => $this->playerId,
		]);
		return !empty($result);
	}

	public function ban(CustomPlayer $mod, string $reason, \DateTime $expirationDate) : void {
		$this->provider->execute(QueryManager::get("sanction.ban.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod->playerId,
			"reason" => $reason,
			"expiration_date" => $expirationDate,
		]);
		$this->kick();
	}

	public function unban() : void {
		$this->provider->execute(QueryManager::get("sanction.ban.remove"), [
			"player_id" => $this->playerId,
		]);
	}

	public function isMute() : bool {
		$result = $this->provider->execute(QueryManager::get("sanction.mute.check"), [
			"player_id" => $this->playerId,
		]);
		return !empty($result);
	}

	public function mute(CustomPlayer $mod, string $reason, \DateTime $expirationDate) : void {
		$this->provider->execute(QueryManager::get("sanction.mute.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod->playerId,
			"reason" => $reason,
			"expiration_date" => $expirationDate,
		]);
		$this->kick();
	}

	public function unmute() : void {
		$this->provider->execute(QueryManager::get("sanction.mute.remove"), [
			"player_id" => $this->playerId,
		]);
	}
}
