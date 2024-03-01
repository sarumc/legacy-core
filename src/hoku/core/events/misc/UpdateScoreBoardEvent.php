<?php

declare(strict_types=1);

namespace hoku\core\events\misc;

use hoku\core\events\Event;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;

class UpdateScoreBoardEvent extends Event implements Constants {

    private SPlayer $player;

    public function __construct(SPlayer $player) {
        $this->player = $player;
    }

    public function getPlayer() : SPlayer {
        return $this->player;
    }
}