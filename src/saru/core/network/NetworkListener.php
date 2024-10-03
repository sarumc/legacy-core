<?php

declare(strict_types=1);

namespace saru\core\network;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\utils\TextFormat;
use saru\core\Core;

class NetworkListener implements Listener {

    private Core $plugin;

    public function __construct(Core $plugin)
    {
        $this->plugin = $plugin;
    }

    public function onPreLogin(PlayerPreLoginEvent $event) : void {
        $player = $event->getPlayerInfo();

        if(!$this->plugin->getServer()->isWhitelisted($player->getUsername())) {
            $event->setKickFlag(
                PlayerPreLoginEvent::KICK_FLAG_SERVER_WHITELISTED,
                TextFormat::DARK_BLUE . "- " . TextFormat::RED . "Server in maintenance " . TextFormat::DARK_BLUE . "-\n" .
                TextFormat::AQUA . "       discord.gg/saru        "
            );
        }
    }
}