<?php

declare(strict_types=1);

namespace hoku\core\commands\lists;

use hoku\core\commands\types\BaseCommand;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;

class HelpCommand extends BaseCommand implements Constants {

    public function __construct() {
        parent::__construct("help", "Get help on the server", "/help <cmd>", ["?"]);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        $sender->sendMessage(self::PREFIX . "...");
    }
}