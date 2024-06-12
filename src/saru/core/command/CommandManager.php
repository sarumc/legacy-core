<?php

declare(strict_types=1);

namespace saru\core\command;

use pocketmine\event\EventPriority;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\AvailableCommandsPacket;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use pocketmine\Server;
use saru\core\command\base\BaseCommand;
use saru\core\command\default\player\PingCommand;
use saru\core\Core;
use saru\core\player\SPlayer;

final class CommandManager {

    private static bool $registered = false;
    private static array $filter = [];
    private static array $data = [];

    public function loadCommands(Core $plugin) : void {
        $this->unloadCommands();
        $this->register($plugin);

        foreach(SPlayer::PERMISSIONS as $perms) {
            foreach($perms as $perm) {
                PermissionManager::getInstance()->addPermission(new Permission($perm));
            }
        }

        $plugin->getServer()->getCommandMap()->registerAll($plugin->getName(), [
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

    public function register(Core $plugin) : void{
        if (self::$registered) return;

        try {
            $this->registerDataPacketSendEvent($plugin);
            $this->registerPlayerQuitEvent($plugin);

        } catch (\ReflectionException $exception) {
            $plugin->getLogger()->error($exception->getMessage());
        }

        self::$registered = true;
    }

    /**
     * @param Core $plugin
     * @throws \ReflectionException
     */
    private function registerDataPacketSendEvent(Core $plugin): void {
        $manager = Server::getInstance()->getPluginManager();
        $manager->registerEvent(DataPacketSendEvent::class, function(DataPacketSendEvent $ev): void {

            $this->handleDataPacketSend($ev);
        }, EventPriority::MONITOR, $plugin);
    }

    /**
     * @param Core $plugin
     * @throws \ReflectionException
     */
    private function registerPlayerQuitEvent(Core $plugin): void {
        $manager = Server::getInstance()->getPluginManager();
        $manager->registerEvent(PlayerQuitEvent::class, function(PlayerQuitEvent $ev): void {
            $this->handlePlayerQuit($ev);
        }, EventPriority::MONITOR, $plugin);
    }

    private function handleDataPacketSend(DataPacketSendEvent $ev): void {
        foreach ($ev->getPackets() as $packet) {
            if (!$packet instanceof AvailableCommandsPacket) continue;

            $id = spl_object_id($packet);
            if (isset(self::$filter[$id])) {
                unset(self::$filter[$id]);
                return;
            }

            foreach ($ev->getTargets() as $target) {
                $player = $target->getPlayer();
                if ($player === null) continue;

                $clonedPacket = clone $packet;
                foreach ($clonedPacket->commandData as $name => $commandData) {
                    $cmd = Server::getInstance()->getCommandMap()->getCommand($name);
                    if ($cmd instanceof BaseCommand && $cmd->hasOverloads() && $player instanceof SPlayer) {
                        $commandData->overloads = $cmd->encode($player);
                    }
                }

                self::$filter[spl_object_id($clonedPacket)] = true;
                $target->sendDataPacket($clonedPacket);
                self::$data[spl_object_id($player)] = $clonedPacket->commandData;
            }
        }
    }

    private function handlePlayerQuit(PlayerQuitEvent $ev): void {
        $id = spl_object_id($ev->getPlayer());
        unset(self::$data[$id]);
    }

    public static function isRegistered() : bool{
        return self::$registered;
    }

    public static function update(BaseCommand $command) : void{
        if (!$command->isRegistered()) return;

        $name = $command->getName();
        foreach (Server::getInstance()->getOnlinePlayers() as $player) {
            if($player instanceof SPlayer) self::updatePlayerCommand($player, $name, $command);
        }
    }

    private static function updatePlayerCommand(SPlayer $player, string $name, BaseCommand $command): void {
        $id = spl_object_id($player);
        if (isset(self::$data[$id])) {
            $commandData = self::$data[$id];
            $commandData[$name]->overloads = $command->encode($player);
            $pk = AvailableCommandsPacket::create($commandData, [], [], []);
            self::$filter[spl_object_id($pk)] = true;
            $player->getNetworkSession()->sendDataPacket($pk);
            self::$data[$id] = $pk->commandData;
        } else {
            $player->getNetworkSession()->syncAvailableCommands();
        }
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