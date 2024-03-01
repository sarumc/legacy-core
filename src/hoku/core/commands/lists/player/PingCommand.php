<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\player;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;

class PingCommand extends BaseCommand implements Constants {

    protected Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("ping", "Get your latency on the network", "/ping <option: player>");
        $this->plugin = $plugin;

        $this->addParameter(Parameter::create("player", EnumType::TARGET(), null, 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {

        if ($sender instanceof SPlayer) {
            $ping = $sender->getRealPing();

            if (!isset($args[0])) {
                if($ping < 100)$ping = "§a{$ping}";
                if($ping >= 100 and $ping < 300) $ping = "§6{$ping}";
                if($ping >= 300) $ping = "§c{$ping}";

                $sender->sendMessage(self::INFO . "Your ping is currently {$ping} " . TextFormat::WHITE . "ms");

            } else if ($this->plugin->getServer()->getPlayerByPrefix($args[0]) instanceof SPlayer) {
                $pinger = $this->plugin->getServer()->getPlayerByPrefix($args[0]);

                if($pinger instanceof SPlayer) {
                    $ping = $pinger->getRealPing();

                    if($ping < 100) $ping = "§a{$ping}";
                    if($ping >= 100 and $ping < 300) $ping = "§6{$ping}";
                    if($ping >= 300) $ping = "§c{$ping}";

                    $pingerName = $pinger->getDisplayName();
                    $sender->sendMessage(self::INFO . "The ping of -> {$pingerName} is currently {$ping} " . TextFormat::WHITE . "ms");
                }
            } else {
                $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
            }
        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}