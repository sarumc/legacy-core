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

namespace saru\core\command\lists\cosmetics;

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use saru\core\utils\ChatUtils;
use pocketmine\command\CommandSender;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;
use saru\core\utils\gamedata\CustomPermissions;
use saru\core\utils\PlayerUtils;

class DisguiseCommand extends BaseCommand
{
    protected function prepare(): void
    {
        try {
            $this->registerArgument(0, new RawStringArgument("nickname", true));
            $this->registerArgument(1, new TargetPlayerArgument(true));
        } catch (ArgumentOrderException $exception) {
            Server::getInstance()->getLogger()->error($exception->getMessage());
        }

        $this->setPermission(CustomPermissions::DISGUISE_COMMAND->value);
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            return;
        }

        if (!$sender->hasPermission(CustomPermissions::DISGUISE_COMMAND->value)) {
            $sender->sendErrorMessage("CMD_DEFAULT_MISSING_PERMISSION");
            return;
        }

        $nickname = $args["nickname"] ?? $sender->getName();
        $targetName = $args["player"] ?? $sender->getName();

        if (ChatUtils::isBannedWord($nickname)) {
            $sender->sendErrorMessage("CMD_DIGUISE_INVALID_NICKNAME");
            return;
        }

        $target = Network::getOnlinePlayerByPrefix($targetName);
        if (!$target instanceof CustomPlayer) {
            $sender->sendErrorMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
            return;
        }

        if ($nickname !== $sender->getName() && PlayerUtils::isNameOwnedByAnyStaff($nickname)) {
            $sender->sendErrorMessage("CMD_DIGUISE_INVALID_NICKNAME");
            return;
        }

        $sender->setDisplayName($nickname);
        $sender->setNameTag(TextFormat::GRAY . $nickname . TextFormat::RESET);
        $sender->setSkin($target->getSkin());
        $sender->sendSkin(Server::getInstance()->getOnlinePlayers());

        $sender->sendLocalizedMessage("CMD_DISGUISE_SUCCESS");
    }
}
