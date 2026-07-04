<?php

declare(strict_types=1);

namespace Minestrate\Models;

use DateTimeImmutable;

readonly class WebhookPayload
{
    public function __construct(
        public string $event,
        public string $serverId,
        public string $game,
        public int $players,
        public string $address,
        public int $port,
        public string $from,
        public string $to,
        public DateTimeImmutable $timestamp,
    ) {
    }

    /**
     * @param array{
     *     event: string,
     *     server_id: string,
     *     game: string,
     *     players: int,
     *     address: string,
     *     port: int,
     *     from: string,
     *     to: string,
     *     timestamp: string
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            event: $data['event'],
            serverId: $data['server_id'],
            game: $data['game'],
            players: $data['players'],
            address: $data['address'],
            port: $data['port'],
            from: $data['from'],
            to: $data['to'],
            timestamp: new DateTimeImmutable($data['timestamp']),
        );
    }
}
