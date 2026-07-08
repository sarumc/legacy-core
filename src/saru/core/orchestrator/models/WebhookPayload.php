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

readonly class WebhookPayload
{
	public function __construct(
		public string $event,
		public string $serverId,
		public string $game,
		public int $players,
		public string $address,
		public int $port,
		public string $from,
		public string $to,
		public DateTimeImmutable $timestamp,
	) {
	}

	/**
	 * @param array{
	 *     event: string,
	 *     server_id: string,
	 *     game: string,
	 *     players: int,
	 *     address: string,
	 *     port: int,
	 *     from: string,
	 *     to: string,
	 *     timestamp: string
	 * } $data
	 */
	public static function fromArray(array $data) : self
	{
		return new self(
			event: $data['event'],
			serverId: $data['server_id'],
			game: $data['game'],
			players: $data['players'],
			address: $data['address'],
			port: $data['port'],
			from: $data['from'],
			to: $data['to'],
			timestamp: new DateTimeImmutable($data['timestamp']),
		);
	}
}
