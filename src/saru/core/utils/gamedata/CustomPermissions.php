<?php

namespace saru\core\utils\gamedata;

enum CustomPermissions: string {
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