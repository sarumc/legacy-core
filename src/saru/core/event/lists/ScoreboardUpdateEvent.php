<?php

declare(strict_types=1);

namespace hoku\core\events\misc;

use hoku\core\events\Event;
use saru\core\player\CustomPlayer;

class ScoreboardUpdateEvent extends Event{

	private CustomPlayer $player;

	public function __construct(CustomPlayer $player) {
		$this->player = $player;
	}

	public function getPlayer() : CustomPlayer {
		return $this->player;
	}
}