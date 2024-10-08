<?php

declare(strict_types=1);

namespace saru\core\command\player;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissions;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\Core;

class PrivateMessageCommand extends Command {
    protected Core $plugin;
    public static array $last = [];

    private const ERROR_SELF_MESSAGE = "You can't send a message to yourself.";
    private const ERROR_PLAYER_OFFLINE = "Player is offline or does not exist.";
    private const ERROR_USAGE = "Usage: /msg <player> (text)";
    private const ERROR_NOT_PLAYER = "This command can only be used by a player.";
    private const YOURSELF = "You";

    public function __construct(Core $plugin) {
        parent::__construct("msg", "Send a private message to someone", "/msg <player> (text)");
        $this->setPermission(DefaultPermissions::ROOT_USER);
        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void {
        if (!$sender instanceof Player) {
            $sender->sendMessage(self::ERROR_NOT_PLAYER);
            return;
        }

        if (!isset($args[0]) || count($args) < 2) {
            $sender->sendMessage(self::ERROR_USAGE);
            return;
        }

        $targetName = $args[0];
        $target = $this->plugin->getServer()->getPlayerExact($targetName);

        if (!$target instanceof Player) {
            $sender->sendMessage(self::ERROR_PLAYER_OFFLINE);
            return;
        }

        if ($sender->getName() === $target->getName()) {
            $sender->sendMessage(self::ERROR_SELF_MESSAGE);
            return;
        }

        $message = implode(" ", array_slice($args, 1));
        self::$last[$sender->getName()] = $target->getName();
        self::$last[$target->getName()] = $sender->getName();

        $target->sendMessage(TextFormat::AQUA . "[{$sender->getName()} -> " . self::YOURSELF . "] " . TextFormat::WHITE . $message);
        $sender->sendMessage(TextFormat::AQUA . "[" . self::YOURSELF ." -> {$target->getName()}] " . TextFormat::WHITE . $message);
    }
}