<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\world\Position;

class EntitiesSelector extends Selector {

    public function __construct(){
        parent::__construct("Entities", "e", true);
    }

    public function applySelector(CommandSender $sender, array $parameters = []): array{
        $defaultParams = Selector::DEFAULT_PARAMS;
        if($sender instanceof Position) {
            $defaultParams["x"] = $sender->x;
            $defaultParams["y"] = $sender->y;
            $defaultParams["z"] = $sender->z;
        }

        $params = $parameters + $defaultParams;
        $return = [];

        foreach(Server::getInstance()->getWorldManager()->getWorlds() as $lvl){
            foreach($lvl->getEntities() as $e){
                if($params["c"] !== 0 && count($return) == $params["c"]) continue;
                if($e->getWorld()->getDisplayName() !== $params["lvl"] && $params["lvl"] !== "") continue;
                if(!$this->checkDefaultParams($e, $params)) continue;
                $return[] = $e->getId();
            }
        }

        return array_merge($return, Selector::getSelector("a")->applySelector($sender, $parameters));
    }
}