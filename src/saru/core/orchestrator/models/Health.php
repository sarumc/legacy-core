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
	public static function fromArray(array $data) : self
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
