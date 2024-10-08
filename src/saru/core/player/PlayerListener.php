<?php

declare(strict_types = 1);

namespace saru\core\player;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerCreationEvent;
use saru\core\network\database\models\CustomPlayer;

class PlayerListener implements Listener
{
    public function onCreation(PlayerCreationEvent $event): void
    {
        $event->setPlayerClass(CustomPlayer::class);
    }
}