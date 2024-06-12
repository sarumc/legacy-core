<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandManager;
use saru\core\network\Network;

final class Core extends PluginBase {
    use SingletonTrait;

    private CommandManager $commandManager;

    public function onLoad(): void {
        self::setInstance($this);

        date_default_timezone_set("Europe/Paris");
    }

    public function onEnable(): void {
       $this->commandManager = new CommandManager();
       $this->commandManager->loadCommands($this);

        // Network::setup($this);

    }

    public function getCommandManager(): CommandManager {
        return $this->commandManager;
    }
}