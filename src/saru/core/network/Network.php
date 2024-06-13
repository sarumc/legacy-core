<?php

declare(strict_types=1);

namespace saru\core\network;

use pocketmine\utils\SingletonTrait;
use saru\core\Core;

class Network {
    use SingletonTrait;

    private static int $playerCount = 0;

    public function __construct() {
        self::setInstance($this);
    }

    public static function getTotalNetworkPlayers(): int {
        return self::$playerCount;
    }
}