<?php

declare(strict_types=1);

namespace hoku\core\translation;

use pocketmine\utils\TextFormat;

final class English {
    public const PREFIX = TextFormat::AQUA . "Hoku" . TextFormat::AQUA . " » " . TextFormat::WHITE;
    public const ERROR = TextFormat::RED. "Error" . TextFormat::AQUA . " » " .  TextFormat::RED;
    public const INFO = TextFormat::BLUE . "(" . TextFormat::GREEN ."!" . TextFormat::BLUE . ") " . TextFormat::AQUA . "» " . TextFormat::WHITE;

    public const MISSING_PERMISSION = self::ERROR . "You don't have the permission to execute this command !";
    public const NOT_PLAYER = self::ERROR . "You're not a player";
    public const PLAYER_OFFLINE_OR_NOT_EXIST = self::ERROR . "The player is offline or doesn't exist!";
    public const USE_STAFF_COMMAND_ON_STAFF = self::ERROR . "You can't use this command on a staff.";

    public $translates = [
        // Alerts //
        "MISSING_PERMISSION" => self::ERROR . "You don't have the permission to execute this command !",
        "NOT_PLAYER" => self::ERROR . "You're not a player",
        "PLAYER_NOT_OFFLINE_OR_NOT_EXISTS" => self::ERROR . "The player is offline or doesn't exist!",
        "USE_STAFF_COMMAND_ON_STAFF" => self::ERROR . "You can't use this command on a staff.",
        "STILL_IN_DEVELOPMENT" => self::ERROR . "This feature is still in development.",
        "VIP_ACCESS_ONLY" => self::ERROR . "This is reserved for players who have a rank. For more information, join our discord with /discord command.",
        "JOIN_POPUP_TITLE" => "Welcome",
        "JOIN_POPUP_SUBTITLE" => "%",

        // Chat system //
        "COURTEOUS" => self::ERROR . "Please be corteous in your messages.",
        "TOO_FAST" => self::ERROR . "Don't write so quickly, in order to avoid spam you are under a 3 secondes/messages cooldown.",
        "CAPITALS" => self::ERROR . "You can't send  amessage with 75% of capitalize.",
        "LINK" => self::ERROR . "Please don't send link here.",
        "DESACTIVATE" => self::ERROR . "The chat is now desactivate.",
        "DISABLE" => "\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n" . self::INFO . "The chat has been disabled.",
        "ENABLE" => "\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n"  . self::INFO . "The chat has been enabled.",
        "LOG_ON" => self::INFO . "Logs turn on",
        "LOG_OFF" => self::INFO . "Logs turn off",

        // Command system //
        "BAD_USAGE" => self::ERROR . "%",
        "KICK" => TextFormat::RED .  TextFormat::BOLD . "% HAS BEEN KICKED\n\n" . TextFormat::RESET . TextFormat::AQUA . "Moderator : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Reason : " . TextFormat::WHITE . "%",
        "BAN" => TextFormat::RED . TextFormat::BOLD . "% HAS BEEN BANNED\n\n" . TextFormat::RESET . TextFormat::AQUA . "Moderator : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Expiration : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Reason : " . TextFormat::WHITE . "%",
        "MUTE" => TextFormat::RED . TextFormat::BOLD . "% HAS BEEN MUTED\n\n" . TextFormat::RESET . TextFormat::AQUA . "Moderator : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Expiration : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Reason : " . TextFormat::WHITE . "%",
        "UNBAN" => self::INFO . "You just unban % !",
        "UNMUTE_STAFF" => self::INFO . "You just unmute % !",
        "UNMUTE" => self::INFO . "% gave you back the voice on the server.",
        "BAN_LOGIN" => TextFormat::RED . TextFormat::BOLD ."YOU ARE BAN FROM THIS SERVER !\n\n" . TextFormat::RESET . TextFormat::AQUA . "§bReason: §f%\n" . "§bRemaining time: §f%",
        "REPORT_SENT" => self::PREFIX . "Your report has been sent to the staff !",
        "SELF_REPORT" => self::ERROR . "You can't report yourself !",
        "SPAM_REPORT" => self::ERROR . "You are under cooldown, you can't spam reports, please be patient.",
        "DISGUISE" => self::INFO . "You are now disguised !",
        "UNDISGUISE" => self::INFO . "You are now undisguised !",
        "TRANSFER_LOBBY" => self::PREFIX . "You've been transfered to lobby with success !",
        "TP_LOBBY" => self::PREFIX . "You've been teleported to lobby with success !",
        "SELF_MSG" => self::ERROR . "You can't send message to yourself.",
        "BE_KICK" => self::PREFIX . TextFormat::RED . "You were removed from the network by a staff !\n§9Reason: §b%",
        "REDEM" => self::PREFIX . "§fRestarting in §b% seconde(s) !",
        "BAN_PERM" => self::PREFIX . "§fYou've been banned from the network !\n§c[Mod] §7§l» §r%\n§c[Reason] §7§l» §r%\n§c[Duration] §7§l» §rForever.",
        "BAN_TEMP" => self::PREFIX . "§fYou've been banned from the network !\n§c[Mod] §7§l» §r%\n§c[Reason] §7§l» §r%\n§c[Expiration] §7§l» §r%.",
        "RANK_TITLE" => "Rank update !",
        "RANK_CONTENT" => "You have just received the rank %"  . TextFormat::WHITE . ", for more information go to the discord or the store!",
        "INVALID_NICKNAME" => self::ERROR . "You can't use this nickname.",

        // LOBBY //
        "HIDE" => self::PREFIX . TextFormat::RED . "Hide player(s)",
        "SHOW" => self::PREFIX . TextFormat::GREEN . "Show player(s)",
        "SETTINGS_UPDATE" => self::INFO . TextFormat::GREEN . "Settings updated with success !",
        "USING_FAST" => self::ERROR . "Please be patient before using a new time this feature.",

        // ITEMS //
        "SETTINGS_ITEM" => TextFormat::GRAY . "Settings",
        "SHOW_ITEM" => TextFormat::RED . "Hide players",
        "HIDE_ITEM" => TextFormat::GREEN . "Show players",
        "COSMETICS_ITEM" => TextFormat::GREEN . "Cosmetics",
        "ENDER_BUFF_ITEM" => TextFormat::GOLD . "Ender Buff",
        "NAVIGATOR_ITEM" => TextFormat::AQUA . "Navigator",

        // UI //

        //Capes
        "CAPE_MENU_TITLE" => "Capes",
        "CAPE_MENU_DESCRIPTION" => "- Choose an option :",
        "RANK_CAPES_BUTTON" => "Rank capes",
        "PAID_CAPES_BUTTON" => "Paid capes",
        "REMOVE_CAPE_BUTTON" => "Remove cape",

        "RANK_CAPES_TITLE" => "Rank Capes",
        "RANK_CAPES_DESCRIPTION" => "- Choose a cape to equip :",

        "PAID_CAPES_TITLE" => "Paid Capes",
        "PAID_CAPES_DESCRIPTION" => "- Choose a cape to equip :"
    ];

    public function addTranslatable(array $translates) : self {
        $this->translates += $translates;

        return $this;
    }
}