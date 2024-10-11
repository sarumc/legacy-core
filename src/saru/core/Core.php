<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandListener;
use saru\core\command\CommandLoader;
use saru\core\network\NetworkListener;
use saru\core\player\PlayerListener;

class Core extends PluginBase {
    use SingletonTrait;

    public function onLoad(): void {
        self::setInstance($this);


    }

    public function onEnable(): void {
        $this->loadEvents();
        $this->loadCommands();
    }

    private function loadCommands(): void {
        $commandManager = new CommandLoader(); // var here, in case of debug
        $commandManager->loadCommands($this);
    }

    private function loadEvents(): void {
        $pluginManager = $this->getServer()->getPluginManager();

        $pluginManager->registerEvents(new NetworkListener($this), $this);
        $pluginManager->registerEvents(new CommandListener(), $this);
        $pluginManager->registerEvents(new PlayerListener(), $this);
    }
}