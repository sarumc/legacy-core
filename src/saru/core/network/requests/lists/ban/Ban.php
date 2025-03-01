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

namespace saru\core\network\requests\lists\ban;

use DateTime;

final class Ban {

	private int $id;
	private int $playerId;
	private int $modId;
	private string $type;
	private string $reason;
	private DateTime $expirationDate;

	public function __construct(
		int $playerId,
		int $modId,
		string $type,
		DateTime $expirationDate,
		?string $reason = 'No reason provided'
	) {
		$this->playerId = $playerId;
		$this->modId = $modId;
		$this->type = $this->validateType($type);
		$this->expirationDate = $expirationDate;
		$this->reason = $reason;
	}

	private function validateType(string $type) : string {
		if (!EBanType::tryFrom($type)) {
			throw new \InvalidArgumentException("Invalid ban type: $type");
		}
		return $type;
	}

	public function getId() : int {
		return $this->id;
	}

	public function getPlayerId() : int {
		return $this->playerId;
	}

	public function getModId() : int {
		return $this->modId;
	}

	public function getType() : string {
		return $this->type;
	}

	public function getReason() : string {
		return $this->reason;
	}

	public function getExpirationDate() : DateTime {
		return $this->expirationDate;
	}

	public function setReason(string $reason) : void {
		$this->reason = $reason;
	}

	public function isExpired() : bool {
		return new DateTime() > $this->expirationDate;
	}
}
