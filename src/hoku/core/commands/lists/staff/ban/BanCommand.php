<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\ban;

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

class BanCommand extends BaseCommand implements Constants {

    protected Cache $cache;

    public function __construct() {
        parent::__construct('ban', 'Ban a player','/ban <player> (time) [reason]');
        $this->setPermission("ban.command");
        $this->cache = Cache::getInstance();

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("time", EnumType::STRING(), null, 0x0, false),
            Parameter::create("reason", EnumType::MESSAGE(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $label, array $args) {
        if($this->testPermission($sender, "ban.command") || $sender instanceof ConsoleCommandSender) {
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
                            $time = $args[1] == "-1" ? "Forever" : Utils::convertStringToDateFormat($args[1])->format("Y-m-d H:i:s");
                            $bannedAt = (new \DateTime("now"))->format("Y-m-d H:i:s");

                            $reason = isset($args[2]) ? implode(" ", array_slice($args, 2)) : "None";

                            if(!isset($this->cache->ban[$info["uuid"]->toString()])) {
                                if(Utils::convertStringToDateFormat($args[1]) !== null || $args[1] == "-1") {
                                    if($target instanceof HPlayer) {
                                        if($args[1] == "-1") {
                                            Core::getInstance()->getScheduler()->scheduleTask(new ClosureTask(function() use ($target, $modName, $reason) {
                                                $target->kick($target->translateMessage("BAN_PERM", [$modName, $reason]));
                                            }));
                                        } else {
                                            Core::getInstance()->getScheduler()->scheduleTask(new ClosureTask(function() use ($target, $modName, $reason, $time) {
                                                $target->kick($target->translateMessage("BAN_TEMP", [$modName, $reason, $time]));
                                            }));
                                        }
                                    }

                                    $db = (new Connection)->newMySQLi();
                                    foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                                        if(!$p instanceof HPlayer) return;
                                        $p->sendMessage($p->translateMessage("BAN", [$info["name"], $modName, $time, $reason]));
                                    }

                                    (new Connection)->sendQuery("INSERT INTO `ban` (`uuid`, `mod`, `expiration`, `bannedAt`, `reason`) VALUES ('" . $info["uuid"]->toString() . "', '" . $modName . "', '" . $time . "', '" . $bannedAt . "', '" . mysqli_real_escape_string($db, utf8_encode($reason)) . "')");
                                    $this->cache->ban[$info["uuid"]->toString()] = ["mod" => $modName, "expiration" => $time, "bannedAt" => $bannedAt, "reason" => $reason];

                                    $db->close();
                                } else {
                                    $sender->sendMessage(self::ERROR . "Please provide a valid duration format! Example: 30d");
                                }
                            } else {
                                $sender->sendMessage(self::ERROR . "This player is already banned");
                            }
                        } else {
                            $sender->sendMessage(self::ERROR . "Invalid time format.");
                        }
                    } else {
                        $sender->sendMessage(self::USE_STAFF_COMMAND_ON_STAFF);
                    }
                }
            } else {
                $sender->sendMessage(self::ERROR . "This player doesn't exist.");
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}