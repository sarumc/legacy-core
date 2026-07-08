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
use pocketmine\player\chat\ChatFormatter;
use pocketmine\player\chat\LegacyRawChatFormatter;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use pocketmine\world\Position;
use saru\core\Core;
use saru\core\translation\TranslationManager;

use function array_merge;
use function count;
use function is_null;
use function str_replace;
use function trim;

final class CustomPlayer extends Player
{
	use SanctionTrait;
	use DataTrait;

	private ?int $host;
	private ?int $banana;
	private ?string $lang;
	private ?ERank $rank;

	public ?string $playerId;
	private ?Scoreboard $scoreboard;

	public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag)
	{
		parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);

		$this->playerId = null;
		$this->scoreboard = null;
		$this->host = null;
		$this->banana = null;
		$this->lang = null;
		$this->rank = null;
	}

	public function getName() : string
	{
		return str_replace(" ", "_", parent::getName());
	}

	public function getUUID() : string
	{
		return $this->getUniqueId()->toString();
	}

	/**
	 * Snapshot the player's real skin and display name at join.
	 * Called by {@link PlayerListener::onJoin}.
	 */

	public function sendErrorMessage(string $message, array $params = []) : void
	{
		$this->sendLocalizedMessage($message, PlayerMessageType::ERROR, $params);
	}

	public function sendLocalizedMessage(string $key, PlayerMessageType $type = PlayerMessageType::INFO, array $params = []) : void
	{
		$lang = $this->getLang() ?? TranslationManager::DEFAULT_LANG;

		$typePrefix = TranslationManager::translate($type->value, $lang);
		$content = TranslationManager::translate($key, $lang, $params);

		parent::sendMessage(trim($typePrefix . ' ' . $content));
	}

	public function sendSound(string $name, float $volume = 0.5) : void
	{
		$pk = new PlaySoundPacket();
		$pk->soundName = $name;
		$pk->pitch = 1;
		$pk->x = $this->getPosition()->x;
		$pk->y = $this->getPosition()->y;
		$pk->z = $this->getPosition()->z;
		$pk->volume = $volume;
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function sendScreenAnimation(int $animationType) : void
	{
		$pk = new OnScreenTextureAnimationPacket();
		$pk->effectId = $animationType;
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function sendParticularNameTag(Player $target, string $nameTag) : void
	{
		$pk = new SetActorDataPacket();
		$pk->actorRuntimeId = $target->getId();
		$pk->metadata = [EntityMetadataProperties::NAMETAG => [EntityMetadataTypes::STRING, $nameTag]];
		$this->getNetworkSession()->sendDataPacket($pk);
	}

	public function addPermissions(array $supplements = []) : void
	{
		$rank = $this->getRank();
		$permissions = $rank->getPermissions();

		if (!empty($supplements)) {
			$permissions = array_merge($permissions, $supplements);
		}

		foreach ($permissions as $permission) {
			$this->addAttachment(Core::getInstance(), $permission, true);
		}

		$this->recalculatePermissions();
	}

	public function removePermissions(array $supplements = []) : void
	{
		$rank = $this->getRank();
		$permissions = $rank->getPermissions();

		if (count($supplements) > 0) {
			$permissions = array_merge($permissions, $supplements);
		}

		foreach ($permissions as $permission) {
			$attachment = $this->addAttachment(Core::getInstance());
			$attachment->setPermission($permission, false);
		}

		$this->recalculatePermissions();
	}

	public function getScoreboard() : ?Scoreboard
	{
		return $this->scoreboard;
	}

	public function setScoreboard(?Scoreboard $scoreboard) : ?Scoreboard
	{
		return $this->scoreboard = $scoreboard;
	}

	public function sendScoreboard() : void
	{
		if (!is_null($this->scoreboard)) {
			$scoreboard = new SetDisplayObjectivePacket();

			$scoreboard->displayName = $this->scoreboard->displayName;
			$scoreboard->objectiveName = $this->scoreboard->objectiveName;
			$scoreboard->displaySlot = $this->scoreboard->displaySlot;
			$scoreboard->sortOrder = $this->scoreboard->sortOrder;
			$scoreboard->criteriaName = $this->scoreboard->criteriaName;

			$this->getNetworkSession()->sendDataPacket($scoreboard);

			$scorePacket = new SetScorePacket();
			$scorePacket->type = SetScorePacket::TYPE_CHANGE;

			foreach ($this->scoreboard->lines as $index => $line) {
				$entry = new ScorePacketEntry();
				$entry->objectiveName = $this->scoreboard->objectiveName;
				$entry->customName = $line;
				$entry->score = $index + 1;
				$entry->scoreboardId = $index + 1;
				$entry->type = ScorePacketEntry::TYPE_FAKE_PLAYER;

				$scorePacket->entries[] = $entry;
			}

			$this->getNetworkSession()->sendDataPacket($scorePacket);
		}
	}

	public function sendToDefaultWorld() : void
	{
		$world = Core::getInstance()->getServer()->getWorldManager()->getDefaultWorld();
		$position = $world->getSafeSpawn();
		$this->teleport(new Position($position->getX(), $position->getY(), $position->getZ(), $world), 0, 0);
	}

	public function getChatFormat() : ChatFormatter
	{
		$rank = $this->getRank();

		if ($rank === ERank::RANK_GUEST) {
			$format = "[{%0}] » {%1}";
		} else {
			$format = "{$rank->getColor()}[{$rank->getDisplayName()}] [{%0}]" . TextFormat::RESET . TextFormat::GRAY . " » §f{%1}";
		}

		return new LegacyRawChatFormatter($format);
	}

	public function getDisguiseChatFormat() : ChatFormatter
	{
		$rank = ERank::RANK_GUEST;
		return new LegacyRawChatFormatter("{$rank->getColor()}[{$rank->getDisplayName()}] [{$this->getDisplayName()}]" . TextFormat::RESET . TextFormat::GRAY . " » §f{%1}");
	}

}
