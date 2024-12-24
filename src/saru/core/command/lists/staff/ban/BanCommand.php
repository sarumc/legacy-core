<?php

declare(strict_types = 1);

namespace saru\core\command\lists\staff\ban;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\scheduler\ClosureTask;
use Ramsey\Uuid\Uuid;
use saru\core\command\staff\ban\Connection;
use saru\core\Core;
use saru\core\database\models\player\CustomPlayer;
use saru\core\database\models\player\ERank;
use saru\core\utils\TimeUtils;

class BanCommand extends Command {

    private Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct('ban', 'Ban a player','/ban <player> (time) [reason]');
        $this->setPermission("ban.command");
        $this->plugin = $plugin;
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
                    $rank = ERank::from($info["rank"]);
                    if($rank->isStaff()) {
                        $target = $sender->getServer()->getPlayerByUUID($info["uuid"]);
                        $modName = $sender->getName();

                        if(TimeUtils::isValidTimeFormat($args[1])) {
                            $time = $args[1] == "-1" ? "Forever" : TimeUtils::convertStringToDateFormat($args[1])->format("Y-m-d H:i:s");
                            $bannedAt = (new \DateTime("now"))->format("Y-m-d H:i:s");

                            $reason = isset($args[2]) ? implode(" ", array_slice($args, 2)) : "None";

                            if(!isset($this->cache->ban[$info["uuid"]->toString()])) {
                                if(TimeUtils::convertStringToDateFormat($args[1]) !== null || $args[1] == "-1") {
                                    if($target instanceof CustomPlayer) {
                                        if($args[1] == "-1") {
                                            $this->plugin->getScheduler()->scheduleTask(new ClosureTask(function() use ($target, $modName, $reason) {
                                                $target->kick("BAN_PERM" . $modName . $reason);
                                            }));
                                        } else {
                                            $this->plugin->getScheduler()->scheduleTask(new ClosureTask(function() use ($target, $modName, $reason, $time) {
                                                $target->kick("BAN_TEMP" . $modName . $reason . $time);
                                            }));
                                        }
                                    }

                                    foreach($this->plugin->getServer()->getOnlinePlayers() as $p) {
                                        if(!$p instanceof CustomPlayer) return;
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