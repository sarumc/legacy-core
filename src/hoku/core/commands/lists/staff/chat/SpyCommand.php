<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\chat;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\HPlayer;
use hoku\core\utils\Chat;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;

class SpyCommand extends BaseCommand implements Constants {

    public function __construct(Core $plugin) {
        parent::__construct("spy", "See the private message log", "/spy [on:off]");
        $this->setPermission("spy.command");

        $this->addParameter(Parameter::create("option", EnumType::STRING(), ["on", "off"], 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof HPlayer) {
            if($sender->getServer()->isOp($sender->getName()) || $this->testPermission($sender, "spy.command")) {
                if(isset($args[0])) {
                    if($args[0] === "on" || $args[0] === "off") {
                        Chat::toggleMsgLogs($sender, $args[0] === "on");
                    } else {
                        $sender->sendMessage(self::ERROR . $this->usageMessage);
                    }
                }  else {
                    $sender->sendMessage(self::ERROR . "{$this->usageMessage}");
                }
            } else {
                $sender->sendMessage(self::MISSING_PERMISSION);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}