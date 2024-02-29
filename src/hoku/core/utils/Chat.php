<?php

declare(strict_types=1);

namespace hoku\core\utils;

use hoku\core\Core;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

final class Chat implements Constants {

    protected Cache $cache;

    public function __construct() {
        $this->cache = Cache::getInstance();
    }

    //private static array $lastChat = [];
    private static array $cooldown = [];

    public static array $msgLogs = [];
    public static array $lastPlayer = [];

    public static bool $chat = true;

    public static array $list = [
        "fdp",
        "niquer",
        "fils de pute",
        "fils de putte",
        "pute",
        "putte",
        "sale chien",
        "sombre sac",
        "gros sac",
        "connard",
        "connar",
        "konnard",
        "konnar",
        "connasse" ,
        "connase",
        "enculé",
        "enculer",
        "vas te faire enculé",
        "vas te faire enculer",
        "va te faire enculé",
        "va te faire enculer",
        "grognasse",
        "pd" ,
        "sale pd",
        "ta mère" ,
        "tas mère",
        "t'as mère" ,
        "t'a mère" ,
        "t as mère",
        "t a mère",
        "ton père",
        "con",
        "conne",
        "sale con",
        "sale conne",
        "abruti",
        "abrutie",
        "idiot",
        "idio",
        "idiots",
        "débiles ",
        "debiles",
        "débile",
        "debile",
        "grognasse",
        "salope"
    ];

    /**
     * Linear search method use for bad words system
     *
     * @param $string
     * @param array $contains
     * @return bool
     */
    public function contains($string, array $contains) : bool {
        for ($i = 0; $i < count($contains); $i++) {
            if ($contains[$i] === strtolower($string)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check player message
     *
     * @param HPlayer $player
     * @param string $message
     * @return bool
     */
    public function checkMessage(HPlayer $player, string $message) : bool {
        $name = $player instanceof HPlayer ? $player->getDisplayName() : $player->getName();
        $message = str_replace(" ", "", $message);

        if(!$player->isOp() || !$player->hasPermission("bypass.chat")) {
            if($this->contains($message, self::$list)) {
                $player->sendMessage($player->translateMessage("COURTEOUS"));
                return false;
            }
        }

        /*if(!$player->isOp()) {
            if(isset(self::$lastChat[$name])) {
                if(self::$lastChat[$name] === $message) {
                    $player->sendMessage(self::ERROR . "You can't send the same message in succession");
                    return false;
                }
            }
        }*/

        if(!$player->isOp() || !$player->hasPermission("bypass.chat")) {
            if(isset(self::$cooldown[$name])) {
                if(self::$cooldown[$name] > time()) {
                    $player->sendMessage($player->translateMessage("TOO_FAST"));
                    return false;
                }
            }
        }

        if(!$player->isOp() || !$player->hasPermission("bypass.chat")) {
            $messageLength = strlen($message);

            if($messageLength > 3 && ($this->countUppercaseChars($message) / $messageLength) >= 0.75) {
                $player->sendMessage($player->translateMessage("CAPITALS"));
                return false;
            }
        }

        if(!$player->isOp() || !$player->hasPermission("bypass.chat")) {
            if($this->isURL($message)) {
                $player->sendMessage($player->translateMessage("LINK"));
                return false;
            }
        }

        $mInfo = $this->cache->mute[$player->getUuid()] ?? null;
        if (isset($mInfo)) {
            if ($player->isMuteExpired()) {
                (new Connection())->sendQuery("DELETE FROM `mute` WHERE `uuid` = '" . $player->getUuid() . "'");
                unset($this->cache->mute[$player->getUuid()]);

            } else {
                $player->sendMessage(self::ERROR . "You are mute !");
                return false;
            }
        }

        if(!$player->isOp() || !$player->isStaff()) {
            if(self::$chat === false) {
                $player->sendMessage($player->translateMessage("DESACTIVATE"));
                return false;
            }
        }

        try {
            self::$cooldown[$name] = time();
            self::$cooldown[$name] = self::$cooldown[$name] + 3;
            //self::$lastChat[$name] = $message;
        } catch(\Exception $exception) {
            return false;
        }

        return true;
    }

    /**
     * Count UpperCase in a string
     *
     * @param string $string
     * @return int
     */
    public function countUppercaseChars(string $string) : int {
        preg_match_all("/[A-Z]/", $string, $matches);
        return count($matches[0]);
    }

    /**
     * Detect if a string is an url
     *
     * @param string $link
     * @return bool
     */
    public function isURL(string $link) : bool {
        foreach(["http://","www.","https://", ".gg", "discord.gg/"] as $needle) {
            $res = strpos($link, $needle);
            if ($res !== false) {
                $link = str_replace(["http://","www.","https://", ".gg", "discord.gg/"], "", $link);
                $domain = explode(".", explode("/", $link)[0]);
                if (count($domain) <= 3 && count($domain) > 0) {
                    return true;
                }
                break;
            }
        }
        return false;
    }

    /**
     * Active spy logs
     *
     * @param HPlayer $player
     * @return void
     */
    public static function toggleMsgLogs(HPlayer $player, bool $value) : void {
        if ($value) {
            self::$msgLogs[$player->getUuid()] = true;
            $player->sendMessage($player->translateMessage("LOG_ON"));
        } else {
            unset(self::$msgLogs[$player->getUuid()]);
            $player->sendMessage($player->translateMessage("LOG_OFF"));
        }
    }

    public static function disableChat() : void {
        foreach(Server::getInstance()->getOnlinePlayers() as $p) {
            if(!$p instanceof HPlayer) return;
            $p->sendMessage($p->translateMessage("DISABLE"));
        }
        self::$chat = false;
    }

    public static function enableChat() : void {
        foreach(Server::getInstance()->getOnlinePlayers() as $p) {
            if(!$p instanceof HPlayer) return;
            $p->sendMessage($p->translateMessage("ENABLE"));
        }
        self::$chat = true;
    }

    /**
     * Send private messages
     *
     * @param HPlayer $player
     * @param string $message
     * @param HPlayer $sender
     * @return void
     */
    public static function sendPrivateMessage(HPlayer $player, string $message, HPlayer $sender) : void {
        $player->sendMessage(TextFormat::GRAY . "(" . TextFormat::GRAY . "From {$sender->getRankColor()}{$sender->getName()}" . TextFormat::GRAY . ") » " . TextFormat::WHITE . $message);
        $sender->sendMessage(TextFormat::GRAY . "(" . TextFormat::GRAY . "To {$player->getRankColor()}{$player->getName()}" . TextFormat::GRAY . ") » " . TextFormat::WHITE . $message);
    }
}