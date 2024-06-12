<?php

declare(strict_types=1);

namespace saru\core\player;

use pocketmine\player\Player;

final class SPlayer extends Player {

    public function getName(): string
    {
        return str_replace(" ", "_", $this->getName());
    }

    public function getPing() : int|null {
        return $this->getNetworkSession()->getPing();
    }
}