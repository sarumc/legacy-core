<?php

namespace hoku\core\events\custom;

use hoku\core\events\Event;
use hoku\core\SPlayer;

class SPlayerDeathEvent extends Event {

    private SPlayer $player;
    private ?SPlayer $killer;

    public function __construct(SPlayer $player, ?SPlayer $killer = null) {
        $this->player = $player;
        $this->killer = $killer;
    }

    public function getPlayer() : SPlayer {
        return $this->player;
    }

    public function getKiller() : ?SPlayer {
        return $this->killer;
    }
}