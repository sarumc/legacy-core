<?php

declare(strict_types=1);

namespace saru\core\command;

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\CommandRequestPacket;
use saru\core\database\models\player\CustomPlayer;

class CommandListener implements Listener {

    public function onDataPacketReceive(DataPacketReceiveEvent $event) : void
    {
        $player = $event->getOrigin()->getPlayer();
        if (!$player instanceof CustomPlayer) return;

        $packet = $event->getPacket();
        if ($packet instanceof CommandRequestPacket) {
            $commandString = $packet->command;
            $replaced = str_replace(["/", " "], ["", "-"], $commandString);
            $start = substr($replaced, 0, 1);
            $valid = ctype_alpha($start) || ctype_digit($start);
            if (!$valid) $event->cancel();
        }
    }
}