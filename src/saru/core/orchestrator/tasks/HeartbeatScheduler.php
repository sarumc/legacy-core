<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\orchestrator\PocketMine;

use pocketmine\scheduler\TaskScheduler;
use saru\core\orchestrator\ClientInterface;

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
	 * @param TaskScheduler   $scheduler       PocketMine task scheduler
	 * @param ClientInterface $client          Minestrate client instance
	 * @param string          $serverId        The server ID to heartbeat for
	 * @param int             $intervalSeconds How often to heartbeat (default 30s)
	 * @return HeartbeatTask The registered task (for cancellation)
	 */
	public static function start(
		TaskScheduler $scheduler,
		ClientInterface $client,
		string $serverId,
		int $intervalSeconds = 30,
	) : HeartbeatTask {
		$task = new HeartbeatTask($client, $serverId);
		$scheduler->scheduleRepeatingTask($task, $intervalSeconds * 20); // 20 ticks/sec
		return $task;
	}
}
