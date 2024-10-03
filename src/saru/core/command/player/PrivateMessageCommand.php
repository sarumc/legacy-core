<?php

declare(strict_types = 1);

namespace saru\core\command\player;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\player\Player;
use saru\core\Core;
use saru\core\data\models\CustomPlayer;
use saru\core\player\PlayerListener;
use pocketmine\utils\TextFormat;

class PrivateMessageCommand extends Command {
    protected Core $plugin;
    public static array $last = [];

    private const ERROR_SELF_MESSAGE = "You can't send a message to yourself.";
    private const ERROR_PLAYER_OFFLINE = "Player is offline or does not exist.";
    private const ERROR_USAGE = "Usage: /msg <player> (text)";
    private const ERROR_NOT_PLAYER = "This command can only be used by a player.";

    public function __construct(Core $plugin) {
        parent::__construct("msg", "Send a private message to someone", "/msg <player> (text)");
        $this->setPermission(DefaultPermissions::ROOT_USER);
        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void {
        if (!$this->isPlayer($sender)) return;
        if (!$this->isValidArguments($sender, $args)) return;

        $target = $this->getTargetPlayer($sender, $args[0]);

        if (!$this->isPlayer($target)) return;
        if ($this->isSelfMessaging($sender, $target)) return;

        $message = implode(" ", array_slice($args, 1));
        $last[$sender->getName()] = $target->getName();
        $last[$target->getName()] = $sender->getName();
        // $sender->sendPrivateMessage($target, $message);
    }

    private function isPlayer(CommandSender|Player $player): bool {
        if (!$player instanceof CustomPlayer) {
            $player->sendMessage(self::ERROR_NOT_PLAYER);
            return false;
        }
        return true;
    }

    private function isValidArguments(CommandSender $sender, array $args): bool {
        if (!isset($args[0]) || count($args) < 2) {
            $sender->sendMessage(self::ERROR_USAGE);
            return false;
        }
        return true;
    }

    private function getTargetPlayer(CommandSender $sender, string $targetName): ?Player {
        $target = $sender->getServer()->getPlayerExact($targetName);
        if (!$target instanceof Player) {
            $sender->sendMessage(self::ERROR_PLAYER_OFFLINE);
            return null;
        }
        return $target;
    }

    private function isSelfMessaging(CommandSender $sender, Player $target): bool {
        if ($target->getName() === $sender->getName()) {
            $sender->sendMessage(self::ERROR_SELF_MESSAGE);
            return true;
        }
        return false;
    }
}