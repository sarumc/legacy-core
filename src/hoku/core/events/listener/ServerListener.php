<?php

declare(strict_types=1);

namespace hoku\core\events\listener;

use hoku\core\Core;
use hoku\core\HPlayer;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerPreLoginEvent;

class ServerListener implements Listener {

    /**
     * Kick players if the player is not in whitelist and the server is in maintenance.
     *
     * @param PlayerPreLoginEvent $event
     * @return void
     */
    public function onPreLogin(PlayerPreLoginEvent $event) : void {
        $player = $event->getPlayerInfo();
        if(!Core::getInstance()->getServer()->isWhitelisted($player->getUsername())) {
            $event->setKickReason(PlayerPreLoginEvent::KICK_REASON_SERVER_WHITELISTED, "§1- §cServer in maintenance §1-\n     §bdiscord.gg/hoku");
        }
    }
}