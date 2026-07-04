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

/**
 * Base class for all SaruMC custom events.
 *
 * Subclasses must redeclare the static {@link $handlerList}
 * property for PocketMine's handler system to work correctly.
 *
 * Usage in subclasses:
 *   public static HandlerList $handlerList;
 *
 *   public function getHandlers() : HandlerList {
 *       return self::$handlerList;
 *   }
 */
abstract class Event extends \pocketmine\event\Event
{
    /** @var HandlerList|null */
    protected static ?HandlerList $handlerList = null;

    public function getHandlers(): HandlerList
    {
        return static::$handlerList ??= new HandlerList();
    }

    /**
     * Helper — returns the HandlerList so PMMP can register listeners.
     */
    public static function getHandlerList(): HandlerList
    {
        return static::$handlerList ??= new HandlerList();
    }
}
