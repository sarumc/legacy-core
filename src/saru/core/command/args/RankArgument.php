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
use saru\core\player\ERank;

use function array_map;
use function str_contains;
use function strcasecmp;
use function strtolower;

class RankArgument extends RawStringArgument
{
    public function __construct(bool $optional = false)
    {
        parent::__construct($this->getTypeName(), $optional);
    }

    public function parse(string $argument, CommandSender $sender): string
    {
        // Try to find matching rank and return its value
        foreach (ERank::cases() as $rank) {
            if (strcasecmp($rank->value, $argument) === 0) {
                return $rank->value;
            }
        }

        // Try to parse by enum name (RANK_GUEST, RANK_ADMIN, etc.)
        foreach (ERank::cases() as $rank) {
            if (strcasecmp($rank->name, $argument) === 0) {
                return $rank->value;
            }
        }

        // Try partial matching for convenience
        $lowerArg = strtolower($argument);
        foreach (ERank::cases() as $rank) {
            if (str_contains(strtolower($rank->value), $lowerArg)) {
                return $rank->value;
            }
        }

        // Return the original argument if no match found
        // canParse() will handle validation
        return $argument;
    }

    public function canParse(string $testString, CommandSender $sender): bool
    {
        // Check if any rank matches
        foreach (ERank::cases() as $rank) {
            if (strcasecmp($rank->value, $testString) === 0 ||
                strcasecmp($rank->name, $testString) === 0) {
                return true;
            }
        }

        // Check partial matching
        $lowerTest = strtolower($testString);
        foreach (ERank::cases() as $rank) {
            if (str_contains(strtolower($rank->value), $lowerTest)) {
                return true;
            }
        }

        return false;
    }

    public function getTypeName(): string
    {
        return "rank";
    }

    public function getNetworkType(): int
    {
        return AvailableCommandsPacket::ARG_FLAG_ENUM;
    }

    public function getEnumName(): string
    {
        return "saru:rank_enum";
    }

    public function getEnumValues(): array
    {
        return array_map(fn (ERank $rank) => $rank->value, ERank::cases());
    }
}
