<?php

declare(strict_types=1);

namespace Minestrate\Models;

use DateTimeImmutable;

readonly class Server
{
    /**
     * @param array<string, string> $labels
     */
    public function __construct(
        public string $id,
        public string $game,
        public int $players,
        public string $address,
        public int $port,
        public DateTimeImmutable $created,
        public ServerState $state,
        public array $labels = [],
    ) {
    }

    /**
     * @param array{
     *     id: string,
     *     game: string,
     *     players: int,
     *     address: string,
     *     port: int,
     *     created: string,
     *     state: string,
     *     labels?: array<string, string>
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['game'],
            $data['players'],
            $data['address'],
            $data['port'],
            new DateTimeImmutable($data['created']),
            ServerState::from($data['state']),
            $data['labels'] ?? [],
        );
    }
}
