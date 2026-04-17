<?php

declare(strict_types=1);

namespace saru\core\event\lists;

use saru\core\event\Event;
use saru\core\player\CustomPlayer;

class ScoreboardUpdateEvent extends Event{

	public function __construct(
		private(set) readonly CustomPlayer $player
	) {}
}