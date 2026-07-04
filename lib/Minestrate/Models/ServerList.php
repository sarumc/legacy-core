<?php

declare(strict_types=1);

namespace Minestrate\Models;

readonly class ServerList
{
    /**
     * @param Server[] $servers
     */
    public function __construct(
        public array $servers,
        public int $total,
        public int $limit,
        public int $offset,
    ) {
    }

    /**
     * @param array{
     *     servers: array<int, array<string, mixed>>,
     *     total: int,
     *     limit: int,
     *     offset: int
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            /* @phpstan-ignore argument.type */
            servers: array_map(fn(array $s) => Server::fromArray($s), $data['servers']),
            total: $data['total'],
            limit: $data['limit'],
            offset: $data['offset'],
        );
    }
}
