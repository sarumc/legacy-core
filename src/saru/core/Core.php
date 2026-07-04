<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use saru\core\command\CommandLoader;
use saru\core\database\Database;
use saru\core\events\PlayerListener;
use saru\core\events\ProjectileListener;
use saru\core\games\GameManager;
use saru\core\network\NetworkListener;
use saru\core\translation\TranslationManager;

final class Core extends PluginBase
{
    use SingletonTrait;

    public function onLoad(): void
    {
        self::setInstance($this);
    }

    public function onEnable(): void
    {
        $this->saveDefaultConfig();

        $resPath = __DIR__ . '/../../../resources/';

        try {
            Database::init($this->getConfig());
            $this->getLogger()->info('[DB] Provider initialized');
        } catch (\Exception $e) {
            $this->getLogger()->error('[DB] ' . $e->getMessage());
        }

        TranslationManager::load($resPath . 'lang/');
        $this->getLogger()->info('[Lang] Loaded: ' . implode(', ', TranslationManager::availableLanguages()));

        GameManager::getInstance();

        CommandLoader::loadCommands($this);

        $pm = $this->getServer()->getPluginManager();
        $pm->registerEvents(new PlayerListener(), $this);
        $pm->registerEvents(new ProjectileListener(), $this);
        $pm->registerEvents(new NetworkListener($this), $this);
    }
}
