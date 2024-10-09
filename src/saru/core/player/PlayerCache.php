<?php

declare(strict_types = 1);

namespace saru\core\player;

use pocketmine\utils\SingletonTrait;

final class PlayerCache {
    use SingletonTrait;

    private ERank $rank;

    private ?int $banana;
    private ?int $host;

    private ?bool $scoreboard;
    private ?bool $friendRequest;
    private ?bool $friendRequestNotification;

    private ?bool $privateMessage;
    private ?bool $privateMessageNotification;
    private ?bool $privateMessageNotificationSound;

    private ?int $kills;
    private ?int $deaths;
    private ?int $wins;
    private ?int $looses;
    private ?int $gamePlayed;

    private array $friends = [];
    private array $cosmetics = [];

    private string $discordId;
    private ?string $code = null;
    private string $linkStatus;
    private ?bool $connected;

    public function getRank(): ERank
    {
        return $this->rank;
    }

    public function setRank(ERank $rank): void
    {
        $this->rank = $rank;
    }

    public function getBanana(): ?int {
        return $this->banana;
    }

    public function setBanana(?int $banana): void {
        $this->banana = $banana;
    }

    public function getHost(): ?int {
        return $this->host;
    }

    public function setHost(?int $host): void {
        $this->host = $host;
    }

    public function getScoreboard(): ?bool {
        return $this->scoreboard;
    }

    public function setScoreboard(?bool $scoreboard): void {
        $this->scoreboard = $scoreboard;
    }

    public function getFriendRequest(): ?bool {
        return $this->friendRequest;
    }

    public function setFriendRequest(?bool $friendRequest): void {
        $this->friendRequest = $friendRequest;
    }

    public function getFriendRequestNotification(): ?bool {
        return $this->friendRequestNotification;
    }

    public function setFriendRequestNotification(?bool $friendRequestNotification): void {
        $this->friendRequestNotification = $friendRequestNotification;
    }

    public function getPrivateMessage(): ?bool {
        return $this->privateMessage;
    }

    public function setPrivateMessage(?bool $privateMessage): void {
        $this->privateMessage = $privateMessage;
    }

    public function getPrivateMessageNotification(): ?bool {
        return $this->privateMessageNotification;
    }

    public function setPrivateMessageNotification(?bool $privateMessageNotification): void {
        $this->privateMessageNotification = $privateMessageNotification;
    }

    public function getPrivateMessageNotificationSound(): ?bool {
        return $this->privateMessageNotificationSound;
    }

    public function setPrivateMessageNotificationSound(?bool $privateMessageNotificationSound): void {
        $this->privateMessageNotificationSound = $privateMessageNotificationSound;
    }

    public function getKills(): ?int {
        return $this->kills;
    }

    public function setKills(?int $kills): void {
        $this->kills = $kills;
    }

    public function getDeaths(): ?int {
        return $this->deaths;
    }

    public function setDeaths(?int $deaths): void {
        $this->deaths = $deaths;
    }

    public function getWins(): ?int {
        return $this->wins;
    }

    public function setWins(?int $wins): void {
        $this->wins = $wins;
    }

    public function getLooses(): ?int {
        return $this->looses;
    }

    public function setLooses(?int $looses): void {
        $this->looses = $looses;
    }

    public function getGamePlayed(): ?int {
        return $this->gamePlayed;
    }

    public function setGamePlayed(?int $gamePlayed): void {
        $this->gamePlayed = $gamePlayed;
    }

    public function getFriends(): array {
        return $this->friends;
    }

    public function setFriends(array $friends): void {
        $this->friends = $friends;
    }

    public function getCosmetics(): array {
        return $this->cosmetics;
    }

    public function setCosmetics(array $cosmetics): void {
        $this->cosmetics = $cosmetics;
    }

    public function getDiscordId(): string {
        return $this->discordId;
    }

    public function setDiscordId(string $discordId): void {
        $this->discordId = $discordId;
    }

    public function getCode(): ?string {
        return $this->code;
    }

    public function setCode(?string $code): void {
        $this->code = $code;
    }

    public function getLinkStatus(): string {
        return $this->linkStatus;
    }

    public function setLinkStatus(string $linkStatus): void {
        $this->linkStatus = $linkStatus;
    }

    public function getConnected(): ?bool {
        return $this->connected;
    }

    public function setConnected(?bool $connected): void {
        $this->connected = $connected;
    }
}