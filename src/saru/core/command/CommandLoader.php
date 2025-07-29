<?php

declare(strict_types=1);

namespace saru\core\command;

use CortexPE\Commando\PacketHooker;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use saru\core\command\lists\player\LobbyCommand;
use saru\core\command\lists\player\PingCommand;
use saru\core\command\lists\player\PrivateMessageCommand;
use saru\core\command\lists\cosmetics\DisguiseCommand;
use saru\core\command\lists\cosmetics\UnDisguiseCommand;
use saru\core\command\lists\RulesCommand;
use saru\core\Core;
use saru\core\player\ERank;

final class CommandLoader {

    public static function loadCommands(Core $plugin) : void {
        self::unloadCommands();
        self::hookPacketsAndEvents($plugin);

        self::loadCommandsPermissions();
        $plugin->getServer()->getCommandMap()->registerAll($plugin->getName(), [
            new PingCommand($plugin, "ping", "Get your latency on the network."),
            new LobbyCommand($plugin, "lobby", "Teleport yourself to the lobby."),
            new PrivateMessageCommand($plugin, "msg", "Send a private message to someone."),

            new DisguiseCommand($plugin, "disguise", "Disguise yourself as another player."),
            new UnDisguiseCommand($plugin, "undisguise", "Remove your disguise."),

			// new RulesCommand($plugin, "rules", "Retrieve the rules of the server in a written book.")
        ]);
    }

    private static function hookPacketsAndEvents(Core $plugin) : void {
        if(!PacketHooker::isRegistered()) PacketHooker::register($plugin);

        $pluginManager = $plugin->getServer()->getPluginManager();
        $pluginManager->registerEvents(new CommandListener(), $plugin);
    }

    private static function loadCommandsPermissions() : void {
        DefaultPermissions::registerCorePermissions();
        foreach(ERank::cases() as $rank) {
            foreach($rank->getPermissions() as $permission) {
                PermissionManager::getInstance()->addPermission(new Permission($permission));
            }
        }
    }

    private static function unloadCommands() : void {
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