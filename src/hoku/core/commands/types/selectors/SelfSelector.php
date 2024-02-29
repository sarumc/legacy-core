<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use pocketmine\command\CommandSender;

class SelfSelector extends Selector {

    public function __construct(){
        parent::__construct("Self", "s", false);
    }

    public function applySelector(CommandSender $sender, array $parameters = []): array{
        return [$sender->getName()];
    }
}