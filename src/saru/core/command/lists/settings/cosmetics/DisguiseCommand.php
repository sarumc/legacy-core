<?php

declare(strict_types=1);

namespace saru\core\command\lists\settings\cosmetics;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\command\args\TargetEnumArgument;
use saru\core\Core;
use saru\core\database\models\player\CustomPlayer;
use saru\core\utils\Utils;

class UnDisguiseCommand extends BaseCommand {

    protected function prepare(): void
    {
        $this->registerArgument(0, new RawStringArgument("nickame", true));
        $this->registerArgument(1, new TargetEnumArgument("target-skin", true));

        $this->setPermission("disguise.command");
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void {
        if($sender instanceof CustomPlayer) {
            if($sender->getServer()->isOp($sender->getName())) {
                if(!isset($args[0]) || !isset($args[1])) $this->sendError(BaseCommand::ERR_INSUFFICIENT_ARGUMENTS);

                if(isset($args[1])) {
                    $player = Core::getInstance()->getServer()->getPlayerByPrefix($args[0]);
                    if (!$player instanceof CustomPlayer) return;

                    if ($player->isStaff() || Utils::isBanword($args[0])) {
                        $sender->sendMessage("INVALID NICKNAME");
                        return;
                    }

                    $sender->setDisplayName($args[0]);
                    $sender->setNameTag(TextFormat::GRAY . "{$args[0]}" . TextFormat::RESET);

                    $target = Server::getInstance()->getPlayerByPrefix($args[1]);
                    if($target instanceof CustomPlayer) {
                        $sender->setSkin($target->getSkin()); $sender->sendSkin(Server::getInstance()->getOnlinePlayers());
                        $sender->sendMessage("DISGUISE");
                    } else {
                        $sender->sendMessage("self::PLAYER_OFFLINE_OR_NOT_EXIST");
                    }
                }
            } else {
                $sender->sendMessage("self::MISSING_PERMISSION");
            }
        } else {
            $sender->sendMessage("self::NOT_PLAYER");
        }
    }
}