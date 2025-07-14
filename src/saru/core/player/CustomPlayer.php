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

use http\Exception\InvalidArgumentException;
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
use pocketmine\utils\TextFormat;
use saru\core\api\Scoreboard;
use saru\core\Core;
use saru\core\database\models\ban\Ban;
use saru\core\database\models\ban\EBanType;
use saru\core\database\models\mute\EMuteType;
use saru\core\database\models\mute\Mute;
use saru\core\database\models\report\EReportType;
use saru\core\database\models\report\Report;
use saru\core\database\models\warn\EWarnType;
use saru\core\database\models\warn\Warn;
use saru\core\database\provider\IProvider;
use saru\core\database\QueryManager;
use saru\core\utils\Utils;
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

	public function getChatFormat(string $message): string {
		$rank = $this->getRank();
		$name = $this->getDisplayName();

		if (is_null($rank)) { // Guest
			return TextFormat::GRAY . $name . TextFormat::RESET . TextFormat::AQUA . " » §f{$message}";
		}

		return TextFormat::BLUE . "[" . $rank->getDisplayName() . "] " .
			$rank->getColor() . $name . TextFormat::RESET . TextFormat::AQUA . " » §f{$message}";
	}

	private function createPlayerInDatabase(): void {
		if ($this->hasPlayedBefore()) return;

		$this->provider->execute(QueryManager::get("player.create"), [
			"uuid" => $this->getUUID(),
			"name" => $this->getName(),
		]);
	}

	public function getSummary(): array {
		$result = $this->provider->execute(QueryManager::get("player.select.summary"), [
			"player_id" => $this->playerId,
		]);

		if (isset($result[0])) {
			return $result[0];
		}

		return [
			"warn_count" => 0,
			"report_count" => 0,
			"mute_count" => 0,
			"ban_count" => 0,
		];
	}

	private function getPlayerID(): string {
		if ($this->playerId !== null) {
			return $this->playerId;
		}

		return $this->provider->execute(QueryManager::get("player.select.id"), [
			"uuid" => $this->getUUID()
		]);
	}

	public function getLang(): string {
		if ($this->lang !== null) {
			return $this->lang;
		}

		$this->lang = $this->provider->execute(QueryManager::get("player.lang.select"), [
			"player_id" => $this->playerId,
		]);

		return $this->lang;
	}

	public function setLang(string $lang): void {
		$core = Core::getInstance();
		if (!isset($core->availableLanguages[$lang])) {
			return;
		}

		$this->lang = $lang;
		$this->provider->execute(QueryManager::get("player.lang.update"), [
			"lang" => $lang,
			"player_id" => $this->playerId,
		]);
	}

	public function getRank(): ERank {
		if ($this->rank !== null) {
			return $this->rank;
		}

		$result = $this->provider->execute(QueryManager::get("player.role.select"), [
			"player_id" => $this->playerId,
		]);

		$this->rank = ERank::from($result);
		return $this->rank;
	}

	public function setRank(ERank $rank): void {
		if ($this->rank === $rank) {
			return; // Nothing to do if new rank is same as old one
		}

		// Optional check since Erank is typed in param but "Sait-on jamais" ;)
		if (!in_array($rank, ERank::cases(), true)) {
			throw new InvalidArgumentException("Invalid rank provided");
		}

		$this->rank = $rank;
		$this->provider->execute(QueryManager::get("player.role.update"), [
			"role" => $rank->value,
			"player_id" => $this->playerId,
		]);

		$this->recalculatePermissions();
	}

	public function getBananas(): int {
		if ($this->banana !== null) {
			return $this->banana;
		}

		$this->banana = (int) $this->provider->execute(QueryManager::get("player.bananas.select"), [
			"player_id" => $this->playerId,
		]);

		return $this->banana;
	}

	public function addBananas(int $amount): void {
		if ($amount <= 0) {
			$this->sendMessage("BANANA_INVALID_AMOUNT");
			return;
		}

		$this->provider->execute(QueryManager::get("player.bananas.increase"), [
			"amount" => $amount,
			"player_id" => $this->playerId,
		]);
		$this->banana += $amount;
	}

	public function removeBananas(int $amount): void {
		if ($amount <= 0) {
			$this->sendMessage("BANANA_INVALID_AMOUNT");
			return;
		}

		if ($this->banana - $amount <= 0) {
			$this->sendMessage("BANANA_CANT_BE_MINUS");
			return;
		}

		if ($this->banana < $amount) {
			$this->sendMessage("BANANA_NOT_ENOUGH");
			return;
		}

		$this->provider->execute(QueryManager::get("player.bananas.decrease"), [
			"amount" => $amount,
			"player_id" => $this->playerId,
		]);
		$this->banana -= $amount;
	}

	public function getHosts(): int {
		if ($this->host !== null) {
			return $this->host;
		}

		$this->host = (int) $this->provider->execute(QueryManager::get("player.host.select"), [
			"player_id" => $this->playerId,
		]);

		return $this->host;
	}

	public function addHost(): void {
		$this->provider->execute(QueryManager::get("player.host.add"), [
			"player_id" => $this->playerId,
		]);
		$this->host++;
	}

	public function useHost(): void {
		if ($this->host <= 0) {
			$this->sendMessage("HOST_CANT_BE_MINUS");
			return;
		}

		$this->provider->execute(QueryManager::get("player.host.use"), [
			"player_id" => $this->playerId,
		]);
		$this->host--;
	}

	public function getWarns() : array {
		$results = $this->provider->execute(QueryManager::get("sanction.warn.resume"), [
			"player_id" => $this->playerId,
		]);

		$warns = [];
		foreach ($results as $row) {
			$warns[] = new Warn(
				id: (int)$row['warn_id'],
				playerId: (int)$row["player_id"],
				modId: (int)$row["staff_id"],
				type: $row["type"],
				issuedAt: new \DateTime($row["created_at"]),
				reason: $row["reason"],
			);
		}

		return $warns;
	}

	public function warn(CustomPlayer $mod, string $type, string $reason) : void {
		if (!EWarnType::tryFrom($type)) {
			throw new \InvalidArgumentException("Invalid warn type: $type");
		}

		if (!Utils::canApplySanction($mod, $this, "warn")) {
			return;
		}

		$this->provider->execute(QueryManager::get("sanction.warn.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod->playerId,
			"type" => $type,
			"reason" => $reason
		]);
	}

	public function getReports() : array {
		$results = $this->provider->execute(QueryManager::get("sanction.report.resume"), [
			"player_id" => $this->playerId,
		]);

		$reports = [];
		foreach ($results as $row) {
			$reports[] = new Report(
				id: (int)$row['report_id'],
				playerId: (int)$row["player_id"],
				victimId: (int)$row["victim_id"],
				type: $row["type"],
				createdAt: new \DateTime($row["created_at"]),
				reason: $row["reason"],
			);
		}

		return $reports;
	}

	public function report(CustomPlayer $victim, string $type, string $reason) : void {
		if (!EReportType::tryFrom($type)) {
			throw new \InvalidArgumentException("Invalid report type: $type");
		}

		$this->provider->execute(QueryManager::get("sanction.report.apply"), [
			"player_id" => $this->playerId,
			"victim_id" => $victim->playerId,
			"type" => $type,
			"reason" => $reason
		]);
	}

	public function isBan() : bool {
		$result = $this->provider->execute(QueryManager::get("sanction.ban.check"), [
			"player_id" => $this->playerId,
		]);
		return !empty($result);
	}

	public function getBans() : array {
		$results = $this->provider->execute(QueryManager::get("sanction.ban.resume"), [
			"player_id" => $this->playerId,
		]);

		$bans = [];
		foreach ($results as $row) {
			$bans[] = new Ban(
				id: (int)$row['ban_id'],
				playerId: (int)$row["player_id"],
				modId: (int)$row["staff_id"],
				type: $row["type"],
				expirationDate: new \DateTime($row["expiration_date"]),
				createdAt: new \DateTime($row["created_at"]),
				reason: $row["reason"],
			);
		}

		return $bans;
	}

	public function getActiveBan() : ?Ban {
		$row = $this->provider->execute(QueryManager::get("sanction.ban.check"), [
			"player_id" => $this->playerId,
		])[0] ?? null;

		if ($row === null) return null;

		return new Ban(
			id: (int)$row['ban_id'],
			playerId: (int)$row["player_id"],
			modId: (int)$row["staff_id"],
			type: $row["type"],
			expirationDate: new \DateTime($row["expiration_date"]),
			createdAt: new \DateTime($row["created_at"]),
			reason: $row["reason"],
		);
	}

	public function ban(CustomPlayer $mod, string $type, string $reason, \DateTime $expirationDate): void {
		if (!EBanType::tryFrom($type)) {
			throw new \InvalidArgumentException("Invalid ban type: $type");
		}

		if (!Utils::canApplySanction($mod, $this, "ban")) {
			return;
		}

		$this->provider->execute(QueryManager::get("sanction.ban.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod->playerId,
			"type" => $type,
			"reason" => $reason,
			"expiration_date" => $expirationDate->format("Y-m-d H:i:s"),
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

	public function getMutes() : array {
		$results = $this->provider->execute(QueryManager::get("sanction.mute.resume"), [
			"player_id" => $this->playerId,
		]);

		$mutes = [];
		foreach ($results as $row) {
			$mutes[] = new Mute(
				id: (int)$row['mute_id'],
				playerId: (int)$row["player_id"],
				modId: (int)$row["staff_id"],
				type: $row["type"],
				expirationDate: $row["expiration_date"],
				createdAt: $row["created_at"],
				reason: $row["reason"],
			);
		}

		return $mutes;
	}

	public function mute(CustomPlayer $mod, string $type, string $reason, \DateTime $expirationDate) : void {
		if (!EMuteType::tryFrom($type)) {
			throw new \InvalidArgumentException("Invalid mute type: $type");
		}

		if (!Utils::canApplySanction($mod, $this, "mute")) {
			return;
		}

		$this->provider->execute(QueryManager::get("sanction.mute.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod->playerId,
			"type" => $type,
			"reason" => $reason,
			"expiration_date" => $expirationDate->format("Y-m-d H:i:s"),
		]);
	}

	public function unmute() : void {
		$this->provider->execute(QueryManager::get("sanction.mute.remove"), [
			"player_id" => $this->playerId,
		]);
	}
}
