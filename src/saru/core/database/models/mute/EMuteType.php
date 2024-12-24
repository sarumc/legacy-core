<?php

declare(strict_types=1);

namespace saru\core\database\models\mute;

enum EMuteType: string {
    case FLOOD = "FLOOD";
    case SPAM = "SPAM";
    case THREATS = "THREATS";
    case FULL_MAJOR = "FULL MAJ";
    case DISRESPECTFUL_BEHAVIOR = "DISRESPECTFUL BEHAVIOR";
    case REVEAL_IDENTITY = "REVEAL IDENTITY";
}