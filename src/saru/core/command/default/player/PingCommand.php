<?php

declare(strict_types=1);

namespace saru\core\command\default\player;


use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;
use saru\core\command\base\BaseCommand;
use saru\core\command\base\BaseCommandOptionType;
use saru\core\command\base\BaseCommandParameter;
use saru\core\Core;
use saru\core\player\SPlayer;

class PingCommand extends BaseCommand {

    protected Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("ping", "Get your latency on the network", "/ping <option: player>");
        $this->plugin = $plugin;

        $this->addParameter(BaseCommandParameter::create("player", BaseCommandOptionType::TARGET(), null, 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if (!($sender instanceof SPlayer)) {
            $sender->sendMessage(TextFormat::RED . "This command can only be executed by a player.");
            return;
        }

        $player = $this->getPlayerFromArgs($sender, $args);
        if ($player === null) return;

        $ping = $player->getPing();
        $pingFormatted = $this->formatPing($ping);

        if ($player === $sender) {
            $sender->sendMessage("Your ping is currently {$pingFormatted} ms");
        }

        $sender->sendMessage("The ping of {$player->getDisplayName()} is currently {$pingFormatted} ms");
    }

    private function getPlayerFromArgs(SPlayer $sender, array $args): ?SPlayer {
        if (empty($args)) return $sender;

        $player = $this->plugin->getServer()->getPlayerByPrefix($args[0]);
        if (!($player instanceof SPlayer)) {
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