<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\utils;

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

class AlertCommand extends BaseCommand implements Constants {

    private Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("alert", "Alert a player or everyone", "/alert <all:@player> (message)");
        $this->plugin = $plugin;
        $this->setPermission("alert.command");

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("message", EnumType::MESSAGE(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof HPlayer) {
            if(count($args) >= 2) {
                $message = implode(" ", array_slice($args, 1));

                if($args[0] !== "all")  {
                    if($target = $sender->getServer()->getPlayerByPrefix($args[0])) {
                        if(!$target instanceof HPlayer) return;
                        $target->sendTitle(TextFormat::RED . $message);
                        $target->sendCustomSound("note.bell", 100);
                    } else {
                        $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
                    }
                } else {
                    foreach($this->plugin->getServer()->getOnlinePlayers() as $p) {
                        if(!$p instanceof HPlayer) return;
                        $p->sendMessage(self::INFO . TextFormat::RED . $message);
                        $p->sendCustomSound("note.bell", 100);
                    }
                }
            } else {
                $sender->sendMessage($sender->translateMessage("BAD_USAGE", [$this->usageMessage]));
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}