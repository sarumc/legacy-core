<?php

declare(strict_types=1);

namespace Minestrate\Models;

readonly class Health
{
    public function __construct(
        public string $status,
        public int $uptimeSeconds,
        public int $serversActive,
        public int $portPoolFree,
        public bool $dockerReachable,
    ) {
    }

    /**
     * @param array{
     *     status: string,
     *     uptime_seconds: int,
     *     servers_active: int,
     *     port_pool_free: int,
     *     docker_reachable: bool
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['status'],
            $data['uptime_seconds'],
            $data['servers_active'],
            $data['port_pool_free'],
            $data['docker_reachable'],
        );
    }
}
