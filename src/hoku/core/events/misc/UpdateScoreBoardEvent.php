<?php

declare(strict_types=1);

namespace hoku\core\events\misc;

use hoku\core\api\module\ScoreBoard;
use hoku\core\events\Event;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\Server;

class UpdateScoreBoardEvent extends Event implements Constants {

    private HPlayer $player;

    public function __construct(HPlayer $player) {
        $this->player = $player;
    }

    public function getPlayer() : HPlayer {
        return $this->player;
    }
}