<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\settings\cosmetics;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\Chat;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class DisguiseCommand extends BaseCommand implements Constants {

    public function __construct(Core $plugin) {
        parent::__construct("disguise", "Disguise you into another player with a new pseudo", "/disguise (nickname) <skin_to_steel>");
        $this->setPermission("disguise.command");

        $this->setOverload([
            Parameter::create("nickname", EnumType::STRING(), null, 0x0, false),
            Parameter::create("skin_to_steel", EnumType::TARGET(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof SPlayer) {
            if($sender->getServer()->isOp($sender->getName()) || $sender->hasPermission($this->getPermission())) {
                if(!isset($args[0]) || !isset($args[1])) $sender->sendMessage(self::ERROR . $this->usageMessage);

                if(isset($args[1])) {
                    switch($args[0]) {
                        case "Alec Vr2":
                        case "Mitsuakiki":
                        case 'Nat Gaming8283':
                        case "Pitch42882598":
                        case (new Chat)->contains($args[0], Chat::$list):
                            $sender->sendMessage($sender->translateMessage("INVALID_NICKNAME"));
                        break;

                        default:
                            $sender->setDisplayName($args[0]);
                            $sender->setNameTag(TextFormat::GRAY . "{$args[0]}" . TextFormat::RESET);

                            $target = Server::getInstance()->getPlayerByPrefix($args[1]);
                            if($target instanceof SPlayer) {
                                $sender->setSkin($target->getSkin()); $sender->sendSkin(Server::getInstance()->getOnlinePlayers());
                                $sender->sendMessage($sender->translateMessage("DISGUISE"));
                            } else {
                                $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
                            }
                        break;
                    }
                }
            } else {
                $sender->sendMessage(self::MISSING_PERMISSION);
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}