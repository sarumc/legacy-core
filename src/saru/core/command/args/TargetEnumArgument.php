<?php

declare(strict_types=1);

namespace saru\core\command\args;

use CortexPE\Commando\args\StringEnumArgument;
use pocketmine\command\CommandSender;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;

class TargetEnumArgument extends StringEnumArgument {
    public const TARGET_MEMBER = "member";
    public const TARGET_ROLE = "role";

    protected const VALUES = [
        "member" => self::TARGET_MEMBER,
        "role" => self::TARGET_ROLE,
    ];

    public function getNetworkType(): int {
        return AvailableCommandsPacket::ARG_TYPE_TARGET;
    }

    public function parse(string $argument, CommandSender $sender): mixed {
        return (string)$this->getValue($argument);
    }

    public function getTypeName(): string {
        return "target";
    }

    public function getEnumName(): string {
        return "target";
    }
}