<?php

declare(strict_types=1);

namespace hoku\core\commands\lists;

use hoku\core\commands\types\BaseCommand;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;

class RulesCommand extends BaseCommand implements Constants {

    public function __construct() {
        parent::__construct("rules", "Get the rules of the server", "/rules");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        $sender->sendMessage(self::PREFIX . "...");
    }
}