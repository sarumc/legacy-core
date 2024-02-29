<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\player;

use hoku\core\api\module\Network;
use hoku\core\commands\types\BaseCommand;
use hoku\core\Core;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\world\Position;

class LobbyCommand extends BaseCommand implements Constants {

    private Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("lobby", "Transfer to the lobby", "/lobby");
        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        $network = new Network();

        if($sender instanceof HPlayer) {
            if($this->plugin->getServer()->getPort() == $network->getServers()["Lobby"]) {
                $sender->sendToDefaultWorld();
                $sender->sendLobbyInventory();
                $sender->sendMessage($sender->translateMessage("TP_LOBBY"));
            } else {
                //ToDO : Fast transfer
                $sender->transfer(Network::ADDRESS, $network->getServers()["Lobby"]);
                $sender->sendLobbyInventory();
                $sender->sendMessage($sender->translateMessage("TRANSFER_LOBBY"));
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}