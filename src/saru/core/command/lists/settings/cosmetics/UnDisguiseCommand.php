<?php

declare(strict_types=1);

namespace saru\core\command\lists\settings\cosmetics;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\database\models\player\CustomPlayer;

class UnDisguiseCommand extends BaseCommand {

    protected function prepare(): void {
        $this->setPermission("disguise.command");
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
        // if($sender instanceof CustomPlayer) {
        //  if($sender->getServer()->isOp($sender->getName())) {
        //      $sender->setDisplayName($sender->getName());
        //      $sender->setNameTag(TextFormat::BLUE . "[" . SPlayer::RANK[$sender->getRank()] . TextFormat::BLUE ."] " . $sender->getRankColor() . "{$sender->getName()}" . TextFormat::RESET);

        //              $sender->setSkin(PlayerListener::$skin[$sender->getUniqueId()->toString()]);
        //   $sender->sendSkin(Server::getInstance()->getOnlinePlayers());

        //      $sender->sendMessage($sender->translateMessage("UNDISGUISE"));
        //  } else {
        //      $sender->sendMessage(self::MISSING_PERMISSION);
        //  }
        //} else {
        //   $sender->sendMessage(self::NOT_PLAYER);
        //}
    }
}