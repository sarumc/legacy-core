<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\utils;

use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;

class RedemCommand extends Command implements Constants {

    private Core $plugin;
    private int $time = 5;

    public function __construct(Core $plugin) {
        parent::__construct("redem", "Restart the server", "");
        $this->plugin = $plugin;
        $this->setPermission("redem.command");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($this->testPermission($sender, "redem.command") || $sender instanceof ConsoleCommandSender) {
            $this->plugin->getScheduler()->scheduleRepeatingTask(new ClosureTask(function() : void {
                foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                    if(!$p instanceof SPlayer) return;
                    $p->sendActionBarMessage($p->translateMessage("REDEM", [(string)$this->time]));
                }
                if($this->time === 0) $this->plugin->getServer()->shutdown();
                $this->time--;
            }), 20);
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}