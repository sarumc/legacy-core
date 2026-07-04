<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\command;

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\network\mcpe\protocol\CommandRequestPacket;
use saru\core\player\CustomPlayer;

use function ctype_alpha;
use function ctype_digit;
use function str_replace;
use function substr;

class CommandListener implements Listener
{
    public function onDataPacketReceive(DataPacketReceiveEvent $event): void
    {
        $player = $event->getOrigin()->getPlayer();
        if (!$player instanceof CustomPlayer) {
            return;
        }

        $packet = $event->getPacket();
        if ($packet instanceof CommandRequestPacket) {
            $commandString = $packet->command;
            $replaced = str_replace(["/", " "], ["", "-"], $commandString);
            $start = substr($replaced, 0, 1);
            $valid = ctype_alpha($start) || ctype_digit($start);
            if (!$valid) {
                $event->cancel();
            }
        }
    }
}
