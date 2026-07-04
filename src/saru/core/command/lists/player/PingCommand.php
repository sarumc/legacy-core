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
use pocketmine\utils\TextFormat;
use saru\core\command\args\TargetPlayerArgument;
use saru\core\network\Network;
use saru\core\player\CustomPlayer;

class PingCommand extends BaseCommand
{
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

        $player = $this->getPlayerFromArgs($sender, $args);
        if ($player === null) {
            return;
        }

        $ping = $player->getNetworkSession()->getPing();
        $pingFormatted = $this->formatPing($ping);

        if ($player === $sender) {
            $sender->sendLocalizedMessage("CMD_PING_YOURS", params: [$pingFormatted]);
            return;
        }

        $sender->sendLocalizedMessage("CMD_PING_THEIR", params: [$player->getDisplayName(), $pingFormatted]);
    }

    private function getPlayerFromArgs(CustomPlayer $sender, array $args): ?CustomPlayer
    {
        if (empty($args)) {
            return $sender;
        }

        $player = Network::getOnlinePlayerByPrefix($args["player"]);
        if (!($player instanceof CustomPlayer)) {
            $sender->sendErrorMessage("CMD_DEFAULT_PLAYER_NOT_OFFLINE_OR_NOT_EXISTS");
            return null;
        }

        return $player;
    }

    private function formatPing(int $ping): string
    {
        $averagePing = Network::getAveragePing();

        $goodThreshold = (int) ($averagePing * 0.75);  // 75% de la moyenne = vert
        $warnThreshold = (int) ($averagePing * 1.25);  // 125% = rouge au-delà

        return match (true) {
            $ping <= $goodThreshold => TextFormat::GREEN . $ping,
            $ping <= $warnThreshold => TextFormat::GOLD . $ping,
            default => TextFormat::RED . $ping,
        };
    }
}
