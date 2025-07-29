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

use pocketmine\command\CommandSender;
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
use saru\core\database\models\ban\Ban;
use saru\core\database\provider\IProvider;
use function str_replace;

final class CustomPlayer extends Player {

	private ?int $host;
	private ?int $banana;
	private ?string $lang;
	private ?ERank $rank;

	public ?string $playerId;
	private ?IProvider $provider;
	private ?Scoreboard $scoreboard;

	public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag) {
		parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);

		$this->playerId = null;
		$this->scoreboard = null;
		$this->provider = Core::getInstance()->getProvider();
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
		$rank = "";
		$permissions = $rank->getPermissions();

		if (!empty($supplements)) {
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
		$rank = "";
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

	public function getChatFormat(string $message) {

	}

	public function createPlayerInDatabase(): void
	{
		$this->provider->execute("player.create.simple", [
			"uuid" => $this->getUUID(),
			"name" => $this->getName(),
		], "generic");
	}

	public function getSummary() {

	}

	public function getPlayerID() {

	}

	public function getLang() {

	}

	public function setLang(string $lang) {

	}

	public function getRank() {

	}

	public function setRank(ERank $rank) {

	}

	public function getBananas() {

	}

	private function modifyBananas(int $amount, string $queryKey) {

	}

	public function addBananas(int $amount) {

	}

	public function removeBananas(int $amount) {

	}

	public function getHosts() {

	}

	public function addHost() {

	}

	public function useHost() {

	}

	private function getSanctions() {

	}

	public function getWarns() {

	}

	public function warn(CustomPlayer|CommandSender $mod, string $type, string $reason) {

	}

	public function getReports() {

	}

	public function report(CustomPlayer $victim, string $type, string $reason) {

	}

	private function isSanctionActive() {

	}

	public function isBan() {

	}

	public function getBans() {

	}

	public function getActiveBan(): Ban {

	}

	public function ban(CustomPlayer|CommandSender $mod, string $type, string $reason, \DateTime $expirationDate) {

	}

	public function unban() {

	}

	public function isMute() {

	}

	public function getMutes() {

	}

	public function mute(CustomPlayer|CommandSender $mod, string $type, string $reason, \DateTime $expirationDate) {

	}

	public function unmute() {

	}
}
