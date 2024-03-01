<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\chat;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\Chat;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;

class ClearChatCommand extends BaseCommand implements Constants {

    public function __construct(Core $plugin) {
        parent::__construct("chat", "Turn on|off the chat with a clear", "/chat <on|off>");
        $this->setPermission("chat.command");

        $this->addParameter(Parameter::create("status", EnumType::STRING(), ["on", "off"], 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($this->testPermission($sender, "chat.command") && $sender instanceof SPlayer || $sender instanceof ConsoleCommandSender) {
            if(isset($args[0])) {
                switch($args[0]) {
                    case "on":
                        Chat::enableChat();
                    break;

                    case "off":
                        Chat::disableChat();
                    break;
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}