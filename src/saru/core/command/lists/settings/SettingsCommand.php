<?php

declare(strict_types=1);

namespace saru\core\command\lists\settings;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\database\models\player\CustomPlayer;

class SettingsCommand extends BaseCommand {
    public function prepare(): void {
        $this->setPermission(DefaultPermissions::ROOT_USER);
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if($sender instanceof CustomPlayer) {


        } else {
            $sender->sendMessage("NOT_A_PLAYER");
        }
    }
}