<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\world\Position;

class RandomPlayerSelector extends Selector {

    public function __construct(){
        parent::__construct("Random player", "r", true);
    }

    public function applySelector(CommandSender $sender, array $parameters = []): array{
        $defaultParams = Selector::DEFAULT_PARAMS;
        if($sender instanceof Position) {
            $defaultParams["x"] = $sender->x;
            $defaultParams["y"] = $sender->y;
            $defaultParams["z"] = $sender->z;
        }

        $params = $parameters + $defaultParams;
        $possible = [];

        foreach(Server::getInstance()->getOnlinePlayers() as $p){
            if($p->getWorld()->getDisplayName() !== $params["lvl"] && $params["lvl"] !== "") continue;
            if(!$this->checkDefaultParams($p, $params)) continue;
            $possible[] = $p;
        }

        if(count($possible) == 0) return [];
        return [$possible[array_rand($possible)]->getName()];
    }
}