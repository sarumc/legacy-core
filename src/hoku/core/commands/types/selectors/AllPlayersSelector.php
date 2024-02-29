<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\world\Position;

class AllPlayersSelector extends Selector {

    public function __construct(){
        parent::__construct("All players", "a", true);
    }

    /**
     * Executes the selector.
     * Documentation is in the Selector.php file.
     *
     * @param CommandSender $sender
     * @param array $parameters
     * @return array
     */
    public function applySelector(CommandSender $sender, array $parameters = []): array{
        $defaultParams = Selector::DEFAULT_PARAMS;
        if($sender instanceof Position) {
            $defaultParams["x"] = $sender->x;
            $defaultParams["y"] = $sender->y;
            $defaultParams["z"] = $sender->z;
        }
        $params = $parameters + $defaultParams;
        $return = [];
        foreach(Server::getInstance()->getOnlinePlayers() as $p){
            if($params["c"] !== 0 && count($return) == $params["c"]) continue; // Too much players
            if($p->getWorld()->getDisplayName() !== $params["lvl"] && $params["lvl"] !== "") continue; // Not in the right level
            if(!$this->checkDefaultParams($p, $params)) continue;
            $return[] = $p->getName();
        }
        return $return;
    }
}