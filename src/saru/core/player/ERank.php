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

namespace saru\core\player;

use pocketmine\utils\TextFormat;
use saru\core\utils\gamedata\CustomPermissions;

use function array_map;

enum ERank: string
{
    case RANK_GUEST = 'Guest';
    case RANK_BOOSTER = 'Booster';
    case RANK_PARTNER = 'Partner';
    case RANK_VIP = 'VIP';
    case RANK_MVP = 'MVP';
    case RANK_MONKEY = 'Monkey';
    case RANK_HELPER = 'Helper';
    case RANK_MODERATOR = 'Moderator';
    case RANK_TEAM = 'Team';
    case RANK_ADMIN = 'Admin';

    public function getPermissions(): array
    {
        $permissions = match ($this) {
            self::RANK_GUEST => [],
            self::RANK_BOOSTER, self::RANK_MVP, self::RANK_VIP => [
                CustomPermissions::CAPE_COMMAND
            ],
            self::RANK_PARTNER, self::RANK_MONKEY => [
                CustomPermissions::DISGUISE_COMMAND,
                CustomPermissions::CAPE_COMMAND
            ],
            self::RANK_HELPER => [
                CustomPermissions::WARN_COMMAND,
                CustomPermissions::KICK_COMMAND,
                CustomPermissions::MUTE_COMMAND,
                CustomPermissions::DISGUISE_COMMAND,
                CustomPermissions::CAPE_COMMAND,
                CustomPermissions::BYPASS_CHAT
            ],
            self::RANK_MODERATOR => [
                CustomPermissions::WARN_COMMAND,
                CustomPermissions::KICK_COMMAND,
                CustomPermissions::MUTE_COMMAND,
                CustomPermissions::BAN_COMMAND,
                CustomPermissions::DISGUISE_COMMAND,
                CustomPermissions::CAPE_COMMAND,
                CustomPermissions::BYPASS_CHAT,
                CustomPermissions::SPY_COMMAND,
                CustomPermissions::HORUS_ALERT,
                CustomPermissions::ALERT_COMMAND
            ],
            self::RANK_TEAM => [
                CustomPermissions::DISGUISE_COMMAND,
                CustomPermissions::CAPE_COMMAND,
                CustomPermissions::KICK_COMMAND,
                CustomPermissions::MUTE_COMMAND,
                CustomPermissions::WARN_COMMAND,
                CustomPermissions::BYPASS_CHAT,
                CustomPermissions::ALERT_COMMAND
            ],
            self::RANK_ADMIN => [
                CustomPermissions::RANK_COMMAND,
                CustomPermissions::USER_INFO_COMMAND,
                CustomPermissions::DEBUG_COMMAND,
                CustomPermissions::REDEM_COMMAND,
                CustomPermissions::KICK_COMMAND,
                CustomPermissions::MUTE_COMMAND,
                CustomPermissions::BAN_COMMAND,
                CustomPermissions::DISGUISE_COMMAND,
                CustomPermissions::CAPE_COMMAND,
                CustomPermissions::BYPASS_CHAT,
                CustomPermissions::SPY_COMMAND,
                CustomPermissions::CHAT_COMMAND,
                CustomPermissions::HORUS_ALERT,
                CustomPermissions::ALERT_COMMAND
            ],
        };

        return array_map(fn (CustomPermissions $permission): string => $permission->value, $permissions);
    }

    public function getColor(): string
    {
        return match($this) {
            self::RANK_GUEST => TextFormat::GRAY,

            self::RANK_BOOSTER => TextFormat::LIGHT_PURPLE,
            self::RANK_PARTNER => TextFormat::DARK_PURPLE,

            self::RANK_VIP => TextFormat::AQUA,
            self::RANK_MVP => TextFormat::BLUE,
            self::RANK_MONKEY => TextFormat::MINECOIN_GOLD,

            self::RANK_HELPER => TextFormat::GREEN,
            self::RANK_MODERATOR => TextFormat::YELLOW,

            self::RANK_TEAM => TextFormat::BLACK,
            self::RANK_ADMIN => TextFormat::RED
        };
    }

    public function isStaff(): bool
    {
        return match($this) {
            self::RANK_HELPER, self::RANK_MODERATOR, self::RANK_TEAM, self::RANK_ADMIN => true,
            default => false
        };
    }

    // Might be util for a priority queue system
    public function getHierarchyLevel(): int
    {
        return match ($this) {
            self::RANK_GUEST => -1,

            self::RANK_BOOSTER => 0,
            self::RANK_VIP => 1,
            self::RANK_MVP => 2,
            self::RANK_MONKEY => 3,
            self::RANK_PARTNER => 4,

            self::RANK_HELPER => 10,
            self::RANK_MODERATOR => 11,
            self::RANK_TEAM => 12,
            self::RANK_ADMIN => 100,
        };
    }

    public function isVip(): bool
    {
        return match($this) {
            self::RANK_BOOSTER, self::RANK_PARTNER, self::RANK_VIP, self::RANK_MVP, self::RANK_MONKEY => true,
            default => false
        };
    }

    public function getDisplayName(): string
    {
        return $this->value;
    }
}
