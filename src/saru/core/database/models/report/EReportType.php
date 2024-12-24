<?php

declare(strict_types=1);

namespace saru\core\database\models\report;

enum EReportType: string {
    case TEXT_ABUSE = "TEXT ABUSE";
    case VOICE_ABUSE = "VOICE ABUSE";
    case OFFENSIVE_NAME = "OFFENSIVE NAME";
    case THREATS = "THREATS";
    case DISRESPECTFUL_BEHAVIOR = "DISRESPECTFUL BEHAVIOR";
    case CHEATING = "CHEATING";
    case ABUSING_GLITCHES = "ABUSING GLITCHES";
    case BOTTING = "BOTTING";
}