<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\player\mp;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\Chat;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class ReplyCommand extends BaseCommand implements Constants {

    protected Core $plugin;
    public static array $last;

    public function __construct(Core $plugin) {
        parent::__construct("reply", "Reply to your last private message", "/reply (text)", ["r"]);
        $this->plugin = $plugin;

        $this->addParameter(Parameter::create("message", EnumType::STRING(), null, 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof SPlayer) {
            if(isset($args[0])) {
                if (isset(Chat::$lastPlayer[$sender->getDisplayName()]) && Core::getInstance()->getServer()->getPlayerByPrefix(Chat::$lastPlayer[$sender->getDisplayName()]) instanceof HPlayer) {
                    $target = Server::getInstance()->getPlayerByPrefix(Chat::$lastPlayer[$sender->getDisplayName()]);
                    if ($target->getDisplayName() != $sender->getDisplayName() && $target instanceof SPlayer)  {
                        $msg = implode(" ", $args);
                        Chat::sendPrivateMessage($target, $msg, $sender);
                        Chat::$lastPlayer[$sender->getDisplayName()] = $target->getDisplayName();
                        Chat::$lastPlayer[$target->getDisplayName()] = $sender->getDisplayName();

                        $target->sendCustomSound("note.bell", 100);
                    } else {
                        $sender->sendMessage($sender->translateMessage(self::ERROR . "You can't send a message to yourself !"));
                    }
                } else {
                    $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}