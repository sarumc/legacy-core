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

namespace saru\core\utils\gamedata;

enum CustomPermissions: string
{
    case CAPE_COMMAND = "cape.command";
    case DISGUISE_COMMAND = "disguise.command";
    case WARN_COMMAND = "warn.command";
    case KICK_COMMAND = "kick.command";
    case MUTE_COMMAND = "mute.command";
    case BYPASS_CHAT = "bypass.chat";
    case BAN_COMMAND = "ban.command";
    case SPY_COMMAND = "spy.command";
    case HORUS_ALERT = "horus.alert";
    case ALERT_COMMAND = "alert.command";
    case RANK_COMMAND = "rank.command";
    case USER_INFO_COMMAND = "user-info.command";
    case DEBUG_COMMAND = "debug.command";
    case REDEM_COMMAND = "redem.command";
    case CHAT_COMMAND = "chat.command";
}
