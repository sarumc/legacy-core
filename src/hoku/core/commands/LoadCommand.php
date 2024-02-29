<?php

declare(strict_types=1);

namespace hoku\core\commands;

use hoku\core\commands\lists\RulesCommand;
use hoku\core\commands\lists\player\LobbyCommand;
use hoku\core\commands\lists\player\mp\MsgCommand;
use hoku\core\commands\lists\player\mp\ReplyCommand;
use hoku\core\commands\lists\player\PingCommand;
use hoku\core\commands\lists\settings\cosmetics\CapeCommand;
use hoku\core\commands\lists\settings\cosmetics\DisguiseCommand;
use hoku\core\commands\lists\settings\cosmetics\UnDisguiseCommand;
use hoku\core\commands\lists\settings\ReportCommand;
use hoku\core\commands\lists\settings\SettingsCommand;
use hoku\core\commands\lists\staff\ban\BanCommand;
use hoku\core\commands\lists\staff\ban\UnBanCommand;
use hoku\core\commands\lists\staff\chat\ClearChatCommand;
use hoku\core\commands\lists\staff\chat\SpyCommand;
use hoku\core\commands\lists\staff\kick\KickCommand;
use hoku\core\commands\lists\staff\mute\MuteCommand;
use hoku\core\commands\lists\staff\mute\UnMuteCommand;
use hoku\core\commands\lists\staff\RankCommand;
use hoku\core\commands\lists\staff\utils\AlertCommand;
use hoku\core\commands\lists\staff\utils\RedemCommand;
use hoku\core\Core;
use hoku\core\HPlayer;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;

class LoadCommand {

    /**
     * @param Core $plugin
     * @param string $fallbackPrefix
     * @return void
     */
    public function init(Core $plugin, string $fallbackPrefix = "Core") : void {
        $this->unloadCommands();
        (new CommandManager)->register($plugin);

        foreach(HPlayer::PERMISSIONS as $perms) {
            foreach($perms as $perm) {
                PermissionManager::getInstance()->addPermission(new Permission($perm));
            }
        }

        $plugin->getServer()->getCommandMap()->registerAll($fallbackPrefix, [
            new MsgCommand($plugin),
            new ReplyCommand($plugin),
            new LobbyCommand($plugin),
            new PingCommand($plugin),

            new DisguiseCommand($plugin),
            new UnDisguiseCommand($plugin),
            new ReportCommand($plugin),
            new SettingsCommand($plugin),
            new CapeCommand(),

            new KickCommand($plugin),

            new BanCommand(),
            new UnBanCommand(),

            new MuteCommand(),
            new UnMuteCommand(),

            new RedemCommand($plugin),
            new AlertCommand($plugin),
            new RankCommand(),

            new ClearChatCommand($plugin),
            new SpyCommand($plugin),
            new RulesCommand(),
        ]);
    }

    private function unloadCommands() : void {
        $cmds = [
            "ban",
            "ban-ip",
            "banlist",
            "defaultgamemode",
            # "deop",
            # "op",
            "difficulty",
            # "dumpmemory",
            "effect",
            "enchant",
            # "gamemode",
            # "gc",
            # "give",
            "clear",
            "?",
            "help",
            "kick",
            "kill",
            "list",
            "me",
            "pardon",
            "pardon-ip",
            "particle",
            # "plugins",
            "reload",
            "save-all",
            "save-off",
            "save-on",
            # "say",
            "seed",
            "setworldspawn",
            "spawnpoint",
            "status",
            # "stop",
            "tell",
            "time",
            # "timings",
            "title",
            # "tp",
            "transferserver",
            "version",
            # "whitelist",
            "checkperm",
            "genplugin",
            "extractplugin",
            "makeplugin",
        ];

        foreach ($cmds as $command) {
            $cmd = Core::getInstance()->getServer()->getCommandMap()->getCommand($command);
            if($cmd !== null) {
                $cmd->setLabel("old_" . $command);
                Core::getInstance()->getServer()->getCommandMap()->unregister($cmd);
            }
        }
    }
}