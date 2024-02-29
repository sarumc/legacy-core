<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\mute;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use hoku\core\utils\Utils;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;
use Ramsey\Uuid\Uuid;

class MuteCommand extends BaseCommand implements Constants {

    private Cache $cache;

    public function __construct() {
        parent::__construct('mute', 'Mute a player','/mute <player> (time) [reason]');
        $this->setPermission("mute.command");
        $this->cache = Cache::getInstance();

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("time", EnumType::STRING(), null, 0x0, false),
            Parameter::create("reason", EnumType::STRING(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $label, array $args) {
        if($this->testPermission($sender, "mute.command") || $sender instanceof ConsoleCommandSender) {
            if(isset($args[0]) && isset($args[1])) {
                $info = [];
                foreach ($this->cache->gambler as $uuid => $information) {
                    if($information["name"] === $args[0]) {
                        $info["name"] = $information["name"];
                        $info["uuid"] = Uuid::fromString($uuid);
                        $info["rank"] = $information["rank"];
                        break;
                    }
                }

                if(!empty($info)) {
                    if(!in_array($info["rank"], [HPlayer::RANK_HELPER, HPlayer::RANK_MOD, HPlayer::RANK_TEAM, HPlayer::RANK_ADMIN])) {
                        $target = $sender->getServer()->getPlayerByUUID($info["uuid"]);
                        $modName = $sender->getName();

                        if(Utils::isValidTimeFormat($args[1])) {
                            $time = Utils::convertStringToDateFormat($args[1])->format("Y-m-d H:i:s");
                            $mutedAt = (new \DateTime("now"))->format("Y-m-d H:i:s");

                            $reason = isset($args[2]) ? implode(" ", array_slice($args, 2)) : "None";

                            if(!isset($this->cache->mute[$info["uuid"]->toString()])) {
                                if(Utils::convertStringToDateFormat($args[1]) !== null) {
                                    if($target instanceof HPlayer) {
                                        $db = (new Connection)->newMySQLi();
                                        foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                                            if(!$p instanceof HPlayer) return;
                                            $p->sendMessage($p->translateMessage("MUTE", [$info["name"], $modName, $time, $reason]));
                                        }

                                        (new Connection)->sendQuery("INSERT INTO `mute` (`uuid`, `mod`, `expiration`, `mutedAt`, `reason`) VALUES ('" . $info["uuid"]->toString() . "', '" . $modName . "', '" . $time . "', '" . $mutedAt . "', '" . mysqli_real_escape_string($db, utf8_encode($reason)) . "')");
                                        $this->cache->mute[$info["uuid"]->toString()] = ["mod" => $modName, "expiration" => $time, "reason" => $reason];

                                        $db->close();
                                    }
                                } else {
                                    $sender->sendMessage(self::ERROR . "Please provide a valid duration format! Example: 30d");
                                }
                            } else {
                                $sender->sendMessage(self::ERROR . "This player is already muted");
                            }
                        } else {
                            $sender->sendMessage(self::ERROR . "Invalid time format.");
                        }
                    } else {
                        $sender->sendMessage(self::USE_STAFF_COMMAND_ON_STAFF);
                    }
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}