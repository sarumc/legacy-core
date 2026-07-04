<?php

declare(strict_types=1);

namespace Minestrate\Models;

readonly class ServerHealth
{
    public function __construct(
        public string $serverId,
        public string $state,
        public bool $containerRunning,
        public float $heartbeatAgeSeconds,
        public bool $heartbeatStale,
        public bool $healthy,
    ) {
    }

    /**
     * @param array{
     *     server_id: string,
     *     state: string,
     *     container_running: bool,
     *     heartbeat_age_seconds: float,
     *     heartbeat_stale: bool,
     *     healthy: bool
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            serverId: $data['server_id'],
            state: $data['state'],
            containerRunning: $data['container_running'],
            heartbeatAgeSeconds: $data['heartbeat_age_seconds'],
            heartbeatStale: $data['heartbeat_stale'],
            healthy: $data['healthy'],
        );
    }
}
