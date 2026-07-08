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

namespace saru\core\orchestrator\models;

readonly class ServerHealth
{
	public function __construct(
		public string $serverId,
		public string $state,
		public bool $containerRunning,
		public float $heartbeatAgeSeconds,
		public bool $heartbeatStale,
		public bool $healthy,
			public int $players = 0,
	) {
	}

	/**
	 * @param array{
	 *     server_id: string,
	 *     state: string,
	 *     container_running: bool,
	 *     heartbeat_age_seconds: float,
	 *     heartbeat_stale: bool,
	 *     healthy: bool,
	 *     players: int
	 * } $data
	 */
	public static function fromArray(array $data) : self
	{
		return new self(
			serverId: $data['server_id'],
			state: $data['state'],
			containerRunning: $data['container_running'],
			heartbeatAgeSeconds: $data['heartbeat_age_seconds'],
			heartbeatStale: $data['heartbeat_stale'],
				players: (int) ($data['players'] ?? 0),
			healthy: $data['healthy'],
		);
	}
}
