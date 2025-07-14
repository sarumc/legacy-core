<?php

declare(strict_types=1);

namespace saru\core\database\models\warn;

enum EWarnType: string {
	case TEXT_ABUSE = "TEXT ABUSE";
		// Flood
		// Spam
		// Full maj
	case VOICE_ABUSE = "VOICE ABUSE";
		// Soon available
	case DISRESPECTFUL_BEHAVIOR = "DISRESPECTFUL BEHAVIOR";
		// Offensive name
		// Advertising
		// Threats
		// Racism
		// Menace
		// Harassment etc.
	case OTHER = "OTHER";
}