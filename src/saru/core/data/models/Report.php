<?php

declare(strict_types=1);

namespace saru\core\data\models;

use DateTime;

final class Report {

    private int $id;
    private int $playerId;
    private int $victimId;
    private string $type;
    private string $reason;
    private DateTime $createdAt;

    public function __construct(
        int $playerId,
        int $victimId,
        string $type,
        ?string $reason = 'No reason provided'
    ) {
        $this->playerId = $playerId;
        $this->victimId = $victimId;
        $this->type = $this->validateType($type);
        $this->reason = $reason;
        $this->createdAt = new DateTime();
    }

    private function validateType(string $type): string {
        $validTypes = [
            'TEXT ABUSE', 'VOICE ABUSE', 'OFFENSIVE NAME', 'THREATS',
            'DISRESPECTFUL BEHAVIOUR', 'CHEATING', 'ABUSING GLITCHES', 'BOTTING'
        ];
        if (!in_array($type, $validTypes, true)) {
            throw new \InvalidArgumentException("Invalid report type: $type");
        }
        return $type;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getPlayerId(): int {
        return $this->playerId;
    }

    public function getVictimId(): int {
        return $this->victimId;
    }

    public function getType(): string {
        return $this->type;
    }

    public function getReason(): string {
        return $this->reason;
    }

    public function getCreatedAt(): DateTime {
        return $this->createdAt;
    }
}
