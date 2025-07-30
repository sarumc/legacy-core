<?php

declare(strict_types=1);

namespace saru\core\event\lists;

use saru\core\event\Event;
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