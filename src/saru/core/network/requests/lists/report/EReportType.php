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

namespace saru\core\network\requests\lists\report;

enum EReportType : string {
	case TEXT_ABUSE = "TEXT ABUSE";
	case VOICE_ABUSE = "VOICE ABUSE";
	case OFFENSIVE_NAME = "OFFENSIVE NAME";
	case THREATS = "THREATS";
	case DISRESPECTFUL_BEHAVIOR = "DISRESPECTFUL BEHAVIOR";
	case CHEATING = "CHEATING";
	case ABUSING_GLITCHES = "ABUSING GLITCHES";
	case BOTTING = "BOTTING";
}
