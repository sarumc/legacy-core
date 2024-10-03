<?php

declare(strict_types=1);

namespace saru\core\player;

use pocketmine\utils\TextFormat;

enum ERank: string {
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
        return match ($this) {
            self::RANK_BOOSTER, self::RANK_MVP, self::RANK_VIP => ["cape.command"],
            self::RANK_PARTNER, self::RANK_MONKEY => ["disguise.command", "cape.command"],
            self::RANK_HELPER => ["warn.command", "kick.command", "mute.command", "disguise.command", "cape.command", "bypass.chat"],
            self::RANK_MODERATOR => ["warn.command", "kick.command", "mute.command", "ban.command", "disguise.command", "cape.command", "bypass.chat", "spy.command", "horus.alert", "alert.command"],
            self::RANK_TEAM => ["disguise.command", "cape.command", "kick.command", "mute.command", "warn.command", "bypass.chat", "alert.command"],
            self::RANK_ADMIN => ["rank.command", "user-info.command", "debug.command", "redem.command", "kick.command", "mute.command", "ban.command", "disguise.command", "cape.command", "bypass.chat", "spy.command", "chat.command", "horus.alert", "alert.command"],
        };
    }

    public function getColor() : string {
        return match($this) {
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

    public function isStaff() : bool {
        return match($this) {
            self::RANK_HELPER, self::RANK_MODERATOR, self::RANK_TEAM, self::RANK_ADMIN => true,
            default => false
        };
    }

    public function isVip() : bool {
        return match($this) {
            self::RANK_BOOSTER, self::RANK_PARTNER, self::RANK_VIP, self::RANK_MVP, self::RANK_MONKEY => true,
            default => false
        };
    }
}