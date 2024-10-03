<?php

declare(strict_types=1);

namespace saru\core\data\models;

use DateTime;

final class Mute {

    private int $id;
    private int $playerId;
    private int $modId;
    private string $type;
    private string $reason;
    private DateTime $expirationDate;

    public function __construct(
        int $playerId,
        int $modId,
        string $type,
        DateTime $expirationDate,
        ?string $reason = 'No reason provided'
    ) {
        $this->playerId = $playerId;
        $this->modId = $modId;
        $this->type = $this->validateType($type);
        $this->expirationDate = $expirationDate;
        $this->reason = $reason;
    }

    private function validateType(string $type): string {
        $validTypes = ['FLOOD', 'SPAM', 'THREATS', 'FULL MAJ', 'DISRESPECTFUL BEHAVIOUR', 'REVEAL YOURSELF'];
        if (!in_array($type, $validTypes, true)) {
            throw new \InvalidArgumentException("Invalid mute type: $type");
        }
        return $type;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getPlayerId(): int {
        return $this->playerId;
    }

    public function getModId(): int {
        return $this->modId;
    }

    public function getType(): string {
        return $this->type;
    }

    public function getReason(): string {
        return $this->reason;
    }

    public function getExpirationDate(): DateTime {
        return $this->expirationDate;
    }

    public function isExpired(): bool {
        return new DateTime() > $this->expirationDate;
    }
}