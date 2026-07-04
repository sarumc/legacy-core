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

namespace saru\core\database\models\mute;

use DateTime;

final readonly class Mute {

	public function __construct(
		private(set) int $id,
		private(set) int $playerId,
		private(set) int $modId,
		private(set) EMuteType $type,
		private(set) DateTime $expirationDate,
		private(set) DateTime $createdAt,
		private(set) string $reason = 'No reason provided'
	) {}

	public function isExpired() : bool {
		return new DateTime() > $this->expirationDate;
	}
}
