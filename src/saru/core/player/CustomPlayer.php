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
use pocketmine\scheduler\ClosureTask;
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
use saru\core\utils\Promise;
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
		$this->getRank()->then(function(ERank $rank) use ($supplements) {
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
		});
	}

	public function removePermissions(array $supplements = []) : void {
		$this->getRank()->then(function(ERank $rank) use ($supplements) {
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
		});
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

	public function getChatFormat(string $message): Promise {
		return $this->getRank()->then(function(ERank $rank = null) use ($message) {
			$name = $this->getDisplayName();
			if (is_null($rank)) {
				return TextFormat::GRAY . $name . TextFormat::RESET . TextFormat::AQUA . " » §f{$message}";
			}
			return TextFormat::BLUE . "[" . $rank->getDisplayName() . "] " .
				$rank->getColor() . $name . TextFormat::RESET . TextFormat::AQUA . " » §f{$message}";
		});
	}

	public function createPlayerInDatabase(): Promise
	{
		$uuid = $this->getUUID();
		return $this->provider->execute(QueryManager::get("player.check"), ["uuid" => $uuid])->then(function($result) use ($uuid) {
			if ($result[0]['count'] > 0) {
				return $this; // Player already exists
			}

			return $this->provider->execute(QueryManager::get("player.create.simple"), [
				"uuid" => $uuid,
				"name" => $this->getName()
			])->then(function($result) {
				return $this->getPlayerID(); // returns Promise<int>
			})->then(function($playerId) {
				$this->playerId = $playerId; // important!
				return $this->provider->execute(QueryManager::get("player.create.stats"), [
					"player_id" => $playerId
				])->then(function() use ($playerId) {
					return $this->provider->execute(QueryManager::get("player.create.link"), [
						"player_id" => $playerId
					]);
				});
			})->then(function() {
				// return $this->setDefaultSettings();
			})->then(function() {
				return $this;
			});
		});
	}

	private function getCachedValue(string $cacheProperty, string $queryKey, array $params, callable $transform = null): Promise {
		if ($this->$cacheProperty !== null) {
			return Promise::staticResolve($this->$cacheProperty);
		}
		return $this->provider->execute(QueryManager::get($queryKey), $params)->then(function ($result) use ($cacheProperty, $transform) {
			$value = $result;
			if (is_array($result) && isset($result[0])) {
				$value = $transform ? $transform($result[0]) : $result[0];
			}
			$this->$cacheProperty = $value;
			return $value;
		});
	}

	private function getCachedInt(string $cacheProperty, string $queryKey, array $params): Promise {
		return $this->getCachedValue($cacheProperty, $queryKey, $params, fn($row) => (int)$row[array_key_first($row)]);
	}

	public function getSummary(): Promise {
		return $this->provider->execute(QueryManager::get("player.select.summary"), [
			"player_id" => $this->playerId,
		])->then(fn($result) => $result[0] ?? [
			"warn_count" => 0,
			"report_count" => 0,
			"mute_count" => 0,
			"ban_count" => 0,
		]);
	}

	public function getPlayerID(): Promise {
		if ($this->playerId !== null) {
			return Promise::staticResolve($this->playerId);
		}
		return $this->provider->execute(QueryManager::get("player.select.id"), [
			"uuid" => $this->getUUID()
		])->then(function ($result) {
			$this->playerId = is_array($result) && isset($result[0]['player_id']) ? $result[0]['player_id'] : $result;
			return $this->playerId;
		});
	}

	public function getLang(): Promise {
		return $this->getCachedValue("lang", "player.lang.select", ["player_id" => $this->playerId], fn($row) => $row["lang"]);
	}

	public function setLang(string $lang): Promise {
		$core = Core::getInstance();
		if (!isset($core->availableLanguages[$lang])) {
			return Promise::staticResolve();
		}
		$this->lang = $lang;
		return $this->provider->execute(QueryManager::get("player.lang.update"), [
			"lang" => $lang,
			"player_id" => $this->playerId,
		]);
	}

	public function getRank(): Promise {
		return $this->getCachedValue("rank", "player.role.select", ["player_id" => $this->playerId], fn($row) => ERank::from($row))
			->then(fn($rank) => $rank ?? "guest");
	}

	public function setRank(ERank $rank): Promise {
		if ($this->rank === $rank) {
			return Promise::staticResolve();
		}
		if (!in_array($rank, ERank::cases(), true)) {
			return Promise::staticReject(new InvalidArgumentException("Invalid rank provided"));
		}
		$this->rank = $rank;
		return $this->provider->execute(QueryManager::get("player.role.update"), [
			"role" => $rank->value,
			"player_id" => $this->playerId,
		])->then(fn() => $this->recalculatePermissions());
	}

	public function getBananas(): Promise {
		return $this->getCachedInt("banana", "player.bananas.select", ["player_id" => $this->playerId]);
	}

	private function modifyBananas(int $amount, string $queryKey): Promise {
		if ($amount <= 0) {
			$this->sendMessage("BANANA_INVALID_AMOUNT");
			return Promise::staticResolve();
		}
		if ($queryKey === "player.bananas.decrease") {
			if ($this->banana - $amount < 0) {
				$this->sendMessage("BANANA_CANT_BE_MINUS");
				return Promise::staticResolve();
			}
			if ($this->banana < $amount) {
				$this->sendMessage("BANANA_NOT_ENOUGH");
				return Promise::staticResolve();
			}
		}
		return $this->provider->execute(QueryManager::get($queryKey), [
			"amount" => $amount,
			"player_id" => $this->playerId,
		])->then(function () use ($amount, $queryKey) {
			if ($queryKey === "player.bananas.increase") {
				$this->banana += $amount;
			} else {
				$this->banana -= $amount;
			}
		});
	}

	public function addBananas(int $amount): Promise {
		return $this->modifyBananas($amount, "player.bananas.increase");
	}

	public function removeBananas(int $amount): Promise {
		return $this->modifyBananas($amount, "player.bananas.decrease");
	}

	public function getHosts(): Promise {
		return $this->getCachedInt("host", "player.host.select", ["player_id" => $this->playerId]);
	}

	public function addHost(): Promise {
		return $this->provider->execute(QueryManager::get("player.host.add"), ["player_id" => $this->playerId])
			->then(fn() => $this->host++);
	}

	public function useHost(): Promise {
		if ($this->host <= 0) {
			$this->sendMessage("HOST_CANT_BE_MINUS");
			return Promise::staticResolve();
		}

		return $this->provider->execute(QueryManager::get("player.host.use"), ["player_id" => $this->playerId])
			->then(fn() => $this->host--);
	}

	private function getSanctions(string $queryKey, callable $mapFn): Promise {
		return $this->provider->execute(QueryManager::get($queryKey), ["player_id" => $this->playerId])
			->then(fn(array $results) => array_map($mapFn, $results));
	}

	public function getWarns(): Promise {
		return $this->getSanctions("sanction.warn.resume", fn($row) => new Warn(
			id: (int)$row['warn_id'],
			playerId: (int)$row["player_id"],
			modId: (int)$row["staff_id"],
			type: $row["type"],
			issuedAt: new \DateTime($row["created_at"]),
			reason: $row["reason"],
		));
	}

	public function warn(CustomPlayer|CommandSender $mod, string $type, string $reason): Promise {
		if (!EWarnType::tryFrom($type)) {
			return Promise::staticReject(new \InvalidArgumentException("Invalid warn type: $type"));
		}
		if (!Utils::canApplySanction($mod, $this, "warn")) {
			return Promise::staticResolve();
		}
		return $this->provider->execute(QueryManager::get("sanction.warn.apply"), [
			"player_id" => $this->playerId,
			"staff_id" => $mod instanceof CustomPlayer ? $mod->playerId : -1,
			"type" => $type,
			"reason" => $reason
		]);
	}

	public function getReports(): Promise {
		return $this->getSanctions("sanction.report.resume", fn($row) => new Report(
			id: (int)$row['report_id'],
			playerId: (int)$row["player_id"],
			victimId: (int)$row["victim_id"],
			type: $row["type"],
			createdAt: new \DateTime($row["created_at"]),
			reason: $row["reason"],
		));
	}

	public function report(CustomPlayer $victim, string $type, string $reason): Promise {
		return new Promise(function($resolve, $reject) use ($victim, $type, $reason) {
			if (!EReportType::tryFrom($type)) {
				$reject(new \InvalidArgumentException("Invalid report type: $type"));
				return;
			}
			$this->provider->execute(QueryManager::get("sanction.report.apply"), [
				"player_id" => $this->playerId,
				"victim_id" => $victim->playerId,
				"type" => $type,
				"reason" => $reason
			])->then(fn() => $resolve(null))->catch($reject);
		});
	}

	private function isSanctionActive(string $queryKey): Promise {
		return $this->provider->execute(QueryManager::get($queryKey), ["player_id" => $this->playerId])
			->then(fn($result) => !empty($result));
	}

	public function isBan(): Promise {
		return $this->isSanctionActive("sanction.ban.check");
	}

	public function getBans(): Promise {
		return $this->getSanctions("sanction.ban.resume", fn($row) => new Ban(
			id: (int)$row['ban_id'],
			playerId: (int)$row["player_id"],
			modId: (int)$row["staff_id"],
			type: $row["type"],
			expirationDate: new \DateTime($row["expiration_date"]),
			createdAt: new \DateTime($row["created_at"]),
			reason: $row["reason"],
		));
	}

	public function getActiveBan(): Ban {
		return $this->provider->execute(QueryManager::get("sanction.ban.check"), [
			"player_id" => $this->playerId,
		])->then(function(array $results): ?Ban {
			$row = $results[0] ?? null;
			if ($row === null) {
				return null;
			}
			return new Ban(
				id: (int)$row['ban_id'],
				playerId: (int)$row["player_id"],
				modId: (int)$row["staff_id"],
				type: $row["type"],
				expirationDate: new \DateTime($row["expiration_date"]),
				createdAt: new \DateTime($row["created_at"]),
				reason: $row["reason"],
			);
		});
	}

	public function ban(CustomPlayer|CommandSender $mod, string $type, string $reason, \DateTime $expirationDate): Promise {
		return new Promise(function($resolve, $reject) use ($mod, $type, $reason, $expirationDate) {
			if (!EBanType::tryFrom($type)) {
				$reject(new \InvalidArgumentException("Invalid ban type: $type"));
				return;
			}
			if (!Utils::canApplySanction($mod, $this, "ban")) {
				$resolve(null);
				return;
			}
			$this->provider->execute(QueryManager::get("sanction.ban.apply"), [
				"player_id" => $this->playerId,
				"staff_id" => $mod instanceof CustomPlayer ? $mod->playerId : -1,
				"type" => $type,
				"reason" => $reason,
				"expiration_date" => $expirationDate->format("Y-m-d H:i:s"),
			])->then(function() use ($reason, $resolve) {
				Core::getInstance()->getScheduler()->scheduleTask(new ClosureTask(fn() => $this->kick($reason)));
				$resolve(null);
			})->catch($reject);
		});
	}

	public function unban(): Promise {
		return $this->provider->execute(QueryManager::get("sanction.ban.remove"), [
			"player_id" => $this->playerId,
		]);
	}

	public function isMute(): Promise {
		return $this->isSanctionActive("sanction.mute.check");
	}

	public function getMutes(): Promise {
		return $this->getSanctions("sanction.mute.resume", fn($row) => new Mute(
			id: (int)$row['mute_id'],
			playerId: (int)$row["player_id"],
			modId: (int)$row["staff_id"],
			type: $row["type"],
			expirationDate: $row["expiration_date"],
			createdAt: $row["created_at"],
			reason: $row["reason"],
		));
	}

	public function mute(CustomPlayer|CommandSender $mod, string $type, string $reason, \DateTime $expirationDate): Promise {
		return new Promise(function($resolve, $reject) use ($mod, $type, $reason, $expirationDate) {
			if (!EMuteType::tryFrom($type)) {
				$reject(new \InvalidArgumentException("Invalid mute type: $type"));
				return;
			}
			if (!Utils::canApplySanction($mod, $this, "mute")) {
				$resolve(null);
				return;
			}
			$this->provider->execute(QueryManager::get("sanction.mute.apply"), [
				"player_id" => $this->playerId,
				"staff_id" => $mod instanceof CustomPlayer ? $mod->playerId : -1,
				"type" => $type,
				"reason" => $reason,
				"expiration_date" => $expirationDate->format("Y-m-d H:i:s"),
			])->then(function() use ($resolve) {
				$resolve(null);
			})->catch($reject);
		});
	}


	public function unmute(): Promise {
		return $this->provider->execute(QueryManager::get("sanction.mute.remove"), [
			"player_id" => $this->playerId,
		]);
	}
}
