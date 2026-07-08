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

use function array_map;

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
	public static function fromArray(array $data) : self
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
