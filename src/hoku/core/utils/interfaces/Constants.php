<?php

declare(strict_types=1);

namespace hoku\core\utils\interfaces;

use pocketmine\utils\TextFormat;

interface Constants {
    # MySQLi
    public const HOST = "127.0.0.1:3306";
    public const USERNAME = "u1370_zQiQUrjcBv";
    public const PASSWORD = "+EUg4=H2K9phYfUT6+gHW7Nz";
    public const DATABASE_NAME = "s1370_Hoku";
    public const PORT = 2096;

    # Messages
    public const PREFIX = TextFormat::AQUA . "Hoku" . TextFormat::AQUA . " » " . TextFormat::WHITE;
    public const ERROR = TextFormat::RED. "Error" . TextFormat::AQUA . " » " .  TextFormat::RED;
    public const INFO = TextFormat::BLUE . "(" . TextFormat::GREEN ."!" . TextFormat::BLUE . ") " . TextFormat::AQUA . "» " . TextFormat::WHITE;

    public const MISSING_PERMISSION = self::ERROR . "You don't have the permission to execute this command !";
    public const NOT_PLAYER = self::ERROR . "You're not a player";
    public const PLAYER_OFFLINE_OR_NOT_EXIST = self::ERROR . "The player is offline or doesn't exist!";
    public const USE_STAFF_COMMAND_ON_STAFF = self::ERROR . "You can't use this command on a staff.";

    # Discord
    public const REPORT_WEBHOOK = "https://discord.com/api/webhooks/1013593568377589840/0LvafBN-QZtoaB8JhhsEoZEdxd-XnVcjFgPV_rb4Li8F1sgYsZVwwh_a2rzR9snAeN-t";

    # Worlds
    public const LOBBY_NAME = "City_of_nations_world";
}
