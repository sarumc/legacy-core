<?php

declare(strict_types=1);

namespace saru\core\command\settings\cosmetics;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;

class DisguiseCommand extends BaseCommand {

    protected function prepare(): void
    {
        $this->registerSubCommand(new DisguiseCommand());
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        // TODO: Implement onRun() method.
    }
}