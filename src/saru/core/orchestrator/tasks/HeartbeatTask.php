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

use pocketmine\scheduler\Task;
use saru\core\orchestrator\ClientInterface;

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

	public function onRun() : void
	{
		$this->client->recordHeartbeat($this->serverId);
		$this->client->extendServerTtl($this->serverId);
	}
}
