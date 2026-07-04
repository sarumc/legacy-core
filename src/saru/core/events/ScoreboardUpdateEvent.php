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

namespace saru\core\events;

use pocketmine\event\HandlerList;
use saru\core\player\CustomPlayer;

/**
 * Fired when a player's scoreboard should be refreshed.
 */
final class ScoreboardUpdateEvent extends Event
{
    public static HandlerList $handlerList;

    public function __construct(
        public readonly CustomPlayer $player,
    ) {
    }

    public function getHandlers(): HandlerList
    {
        return self::$handlerList;
    }

    public static function getHandlerList(): HandlerList
    {
        return self::$handlerList ??= new HandlerList();
    }
}
