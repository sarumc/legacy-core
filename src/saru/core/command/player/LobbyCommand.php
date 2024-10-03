<?php

declare(strict_types = 1);

namespace saru\core\command\player;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\player\Player;
use saru\core\Core;
use saru\core\data\models\CustomPlayer;
use saru\core\network\Network;

class LobbyCommand extends Command {

    protected Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("lobby", "Teleport yourself to the lobby", "/lobby");
        $this->setPermission(DefaultPermissions::ROOT_USER);
        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        $network = new Network();
        $server = $this->plugin->getServer();

        if($sender instanceof CustomPlayer) {
            if($server->getPort() == $network->getServers()["Lobby"]) {
                $world = $server->getWorldManager()->getDefaultWorld();
                $pos = $world->getSafeSpawn();

                $sender->teleport($pos, 0, 0);
            } else {
                $sender->transfer(Network::ADDRESS, $network->getServers()["Lobby"]);
                $sender->sendMessage("TRANSFER_MESSAGE");
            }
        }
    }
}