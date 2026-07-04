<?php

declare(strict_types=1);

namespace saru\core\command\lists\player;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use saru\core\player\CustomPlayer;

final class AFKCommand extends BaseCommand
{
    protected function prepare(): void
    {
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }

        $sender->setAFK(!$sender->isAFK());

        if ($sender->isAFK()) {
            $sender->sendLocalizedMessage('CMD_AFK_ON');
        } else {
            $sender->sendLocalizedMessage('CMD_AFK_OFF');
        }
    }
}
