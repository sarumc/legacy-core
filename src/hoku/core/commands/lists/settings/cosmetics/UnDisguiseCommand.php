<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\settings\cosmetics;

use hoku\core\commands\types\BaseCommand;
use hoku\core\Core;
use hoku\core\events\listener\PlayerListener;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class UnDisguiseCommand extends BaseCommand implements Constants {

    public function __construct(Core $plugin) {
        parent::__construct("undisguise", "Unset your disguise");
        $this->setPermission("disguise.command");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof SPlayer) {
            if($sender->getServer()->isOp($sender->getName()) || $sender->hasPermission($this->getPermission())) {
                $sender->setDisplayName($sender->getName());
                $sender->setNameTag(TextFormat::BLUE . "[" . SPlayer::RANK[$sender->getRank()] . TextFormat::BLUE ."] " . $sender->getRankColor() . "{$sender->getName()}" . TextFormat::RESET);

                $sender->setSkin(PlayerListener::$skin[$sender->getUniqueId()->toString()]);
                $sender->sendSkin(Server::getInstance()->getOnlinePlayers());

                $sender->sendMessage($sender->translateMessage("UNDISGUISE"));
            } else {
                $sender->sendMessage(self::MISSING_PERMISSION);
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}