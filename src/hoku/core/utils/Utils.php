<?php

declare(strict_types=1);

namespace hoku\core\utils;

use hoku\core\api\form\types\CustomForm;
use hoku\core\api\form\types\SimpleForm;
use hoku\core\api\module\ScoreBoard;
use hoku\core\Core;
use hoku\core\events\misc\UpdateScoreBoardEvent;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use hoku\core\utils\interfaces\ICapes;
use hoku\core\utils\resources\Capes;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use DateTime;

class Utils implements Constants, ICapes {

    public function getServer() : Server {
        return Server::getInstance();
    }

    public function getCore() : Core {
        return Core::getInstance();
    }

    public static function convertStringToDateFormat(string $format, ?\DateTime $time = null, string $type = "add"): ?DateTime {
        if ($format == "") return null;
        $result = ($time === null ? new DateTime("now") : $time);
        $parts = str_split($format);
        $timeUnits = ["y" => "year", "mo" => "month", "w" => "week", "d" => "day", "h" => "hour", "m" => "minute", "i" => "minute", "s" => "second"];
        $i = -1;
        $changes = false;

        foreach ($parts as $part) {
            ++$i;
            if (!isset($timeUnits[$part])) continue;
            $number = implode("", array_slice($parts, 0, $i));
            if (is_numeric($number)) {
                $result->modify(($type == "add" ? "+" : "-") . intval($number) . $timeUnits[$part]);
                array_splice($parts, 0, $i + 1);
                $i = -1;
                $changes = true;
            }
        }

        if (!$changes) return null;

        return $result;
    }

    public static function isValidTimeFormat(string $timeFormat) : bool {
        $formats = ["y", "mo", "w", "d", "h", "m", "i", "s"];
        var_dump(substr($timeFormat, -1));
        var_dump(substr($timeFormat, 0, -1));
        var_dump(in_array(substr($timeFormat, -1), $formats));
        var_dump(is_numeric(substr($timeFormat, 0, -1)));
        return in_array(substr($timeFormat, -1), $formats) && is_numeric(substr($timeFormat, 0, -1));
    }

    public static function diffString(DateTime $target, DateTime $object): string {
        $diff = $target->diff($object);
        $result = [];
        if ($diff->y > 0) $result[] = $diff->y . " Year(s)";
        if ($diff->m > 0) $result[] = $diff->m . " Month(s)";
        if ($diff->d > 0) $result[] = $diff->d . " Day(s)";
        if ($diff->h > 0) $result[] = $diff->h . " Hour(s)";
        if ($diff->i > 0) $result[] = $diff->i . " Minute(s)";
        if ($diff->s > 0) $result[] = $diff->s . " Second(s)";
        if (count($result) > 0) {
            return implode(", ", $result);
        } else {
            return $diff->s . " Second(s)";
        }
    }
}