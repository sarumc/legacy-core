<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\kick;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class KickCommand extends BaseCommand implements Constants {

    protected Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("kick", "Kick a player", "/kick <player> (reason)", []);
        $this->setPermission("kick.command");
        $this->plugin = $plugin;

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("reason", EnumType::STRING(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($this->testPermission($sender, "kick.command") || $sender instanceof ConsoleCommandSender) {
            if(isset($args[0]))  {
                if($target = $sender->getServer()->getPlayerByPrefix($args[0])) {
                    $reason = isset($args[1]) ? implode(" ", array_slice($args, 1)) : "None";

                    foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                        if(!$p instanceof HPlayer) return;
                        $p->sendMessage($p->translateMessage("KICK", [$target->getName(), $sender->getName(), $reason]));
                    }

                    $this->plugin->getScheduler()->scheduleTask(new ClosureTask(function() use($target, $reason) {
                        if(!$target instanceof HPlayer) return;
                        $target->kick($target->translateMessage("BE_KICK", [$reason]));
                    }));
                } else {
                    $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}