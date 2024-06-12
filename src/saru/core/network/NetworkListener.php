<?php

declare(strict_types=1);

namespace saru\core\network;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerPreLoginEvent;
use saru\core\Core;

class NetworkListener implements Listener {

    /**
     * Kick players if the player is not in whitelist and the server is in maintenance.
     *
     * @param PlayerPreLoginEvent $event
     * @return void
     */
    public function onPreLogin(PlayerPreLoginEvent $event) : void {
        $player = $event->getPlayerInfo();
        if(!Core::getInstance()->getServer()->isWhitelisted($player->getUsername())) {
            $event->setKickFlag(PlayerPreLoginEvent::KICK_FLAG_SERVER_WHITELISTED, "§1- §cServer in maintenance §1-\n     §bdiscord.gg/hoku");
        }
    }
}