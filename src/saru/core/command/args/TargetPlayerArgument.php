<?php

namespace pocketmine\command\args;

use CortexPE\Commando\args\RawStringArgument;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use saru\core\network\Network;

class TargetPlayerArgument extends RawStringArgument {

	public function __construct(bool $optional = false) {
		parent::__construct($this->getTypeName(), $optional);
	}

	public function parse(string $argument, CommandSender $sender): string {
		if(($player = Network::getOnlinePlayerByPrefix($argument)) !== null) {
			return $player->getName();
		}

		return $argument;
	}

	public function canParse(string $testString, CommandSender $sender): bool {
		return Network::getOnlinePlayerByPrefix($testString) != null;
	}

	public function getTypeName(): string {
		return "player";
	}

	public function getNetworkType(): int {
		return AvailableCommandsPacket::ARG_FLAG_ENUM;
	}
}
