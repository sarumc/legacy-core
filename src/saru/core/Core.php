<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use poggit\libasynql\DataConnector;
use poggit\libasynql\libasynql;
use saru\core\command\CommandListener;
use saru\core\command\CommandLoader;
use saru\core\database\DataStorage;
use saru\core\database\handler\DataStorageTrait;
use saru\core\database\provider\mysql\MySQLProvider;
use saru\core\database\provider\rest\RESTProvider;
use saru\core\network\NetworkListener;
use saru\core\utils\Internet;

class Core extends PluginBase {
    use SingletonTrait, DataStorageTrait;

    private static DataConnector $database;
    private static DataStorage $storage;

    public function onLoad(): void {
        self::setInstance($this);
    }

    public function onEnable(): void {
        self::setPeriod(10 * 60 * 20);

        $storage = self::createStorage(
            name: "database",
            provider: Internet::isOnline("") ? new RESTProvider() : new MySQLProvider(
                (string)$this->getConfig()->get("database.mysql.host"),
                (string)$this->getConfig()->get("database.mysql.username"),
                (string)$this->getConfig()->get("database.mysql.password"),
                (string)$this->getConfig()->get("database.mysql.databaseName"),
                (int)$this->getConfig()->get("database.mysql.port")
            ),
        );

        self::initStorage($this, $storage);

        $this->loadEvents();
        $this->loadCommands();
    }

    private function loadCommands(): void {
        $commandManager = new CommandLoader();
        $commandManager->loadCommands($this);
    }

    private function loadEvents(): void {
        $pluginManager = $this->getServer()->getPluginManager();

        $pluginManager->registerEvents(new NetworkListener($this), $this);
        $pluginManager->registerEvents(new CommandListener(), $this);
    }

    public function onDisable(): void {
        self::saveAll();
    }
}