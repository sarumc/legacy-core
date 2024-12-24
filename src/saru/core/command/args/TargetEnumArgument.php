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

namespace saru\core\command\args;

use CortexPE\Commando\args\StringEnumArgument;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;

class TargetEnumArgument extends StringEnumArgument {
	public const TARGET_MEMBER = "member";
	public const TARGET_ROLE = "role";

	protected const VALUES = [
		"member" => self::TARGET_MEMBER,
		"role" => self::TARGET_ROLE,
	];

	public function getNetworkType() : int {
		return AvailableCommandsPacket::ARG_TYPE_TARGET;
	}

	public function parse(string $argument, CommandSender $sender) : mixed {
		return (string) $this->getValue($argument);
	}

	public function getTypeName() : string {
		return "target";
	}

	public function getEnumName() : string {
		return "target";
	}
}
