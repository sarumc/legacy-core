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

use InvalidArgumentException;

readonly class ListServersOptions
{
	/**
	 * @param array<string, string>|null $labels
	 */
	public function __construct(
		public ?int $limit = null,
		public ?int $offset = null,
		public ?array $labels = null,
	) {
		if ($this->limit !== null && ($this->limit < 1 || $this->limit > 200)) {
			throw new InvalidArgumentException('Limit must be between 1 and 200');
		}
		if ($this->offset !== null && $this->offset < 0) {
			throw new InvalidArgumentException('Offset must be non-negative');
		}
	}

	/**
	 * @return array<string, string|string[]>
	 */
	public function toQueryParams() : array
	{
		$params = [];

		if ($this->limit !== null) {
			$params['limit'] = (string) $this->limit;
		}
		if ($this->offset !== null) {
			$params['offset'] = (string) $this->offset;
		}
		if ($this->labels !== null) {
			$params['label'] = [];
			foreach ($this->labels as $key => $value) {
				$params['label'][] = "$key:$value";
			}
		}

		return $params;
	}
}
