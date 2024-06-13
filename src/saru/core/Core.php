<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandManager;
use saru\core\data\Connection;
use saru\core\data\provider\asynql\ASYNSQLProvider;
use saru\core\network\Network;

final class Core extends PluginBase {
    use SingletonTrait;

    private Connection $connection;
    private CommandManager $commandManager;

    public function onLoad(): void {
        self::setInstance($this);

        date_default_timezone_set("Europe/Paris");
    }

    public function onEnable(): void {
        $this->commandManager = new CommandManager();
        $this->commandManager->loadCommands($this);

        $this->connection = new Connection(new ASYNSQLProvider($this));
        $this->connection->loadData();
    }

    public function getConnection(): Connection {
        return $this->connection;
    }

    public function getCommandManager(): CommandManager {
        return $this->commandManager;
    }
}