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
use pocketmine\entity\Skin;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use pocketmine\world\Position;
use saru\core\api\Scoreboard;
use saru\core\Core;
use saru\core\database\Database;
use saru\core\database\models\ban\Ban;
use saru\core\translation\TranslationManager;
use saru\core\utils\Internet;
use saru\core\utils\PlayerUtils;

use function abs;
use function array_merge;
use function count;
use function is_null;
use function str_replace;
use function trim;

final class CustomPlayer extends Player
{
    private ?int $host;
    private ?int $banana;
    private ?string $lang;
    private ?ERank $rank;

    public ?string $playerId;
    private ?Scoreboard $scoreboard;

    /** Stored at join — used to restore appearance after undisguise. */
    private ?Skin $originalSkin = null;
    private string $originalDisplayName = '';

    private bool $vanished = false;
    private bool $afk = false;
    private int $lastActivity;

    public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag)
    {
        parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);

        $this->playerId = null;
        $this->scoreboard = null;
        $this->host = null;
        $this->banana = null;
        $this->lang = null;
        $this->rank = null;
        $this->lastActivity = time();
    }

    public function getName(): string
    {
        return str_replace(" ", "_", parent::getName());
    }

    public function getUUID(): string
    {
        return $this->getUniqueId()->toString();
    }


    /**
     * Snapshot the player's real skin and display name at join.
     * Called by {@link PlayerListener::onJoin}.
     */
    public function saveOriginalAppearance(): void
    {
        $this->originalSkin        = $this->getSkin();
        $this->originalDisplayName = $this->getDisplayName();
    }

    /**
     * Restore the original skin and display name.
     * Called by undisguise commands.
     */
    public function restoreOriginalAppearance(): void
    {
        if ($this->originalSkin !== null) {
            $this->setSkin($this->originalSkin);
        }
        if ($this->originalDisplayName !== '') {
            $this->setDisplayName($this->originalDisplayName);
        }

        $this->setNameTag(
            $this->getRank()->getColor() . $this->getName() . TextFormat::RESET
        );
    }

    public function getOriginalSkin(): ?Skin
    {
        return $this->originalSkin;
    }

    public function getOriginalDisplayName(): string
    {
        return $this->originalDisplayName;
    }

    public function isVanished(): bool
    {
        return $this->vanished;
    }

    public function setVanished(bool $vanished): void
    {
        $this->vanished = $vanished;
        $this->setInvisible($vanished);
        if ($vanished) {
            $this->setNameTag('§7[V] §f' . $this->getName());
        } else {
            $this->setNameTag($this->getRank()->getColor() . $this->getName() . TextFormat::RESET);
        }
    }

    public function isAlive(): bool
    {
        return $this->isOnline() && $this->getGamemode() === 0;
    }

    public function isAFK(): bool
    {
        return $this->afk;
    }

    public function setAFK(bool $afk): void
    {
        $this->afk = $afk;
        $this->lastActivity = time();
        if ($afk) {
            $this->setNameTag('§7[AFK] ' . $this->getName());
        } else {
            $this->setNameTag($this->getRank()->getColor() . $this->getName());
        }
    }

    public function getLastActivity(): int
    {
        return $this->lastActivity;
    }

    public function touchActivity(): void
    {
        $this->lastActivity = time();
        if ($this->afk) {
            $this->setAFK(false);
        }
    }

    public function sendErrorMessage(string $message, array $params = []): void
    {
        $this->sendLocalizedMessage($message, PlayerMessageType::ERROR, $params);
    }

    public function sendLocalizedMessage(string $key, PlayerMessageType $type = PlayerMessageType::INFO, array $params = []): void
    {
        $lang = $this->getLang() ?? TranslationManager::DEFAULT_LANG;

        $typePrefix = TranslationManager::translate($type->value, $lang);
        $content    = TranslationManager::translate($key, $lang, $params);

        parent::sendMessage(trim($typePrefix . ' ' . $content));
    }

    public function sendSound(string $name, float $volume = 0.5): void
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

    public function sendScreenAnimation(int $animationType): void
    {
        $pk = new OnScreenTextureAnimationPacket();
        $pk->effectId = $animationType;
        $this->getNetworkSession()->sendDataPacket($pk);
    }

    public function sendParticularNameTag(Player $target, string $nameTag): void
    {
        $pk = new SetActorDataPacket();
        $pk->actorRuntimeId = $target->getId();
        $pk->metadata = [EntityMetadataProperties::NAMETAG => [EntityMetadataTypes::STRING, $nameTag]];
        $this->getNetworkSession()->sendDataPacket($pk);
    }

    public function addPermissions(array $supplements = []): void
    {
        $rank = $this->getRank();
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

    public function removePermissions(array $supplements = []): void
    {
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

    public function getScoreboard(): ?Scoreboard
    {
        return $this->scoreboard;
    }

    public function setScoreboard(?Scoreboard $scoreboard): ?Scoreboard
    {
        return $this->scoreboard = $scoreboard;
    }

    public function sendScoreboard(): void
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

    public function sendToDefaultWorld(): void
    {
        $world = Core::getInstance()->getServer()->getWorldManager()->getDefaultWorld();
        $position = $world->getSafeSpawn();
        $this->teleport(new Position($position->getX(), $position->getY(), $position->getZ(), $world), 0, 0);
    }

    public function getChatFormat(): ChatFormatter
    {
        $rank = $this->getRank();

        if ($rank === ERank::RANK_GUEST) {
            $format = "[{%0}] » {%1}";
        } else {
            $format = "{$rank->getColor()}[{$rank->getDisplayName()}] [{%0}]" . TextFormat::RESET . TextFormat::GRAY . " » §f{%1}";
        }

        return new LegacyRawChatFormatter($format);
    }

    public function getDisguiseChatFormat(): ChatFormatter
    {
        $rank = ERank::RANK_GUEST;
        return new LegacyRawChatFormatter("{$rank->getColor()}[{$rank->getDisplayName()}] [{$this->getDisplayName()}]" . TextFormat::RESET . TextFormat::GRAY . " » §f{%1}");
    }

    public function initPlayer(): void
    {
        $rows = Database::getProvider()->executeSelect("player.check", [
            "uuid" => $this->getUUID()
        ]);

        if (empty($rows)) {
            [$insertId, $affectedRows] = Database::getProvider()->executeInsert("player.create.simple", [
                "uuid" => $this->getUUID(),
                "name" => $this->getName(),
                "lang" => Internet::getGeolocation($this->getNetworkSession()->getIp())
            ]);

            $this->playerId = (string) $insertId;
            Database::getProvider()->executeInsert("player.create.stats", [
                "player_id" => $insertId
            ]);

            Database::getProvider()->executeInsert("player.create.link", [
                "player_id" => $insertId
            ]);
        } else {
            $playerId = $this->getPlayerId();
            if ($playerId === null) {
                return;
            }

            Database::getProvider()->executeChange("player.last_login.update", [
                "player_id" => (int) $playerId,
            ]);

            $this->addPermissions();
        }
    }

    public function getSummary(): ?array
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return null;
        }

        $rows = Database::getProvider()->executeSelect("player.select.summary", [
            "player_id" => (int) $playerId
        ]);

        return $rows[0] ?? null;
    }

    public function getPlayerID(): ?string
    {
        if ($this->playerId !== null) {
            return $this->playerId;
        }

        $rows = Database::getProvider()->executeSelect("player.select.id", [
            "uuid" => $this->getUUID()
        ]);

        if (!empty($rows)) {
            $this->playerId = (string) $rows[0]["player_id"];
        }

        return $this->playerId;
    }

    public function getLang(): ?string
    {
        if ($this->lang !== null) {
            return $this->lang;
        }

        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return null;
        }

        $rows = Database::getProvider()->executeSelect("player.lang.select", [
            "player_id" => (int) $playerId
        ]);

        if (!empty($rows)) {
            $this->lang = $rows[0]["lang"];
        }

        return $this->lang;
    }

    public function setLang(string $lang): void
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return;
        }

        Database::getProvider()->executeChange("player.lang.update", [
            "player_id" => (int) $playerId,
            "lang" => $lang
        ]);

        $this->lang = $lang;
    }

    public function getRank(): ERank
    {
        if ($this->rank !== null) {
            return $this->rank;
        }

        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return ERank::RANK_GUEST; // Default rank
        }

        $rows = Database::getProvider()->executeSelect("player.role.select", [
            "player_id" => (int) $playerId
        ]);

        $rawRank = $rows[0]['role'] ?? ERank::RANK_GUEST->value;
        $this->rank = ERank::from($rawRank);

        return $this->rank;
    }

    public function setRank(ERank $rank): void
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return;
        }

        $this->removePermissions();

        // Administrate new rank
        Database::getProvider()->executeChange("player.role.update", [
            "player_id" => (int) $playerId,
            "role" => $rank->value
        ]);

        $this->rank = $rank;
    }

    public function getBananas(): int
    {
        if ($this->banana !== null) {
            return $this->banana;
        }

        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return 0;
        }

        $rows = Database::getProvider()->executeSelect("player.bananas.select", [
            "player_id" => (int) $playerId
        ]);

        if (!empty($rows)) {
            $this->banana = (int) $rows[0]["banana"];
        } else {
            $this->banana = 0;
        }

        return $this->banana;
    }

    private function modifyBananas(int $amount, string $queryKey): void
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return;
        }

        Database::getProvider()->executeChange($queryKey, [
            "player_id" => (int) $playerId,
            "amount" => abs($amount)
        ]);

        // Update cached value
        if ($this->banana !== null) {
            $this->banana += ($queryKey === "player.bananas.increase" ? $amount : -$amount);
        }
    }

    public function addBananas(int $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        $this->modifyBananas($amount, "player.bananas.increase");
    }

    public function removeBananas(int $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        $this->modifyBananas($amount, "player.bananas.decrease");
    }

    public function getHosts(): int
    {
        if ($this->host !== null) {
            return $this->host;
        }

        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return 0;
        }

        $rows = Database::getProvider()->executeSelect("player.host.select", [
            "player_id" => (int) $playerId
        ]);

        if (!empty($rows)) {
            $this->host = (int) $rows[0]["host"];
        } else {
            $this->host = 0;
        }

        return $this->host;
    }

    public function addHost(): void
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return;
        }

        Database::getProvider()->executeChange("player.host.add", [
            "player_id" => (int) $playerId
        ]);

        // Update cached value
        if ($this->host !== null) {
            $this->host++;
        }
    }

    public function useHost(): bool
    {
        if ($this->getHosts() <= 0) {
            return false;
        }

        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return false;
        }

        Database::getProvider()->executeChange("player.host.use", [
            "player_id" => (int) $playerId
        ]);

        // Update cached value
        if ($this->host !== null) {
            $this->host--;
        }

        return true;
    }

    private function getSanctions(string $queryName): array
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return [];
        }

        return Database::getProvider()->executeSelect($queryName, [
            "player_id" => (int) $playerId
        ]);
    }

    public function getWarns(): array
    {
        return $this->getSanctions("sanction.warn.resume");
    }

    public function warn(?CustomPlayer $mod, string $type, string $reason): void
    {
        $playerId = $this->getPlayerID();
        $staffId = $mod->getPlayerID() ?? -1;

        if ($playerId === null) {
            return;
        }

        PlayerUtils::canApplySanction($mod, $this, "warn");
        Database::getProvider()->executeInsert("sanction.warn.apply", [
            "player_id" => (int) $playerId,
            "staff_id" => (int) $staffId,
            "type" => $type,
            "reason" => $reason
        ]);
    }

    public function getReports(): array
    {
        return $this->getSanctions("sanction.report.resume");
    }

    public function report(CustomPlayer $victim, string $type, string $reason): void
    {
        $playerId = $this->getPlayerID();
        $victimId = $victim->getPlayerID();

        if ($playerId === null || $victimId === null) {
            return;
        }

        Database::getProvider()->executeInsert("sanction.report.apply", [
            "player_id" => (int) $playerId,
            "victim_id" => (int) $victimId,
            "type" => $type,
            "reason" => $reason
        ]);
    }

    private function isSanctionActive(string $checkQuery): bool
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return false;
        }

        $rows = Database::getProvider()->executeSelect($checkQuery, [
            "player_id" => (int) $playerId
        ]);

        return !empty($rows);
    }

    public function isBan(): bool
    {
        return $this->isSanctionActive("sanction.ban.check");
    }

    public function getBans(): array
    {
        return $this->getSanctions("sanction.ban.resume");
    }

    public function getActiveBan(): ?Ban
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return null;
        }

        $rows = Database::getProvider()->executeSelect("sanction.ban.check", [
            "player_id" => (int) $playerId
        ]);

        if (empty($rows)) {
            return null;
        }

        return Ban::fromArray($rows[0]);
    }

    public function ban(?CustomPlayer $mod, string $type, string $reason, \DateTime $expirationDate): void
    {
        $playerId = $this->getPlayerID();
        $staffId = $mod->getPlayerID() ?? -1;

        if ($playerId === null) {
            return;
        }

        PlayerUtils::canApplySanction($mod, $this, "ban");
        Database::getProvider()->executeInsert("sanction.ban.apply", [
            "player_id" => (int) $playerId,
            "staff_id" => (int) $staffId,
            "type" => $type,
            "reason" => $reason,
            "expiration_date" => $expirationDate->format('Y-m-d H:i:s')
        ]);
    }

    public function unban(): void
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return;
        }

        Database::getProvider()->executeChange("sanction.ban.remove", [
            "player_id" => (int) $playerId
        ]);
    }

    public function isMute(): bool
    {
        return $this->isSanctionActive("sanction.mute.check");
    }

    public function getMutes(): array
    {
        return $this->getSanctions("sanction.mute.resume");
    }

    public function mute(CustomPlayer $mod, string $type, string $reason, \DateTime $expirationDate): void
    {
        $playerId = $this->getPlayerID();
        $staffId = $mod->getPlayerID() ?? -1;

        if ($playerId === null) {
            return;
        }

        PlayerUtils::canApplySanction($mod, $this, "mute");
        Database::getProvider()->executeInsert("sanction.mute.apply", [
            "player_id" => (int) $playerId,
            "staff_id" => (int) $staffId,
            "type" => $type,
            "reason" => $reason,
            "expiration_date" => $expirationDate->format('Y-m-d H:i:s')
        ]);
    }

    public function unmute(): void
    {
        $playerId = $this->getPlayerID();
        if ($playerId === null) {
            return;
        }

        Database::getProvider()->executeChange("sanction.mute.remove", [
            "player_id" => (int) $playerId
        ]);
    }
}
