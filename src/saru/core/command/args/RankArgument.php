<?php

declare(strict_types=1);

namespace saru\core\command\args;

use CortexPE\Commando\args\StringEnumArgument;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use saru\core\player\ERank;

class RankArgument extends StringEnumArgument {

	public function __construct(bool $optional = false, ?string $name = null){
		parent::__construct($name ?? "rank", $optional);
	}

	public function getTypeName(): string {
		return "rank";
	}

	public function getNetworkType(): int {
		return AvailableCommandsPacket::ARG_FLAG_ENUM;
	}

	public function parse(string $argument, CommandSender $sender): ERank {
		return ERank::from($argument);
	}

	public function getEnumName(): string {
		return "saru:rank_enum";
	}

	public function getEnumValues(): array {
		return array_map(fn(ERank $rank) => $rank->name, ERank::cases());
	}
}
