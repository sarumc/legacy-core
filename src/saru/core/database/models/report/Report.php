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

namespace saru\core\database\models\report;

use DateTime;

final class Report {

	private int $id;
	private int $playerId;
	private int $victimId;
	private string $type;
	private string $reason;
	private DateTime $createdAt;

	public function __construct(
		int $id,
		int $playerId,
		int $victimId,
		string $type,
		DateTime $createdAt,
		?string $reason = 'No reason provided'
	) {
		$this->id = $id;
		$this->playerId = $playerId;
		$this->victimId = $victimId;
		$this->type = $this->validateType($type);
		$this->reason = $reason;
		$this->createdAt = $createdAt;
	}

	private function validateType(string $type) : string {
		if (!EReportType::tryFrom($type)) {
			throw new \InvalidArgumentException("Invalid report type: $type");
		}
		return $type;
	}

	public function getId() : int {
		return $this->id;
	}

	public function getPlayerId() : int {
		return $this->playerId;
	}

	public function getVictimId() : int {
		return $this->victimId;
	}

	public function getType() : string {
		return $this->type;
	}

	public function getReason() : string {
		return $this->reason;
	}

	public function getCreatedAt() : DateTime {
		return $this->createdAt;
	}
}