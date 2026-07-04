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

namespace saru\core\database\models\mute;

enum EMuteType: string
{
    case TEXT_ABUSE = "TEXT ABUSE";
    // Flood
    // Spam
    // Full maj
    case VOICE_ABUSE = "VOICE ABUSE";
    // Soon available
    case DISRESPECTFUL_BEHAVIOR = "DISRESPECTFUL BEHAVIOR";
    // Offensive name
    // Advertising
    // Threats
    // Racism
    // Menace
    // Harassment etc.
    case OTHER = "OTHER";
}
