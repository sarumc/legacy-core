<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandManager;
use saru\core\network\database\DataConnection;
use saru\core\network\database\DataPacketListener;
use saru\core\network\database\provider\asynql\ASYNQLProvider;
use saru\core\network\database\provider\rest\RESTProvider;
use saru\core\network\NetworkListener;
use saru\core\player\PlayerListener;
use saru\core\utils\Internet;

class Core extends PluginBase {
    use SingletonTrait;

    private DataConnection $connection;
    private CommandManager $commandManager;

    public function onLoad(): void {
        self::setInstance($this);
    }

    public function onEnable(): void {
        $this->loadEvents();
        $this->loadCommands();

        Internet::isOnline("https://api.saru.gg/") ?
            $this->connection = new DataConnection(new RESTProvider($this)) :
            $this->connection = new DataConnection(new ASYNQLProvider($this));
    }

    public function getConnection(): DataConnection {
        return $this->connection;
    }

    public function getCommandManager(): CommandManager {
        return $this->commandManager;
    }

    private function loadCommands(): void {
        $this->commandManager = new CommandManager();
        $this->commandManager->loadCommands($this);
    }

    private function loadEvents(): void {
        $pluginManager = $this->getServer()->getPluginManager();

        $pluginManager->registerEvents(new DataPacketListener($this), $this);
        $pluginManager->registerEvents(new NetworkListener($this), $this);
        $pluginManager->registerEvents(new PlayerListener, $this);
    }
}