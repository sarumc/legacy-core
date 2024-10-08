<?php

declare(strict_types=1);

namespace saru\core\command;

use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\command\player\LobbyCommand;
use saru\core\command\player\PingCommand;
use saru\core\command\player\PrivateMessageCommand;
use saru\core\Core;
use saru\core\player\ERank;

final class CommandManager {

    public function loadCommands(Core $plugin) : void {
        $this->unloadCommands();

        foreach(ERank::cases() as $rank) {
            foreach($rank->getPermissions() as $permission) {
                PermissionManager::getInstance()->addPermission(new Permission($permission));
            }
        }

        $plugin->getServer()->getCommandMap()->registerAll($plugin->getName(), [
            new PingCommand($plugin),
            new LobbyCommand($plugin),
            new PrivateMessageCommand($plugin),
        ]);
    }

    private function unloadCommands() : void {
        $commandsToUnload = [
            "ban", "ban-ip", "banlist", "defaultgamemode",
            "difficulty", "effect", "enchant", "clear",
            "?", "help", "kick", "kill", "list", "me",
            "pardon", "pardon-ip", "particle", "reload",
            "save-all", "save-off", "save-on", "seed",
            "setworldspawn", "spawnpoint", "status", "tell",
            "time", "title", "transferserver", "version",
            "checkperm", "genplugin", "extractplugin", "makeplugin",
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