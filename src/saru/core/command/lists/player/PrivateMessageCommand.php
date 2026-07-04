<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\command\lists\player;

use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\Server;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

use function array_slice;
use function count;
use function implode;

class PrivateMessageCommand extends BaseCommand
{
    public static array $last = [];

    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new TargetPlayerArgument(true));
        } catch (ArgumentOrderException $exception) {
            Server::getInstance()->getLogger()->error($exception->getMessage());
        }

        $this->setPermission(DefaultPermissions::ROOT_USER);
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }

        if (!isset($args[0]) || count($args) < 2) {
            $sender->sendErrorMessage("CMD_PM_USAGE");
            return;
        }

        $targetName = $args[0];
        $target = Network::getOnlinePlayerByPrefix($targetName);

        if (!$target instanceof CustomPlayer) {
            $sender->sendErrorMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
            return;
        }

        if ($sender->getName() === $target->getName()) {
            $sender->sendErrorMessage("CMD_PM_SELF_MESSAGE");
            return;
        }

        $message = implode(" ", array_slice($args, 1));
        self::$last[$sender->getName()] = $target->getName();
        self::$last[$target->getName()] = $sender->getName();

        $target->sendLocalizedMessage("CMD_PM_RECEIVED", params: [$sender->getName(), $message]);
        $target->sendSound("note.bell", 100); // ToDo : check settings before sending

        $sender->sendLocalizedMessage("CMD_PM_RECEIVED", params: [$sender->getName(), $message]);
    }
}
