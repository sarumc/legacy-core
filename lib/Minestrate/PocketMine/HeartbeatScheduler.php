<?php

declare(strict_types=1);

namespace Minestrate\PocketMine;

use Minestrate\ClientInterface;
use pocketmine\scheduler\TaskScheduler;

/**
 * Convenience helper to register heartbeat scheduling with PocketMine-MP.
 *
 * Requires pocketmine/pocketmine-mp to be installed.
 */
class HeartbeatScheduler
{
    /**
     * Start a repeating heartbeat task.
     *
     * @param TaskScheduler $scheduler      PocketMine task scheduler
     * @param ClientInterface $client       Minestrate client instance
     * @param string $serverId              The server ID to heartbeat for
     * @param int    $intervalSeconds       How often to heartbeat (default 30s)
     * @return HeartbeatTask The registered task (for cancellation)
     */
    public static function start(
        TaskScheduler $scheduler,
        ClientInterface $client,
        string $serverId,
        int $intervalSeconds = 30,
    ): HeartbeatTask {
        $task = new HeartbeatTask($client, $serverId);
        $scheduler->scheduleRepeatingTask($task, $intervalSeconds * 20); // 20 ticks/sec
        return $task;
    }
}
