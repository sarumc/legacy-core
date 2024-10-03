<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandManager;
use saru\core\data\Connection;
use saru\core\data\provider\asynql\ASYNQLProvider;
use saru\core\data\provider\rest\RESTProvider;
use saru\core\player\PlayerListener;
use saru\core\player\SPlayerListener;
use saru\core\network\NetworkListener;
use saru\core\utils\Internet;

class Core extends PluginBase {
    use SingletonTrait;

    private Connection $connection;
    private CommandManager $commandManager;

    public function onLoad(): void {
        self::setInstance($this);
    }

    public function onEnable(): void {
        $this->loadEvents();
        $this->loadCommands();

        Internet::isOnline("https://api.saru.gg/") ?
            $this->connection = new Connection(new RESTProvider($this)) :
            $this->connection = new Connection(new ASYNQLProvider($this));
    }

    public function getConnection(): Connection {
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

        $pluginManager->registerEvents(new NetworkListener($this), $this);
        $pluginManager->registerEvents(new PlayerListener, $this);
    }
}