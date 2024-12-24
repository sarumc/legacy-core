<?php

declare(strict_types = 1);

namespace saru\core\command\player;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use saru\core\database\models\player\CustomPlayer;

class LobbyCommand extends BaseCommand {
    
    protected function prepare(): void {
        $this->setPermission(DefaultPermissions::ROOT_USER);
    }

    // Hardcoded command atm
    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        $server = $this->plugin->getServer();

        if($sender instanceof CustomPlayer) {
            if($server->getPort() == 19132) {
                $world = $server->getWorldManager()->getDefaultWorld();
                $pos = $world->getSafeSpawn();

                $sender->teleport($pos, 0, 0);
            } else {
                $sender->transfer("saru.fr", 19132);
                $sender->sendMessage("TRANSFER_MESSAGE");
            }
        } else {
            $sender->sendMessage("NOT_A_PLAYER");
        }
    }
}