<?php

declare(strict_types=1);

namespace Minestrate\PocketMine;

use Minestrate\ClientInterface;
use pocketmine\scheduler\Task;

/**
 * PocketMine scheduler task that periodically sends heartbeats
 * and extends the server TTL.
 *
 * Requires pocketmine/pocketmine-mp to be installed.
 */
class HeartbeatTask extends Task
{
    public function __construct(
        private ClientInterface $client,
        private string $serverId,
    ) {
    }

    public function onRun(): void
    {
        $this->client->recordHeartbeat($this->serverId);
        $this->client->extendServerTtl($this->serverId);
    }
}
