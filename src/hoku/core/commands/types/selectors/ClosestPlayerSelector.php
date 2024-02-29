<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use hoku\core\HPlayer;
use pocketmine\command\CommandSender;
use pocketmine\Server;

class ClosestPlayerSelector extends Selector {

    public function __construct(){
        parent::__construct("Closest player", "p", false);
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
        $online = Server::getInstance()->getOnlinePlayers();
        if(!($sender instanceof HPlayer)) {
            if(count($online) > 0){
                return [$online[array_keys($online)[0]]->getName()];
            } else {
                return [$sender->getName()];
            }
        }

        if(count($online) > 1){
            foreach($online as $p){
                if($p->getWorld()->getDisplayName() == $sender->getWorld()->getDisplayName() &&
                    (!isset($selectedP) || $p->getLocation()->distanceSquared($sender->getPosition()->asVector3()) < $selectorP->distanceSquared($sender))){
                    $selectedP = $p;
                }
            }
            return [$selectorP->getName()];

        } else {
            return [$sender->getName()];
        }
    }
}