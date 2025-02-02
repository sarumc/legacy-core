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

namespace saru\core;

use function is_null;
use function shell_exec;
use function trim;

final class VersionInfo {
	public const MAJOR = "1";
	public const MINOR = "0";
	public const PATCH = "0";

	public const NAME = 'Saru-Core';
	public const AUTHORS = ["mitsuaki"];

	private static ?string $gitHash = null;

	public static function getGitHash() : string {
		if(!is_null(self::$gitHash)) {
			return self::$gitHash;
		}

		self::$gitHash = trim(shell_exec('git rev-parse --short HEAD'));
		return self::$gitHash;
	}

	public function getVersion() : string {
		return self::MAJOR . '-' . self::MINOR . '-' . self::PATCH;
	}

	public function getAuthors() : array {
		return self::AUTHORS;
	}

	public function __toString() : string {
		return self::NAME . ' v' . $this->getVersion() . ' (' . self::getGitHash() . ')';
	}
}
