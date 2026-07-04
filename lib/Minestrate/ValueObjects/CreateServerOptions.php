<?php

declare(strict_types=1);

namespace Minestrate\ValueObjects;

readonly class CreateServerOptions
{
    /**
     * @param array<string, string>|null $labels
     */
    public function __construct(
        public string $game,
        public int $players,
        public ?string $networkName = null,
        public ?int $ttlSeconds = null,
        public ?string $webhookUrl = null,
        public ?array $labels = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $body = [
            'game' => $this->game,
            'players' => $this->players,
        ];

        if ($this->networkName !== null) {
            $body['network_name'] = $this->networkName;
        }
        if ($this->ttlSeconds !== null) {
            $body['ttl_seconds'] = $this->ttlSeconds;
        }
        if ($this->webhookUrl !== null) {
            $body['webhook_url'] = $this->webhookUrl;
        }
        if ($this->labels !== null) {
            $body['labels'] = $this->labels;
        }

        return $body;
    }
}
