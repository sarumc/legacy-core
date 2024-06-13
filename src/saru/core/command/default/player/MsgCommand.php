<?php

declare(strict_types=1);

namespace saru\usehoku\core\commands\default\player;

use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use saru\core\command\base\BaseCommand;
use saru\core\command\base\BaseCommandOptionType;
use saru\core\command\base\BaseCommandParameter;
use saru\core\Core;

class MsgCommand extends BaseCommand {

    protected Core $plugin;
    public static array $last;

    public function __construct(Core $plugin) {
        parent::__construct("msg", "Send a private message to someone", "/msg <player> (text)");
        $this->plugin = $plugin;

        $this->setOverload([
            BaseCommandParameter::create("player", BaseCommandOptionType::TARGET(), null, 0x0),
            BaseCommandParameter::create("message", BaseCommandOptionType::STRING(), null, 0x0)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof SPlayer) {
            if(!isset($args[0])) $sender->sendMessage("sender->translateMessage('A')");

            if(isset($args[1])) {
                $target = $sender->getServer()->getPlayerExact($args[0]);
                if ($target instanceof SPlayer)  {
                    if ($target->getDisplayName() != $sender->getDisplayName()) {
                        $msg = implode(" ", $args);
                        $msg = str_replace($args[0], "", $msg);
                        Chat::$lastPlayer[$sender->getDisplayName()] = $target->getDisplayName();
                        Chat::$lastPlayer[$target->getDisplayName()] = $sender->getDisplayName();
                        Chat::sendPrivateMessage($target, $msg, $sender);

                        $target->sendCustomSound("note.bell", 100);

                        foreach ($sender->getServer()->getOnlinePlayers() as $p) {
                            if (isset(Chat::$msgLogs[$p->getUniqueId()->toString()])) {
                                $p->sendMessage(TextFormat::BLUE . "[" . TextFormat::YELLOW . "Logs" . TextFormat::BLUE . "] " . TextFormat::WHITE . "{$sender->getName()} §l»§r §c{$target->getName()} : {$msg}");
                            }
                        }
                    } else {
                        $sender->sendMessage(self::ERROR . "You can't send message to yourself.");
                    }
                } else {
                    $sender->sendMessage("PLAYER_OFFLINE_OR_NOT_EXIST");
                }
            } else {
                $sender->sendMessage(self::ERROR . "$this->usageMessage");
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}