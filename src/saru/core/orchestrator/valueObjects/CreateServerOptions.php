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

namespace saru\core\orchestrator\valueObjects;

readonly class CreateServerOptions
{
	/**
	 * @param array<string, string>|null $labels
	 */
	public function __construct(
		public string $game,
		public int $players,
		public ?string $networkName = null,
		public ?int $ttlSeconds = null,
		public ?string $webhookUrl = null,
		public ?array $labels = null,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function toArray() : array
	{
		$body = [
			'game' => $this->game,
			'players' => $this->players,
		];

		if ($this->networkName !== null) {
			$body['network_name'] = $this->networkName;
		}
		if ($this->ttlSeconds !== null) {
			$body['ttl_seconds'] = $this->ttlSeconds;
		}
		if ($this->webhookUrl !== null) {
			$body['webhook_url'] = $this->webhookUrl;
		}
		if ($this->labels !== null) {
			$body['labels'] = $this->labels;
		}

		return $body;
	}
}
