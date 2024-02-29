<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\player\mp;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\HPlayer;
use hoku\core\utils\Chat;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class MsgCommand extends BaseCommand implements Constants {

    protected Core $plugin;
    public static array $last;

    public function __construct(Core $plugin) {
        parent::__construct("msg", "Send a private message to someone", "/msg <player> (text)");
        $this->plugin = $plugin;

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("message", EnumType::STRING(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof HPlayer) {
            if(!isset($args[0])) $sender->sendMessage("sender->translateMessage('A')");

            if(isset($args[1])) {
                $target = Server::getInstance()->getPlayerByPrefix($args[0]);
                if ($target instanceof HPlayer)  {
                    if ($target->getDisplayName() != $sender->getDisplayName()) {
                        $msg = implode(" ", $args);
                        $msg = str_replace($args[0], "", $msg);
                        Chat::$lastPlayer[$sender->getDisplayName()] = $target->getDisplayName();
                        Chat::$lastPlayer[$target->getDisplayName()] = $sender->getDisplayName();
                        Chat::sendPrivateMessage($target, $msg, $sender);

                        $target->sendCustomSound("note.bell", 100);

                        foreach (Server::getInstance()->getOnlinePlayers() as $p) {
                            if (isset(Chat::$msgLogs[$p->getUniqueId()->toString()])) {
                                $p->sendMessage(TextFormat::BLUE . "[" . TextFormat::YELLOW . "Logs" . TextFormat::BLUE . "] " . TextFormat::WHITE . "{$sender->getName()} §l»§r §c{$target->getName()} : {$msg}");
                            }
                        }
                    } else {
                        $sender->sendMessage(self::ERROR . "You can't send message to yourself.");
                    }
                } else {
                    $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
                }
            } else {
                $sender->sendMessage(self::ERROR . "$this->usageMessage");
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}