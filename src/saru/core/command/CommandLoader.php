<?php

declare(strict_types=1);

namespace saru\core\command;

use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\command\player\LobbyCommand;
use saru\core\command\player\PingCommand;
use saru\core\command\player\PrivateMessageCommand;
use saru\core\Core;
use saru\core\database\models\player\ERank;

final class CommandLoader {

    public function loadCommands(Core $plugin) : void {
        $this->unloadCommands();

        foreach(ERank::cases() as $rank) {
            foreach($rank->getPermissions() as $permission) {
                PermissionManager::getInstance()->addPermission(new Permission($permission));
            }
        }

        $plugin->getServer()->getCommandMap()->registerAll($plugin->getName(), [
            new PingCommand($plugin, "ping", "Get your latency on the network"),
            new LobbyCommand($plugin, "lobby", "Teleport yourself to the lobby"),
            new PrivateMessageCommand($plugin, "msg", "Send a private message to someone"),
        ]);
    }

    private function unloadCommands() : void {
        $commandsToUnload = [
            "ban", "ban-ip", "banlist", "defaultgamemode",
            "difficulty", "effect", "enchant", "clear",
            "kick", "kill", "me", "xp", "handlers",
            "pardon", "pardon-ip", "particle", "reload",
            "save-all", "save-off", "save-on", "seed",
            "setworldspawn", "spawnpoint", "status", "tell",
            "time", "title", "transferserver", "version",
            "checkperm", "genplugin", "extractplugin", "makeplugin",
            "handlersbyplugin"
        ];

        foreach ($commandsToUnload as $command) {
            $cmd = Core::getInstance()->getServer()->getCommandMap()->getCommand($command);
            if($cmd !== null) {
                $cmd->setLabel("old_" . $command);
                Core::getInstance()->getServer()->getCommandMap()->unregister($cmd);
            }
        }
    }
}