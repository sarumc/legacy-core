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

use CortexPE\Commando\args\RawStringArgument;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use saru\core\network\Network;

class TargetPlayerArgument extends RawStringArgument
{
    public function __construct(bool $optional = false)
    {
        parent::__construct($this->getTypeName(), $optional);
    }

    public function parse(string $argument, CommandSender $sender): string
    {
        if (($player = Network::getOnlinePlayerByPrefix($argument)) !== null) {
            return $player->getName();
        }

        return $argument;
    }

    public function canParse(string $testString, CommandSender $sender): bool
    {
        return Network::getOnlinePlayerByPrefix($testString) != null;
    }

    public function getTypeName(): string
    {
        return "player";
    }

    public function getNetworkType(): int
    {
        return AvailableCommandsPacket::ARG_FLAG_ENUM;
    }
}
