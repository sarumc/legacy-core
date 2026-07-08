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

use DateTimeImmutable;

readonly class Server
{
	/**
	 * @param array<string, string> $labels
	 */
	public function __construct(
		public string $id,
		public string $game,
		public int $players,
		public string $address,
		public int $port,
		public DateTimeImmutable $created,
		public ServerState $state,
		public array $labels = [],
	) {
	}

	/**
	 * @param array{
	 *     id: string,
	 *     game: string,
	 *     players: int,
	 *     address: string,
	 *     port: int,
	 *     created: string,
	 *     state: string,
	 *     labels?: array<string, string>
	 * } $data
	 */
	public static function fromArray(array $data) : self
	{
		return new self(
			$data['id'],
			$data['game'],
			$data['players'],
			$data['address'],
			$data['port'],
			new DateTimeImmutable($data['created']),
			ServerState::from($data['state']),
			$data['labels'] ?? [],
		);
	}
}
