<?php

declare(strict_types=1);

namespace saru\core\player;

enum PlayerMessageType: string {
	case INFO = "INFO";
	case ERROR = "ERROR";
	case PREFIX = "PREFIX";
}