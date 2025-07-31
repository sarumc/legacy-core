<?php

declare(strict_types=1);

namespace saru\core\command\args;

use CortexPE\Commando\args\RawStringArgument;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use saru\core\player\ERank;

class RankArgument extends RawStringArgument {

	public function __construct(string $name = "rank", bool $optional = false) {
		parent::__construct($name, $optional);
	}

	public function parse(string $argument, CommandSender $sender): string {
		// Try to find matching rank and return its value
		foreach (ERank::cases() as $rank) {
			if (strcasecmp($rank->value, $argument) === 0) {
				return $rank->value;
			}
		}

		// Try to parse by enum name (RANK_GUEST, RANK_ADMIN, etc.)
		foreach (ERank::cases() as $rank) {
			if (strcasecmp($rank->name, $argument) === 0) {
				return $rank->value;
			}
		}

		// Try partial matching for convenience
		$lowerArg = strtolower($argument);
		foreach (ERank::cases() as $rank) {
			if (str_contains(strtolower($rank->value), $lowerArg)) {
				return $rank->value;
			}
		}

		// Return the original argument if no match found
		// canParse() will handle validation
		return $argument;
	}

	public function canParse(string $testString, CommandSender $sender): bool {
		// Check if any rank matches
		foreach (ERank::cases() as $rank) {
			if (strcasecmp($rank->value, $testString) === 0 ||
				strcasecmp($rank->name, $testString) === 0) {
				return true;
			}
		}

		// Check partial matching
		$lowerTest = strtolower($testString);
		foreach (ERank::cases() as $rank) {
			if (str_contains(strtolower($rank->value), $lowerTest)) {
				return true;
			}
		}

		return false;
	}

	public function getTypeName(): string {
		return "rank";
	}

	public function getNetworkType(): int {
		return AvailableCommandsPacket::ARG_FLAG_ENUM;
	}

	public function getEnumName(): string {
		return "saru:rank_enum";
	}

	public function getEnumValues(): array {
		return array_map(fn(ERank $rank) => $rank->value, ERank::cases());
	}
}