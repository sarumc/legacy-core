<?php

declare(strict_types=1);

namespace hoku\core\api;

use hoku\core\Core;
use hoku\core\database\base\Docker;
use pocketmine\player\GameMode;
use pocketmine\Server;
use pocketmine\utils\Config;
use pocketmine\world\World;
use Spatie\Docker\DockerContainerInstance;

final class API {

    /**
     * Generate a code/password of a certains size
     *
     * @param int $size
     * @return string
     */
    public static function generateCode(int $size) : string {
        $result = "";
        $characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz";

        for($i = 0; $i < 6; $i++) {
            $result .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $result;
    }

    public static function getCountry(string $ip) : string {
        $query = @unserialize(file_get_contents("http://ip-api.com/php/". $ip));
        if ($query["status"] === "success") {
            $cc = strtolower($query["countryCode"]);
            if (in_array($cc, ["en", "us"])) {
                return "en";

            } else if (in_array($cc, ["fr", "be", "lu", "ca"])) {
                return "fr";
            }
        }

        return "en";
    }
}