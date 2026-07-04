<?php

declare(strict_types=1);

namespace saru\core\command\lists\staff;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use saru\core\player\CustomPlayer;

final class VanishCommand extends BaseCommand
{
    protected function prepare(): void
    {
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }

        if (!$sender->getRank()->isStaff()) {
            $sender->sendErrorMessage('CMD_DEFAULT_MISSING_PERMISSION');
            return;
        }

        $sender->setVanished(!$sender->isVanished());

        if ($sender->isVanished()) {
            $sender->sendLocalizedMessage('CMD_VANISH_ON');
        } else {
            $sender->sendLocalizedMessage('CMD_VANISH_OFF');
        }
    }
}
