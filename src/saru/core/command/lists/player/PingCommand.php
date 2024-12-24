<?php

declare(strict_types=1);

namespace saru\core\command\lists\player;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\utils\TextFormat;
use saru\core\database\models\player\CustomPlayer;

class PingCommand extends BaseCommand {

    protected function prepare(): void {
        $this->setPermission(DefaultPermissions::ROOT_USER);
    }

    public function onRun(CommandSender $sender, string $aliasUsed, array $args): void
    {
        if (!$sender instanceof CustomPlayer) {
            $sender->sendMessage(TextFormat::RED . "This command can only be executed by a player.");
            return;
        }

        $player = $this->getPlayerFromArgs($sender, $args);
        if ($player === null) return;

        $ping = $player->getNetworkSession()->getPing();
        $pingFormatted = $this->formatPing($ping);

        if ($player === $sender) {
            $sender->sendMessage("Your ping is currently {$pingFormatted} ms");
            return;
        }

        $sender->sendMessage("The ping of {$player->getDisplayName()} is currently {$pingFormatted} ms");
    }

    private function getPlayerFromArgs(CustomPlayer $sender, array $args): ?CustomPlayer {
        if (empty($args)) return $sender;

        $player = $this->plugin->getServer()->getPlayerByPrefix($args[0]);
        if (!($player instanceof CustomPlayer)) {
            $sender->sendMessage(TextFormat::RED . "Player not found or offline.");
            return null;
        }

        return $player;
    }

    private function formatPing(int $ping): string {
        return match(true) {
            $ping < 100 => TextFormat::GREEN . $ping,
            $ping < 300 => TextFormat::GOLD . $ping,
            default => TextFormat::RED . $ping
        };
    }
}