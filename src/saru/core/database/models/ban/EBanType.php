<?php

declare(strict_types=1);

namespace saru\core\database\models\ban;

enum EBanType: string {
    case CHEAT = "CHEAT";
    case BAN_WAVE = "BAN WAVE";
    case DISRESPECTFUL_BEHAVIOR = "DISRESPECTFUL BEHAVIOR";
}