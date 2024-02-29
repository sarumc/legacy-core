<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\world\Position;

class WorldPlayerSelector extends Selector {

    public function __construct(){
        parent::__construct("World players", "w", true);
    }

    public function applySelector(CommandSender $sender, array $parameters = []): array{
        $defaultParams = Selector::DEFAULT_PARAMS;

        if($sender instanceof Position) {
            $defaultParams["x"] = $sender->x;
            $defaultParams["y"] = $sender->y;
            $defaultParams["z"] = $sender->z;
            $defaultParams["lvl"] = $sender->getWorld()->getDisplayName();
        } else {
            $defaultParams["lvl"] = Server::getInstance()->getWorldManager()->getDefaultWorld()->getDisplayName();
        }

        $params = $parameters + $defaultParams;
        $return = [];

        foreach(Server::getInstance()->getOnlinePlayers() as $p){
            if($params["c"] !== 0 && count($return) == $params["c"]) continue;
            if($p->getWorld()->getDisplayName() !== $params["lvl"] && $params["lvl"] !== "") continue;
            if(!$this->checkDefaultParams($p, $params)) continue;
            $return[] = $p->getName();
        }

        return $return;
    }
}