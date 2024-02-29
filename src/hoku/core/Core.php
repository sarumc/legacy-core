<?php

declare(strict_types=1);

namespace hoku\core;

use hoku\core\commands\LoadCommand;
use hoku\core\commands\types\selectors\AllPlayersSelector;
use hoku\core\commands\types\selectors\ClosestPlayerSelector;
use hoku\core\commands\types\selectors\EntitiesSelector;
use hoku\core\commands\types\selectors\RandomPlayerSelector;
use hoku\core\commands\types\selectors\Selector;
use hoku\core\commands\types\selectors\SelfSelector;
use hoku\core\commands\types\selectors\WorldPlayerSelector;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\events\listener\DataPacketListener;
use hoku\core\events\listener\PlayerListener;
use hoku\core\events\listener\ServerListener;
use hoku\core\utils\interfaces\Constants;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

final class Core extends PluginBase implements Constants {
    use SingletonTrait;

    public function onLoad() : void {
        self::setInstance($this);

        //Mysql
        new Cache($this);
       Connection::loadData();
       date_default_timezone_set("Europe/Paris");
    }

    public function onEnable() : void {
        (new LoadCommand)->init($this);

        $this->saveCapes();

        //Not working due to some conflicts with commands
        Selector::registerSelector(new AllPlayersSelector());
        Selector::registerSelector(new ClosestPlayerSelector());
        Selector::registerSelector(new RandomPlayerSelector());
        Selector::registerSelector(new EntitiesSelector());
        # Selector::registerSelector(new WorldPlayerSelector());
        Selector::registerSelector(new SelfSelector());

        $this->getServer()->getPluginManager()->registerEvents(new DataPacketListener(), $this);
        $this->getServer()->getPluginManager()->registerEvents(new PlayerListener(), $this);
        $this->getServer()->getPluginManager()->registerEvents(new ServerListener(), $this);

        $manager = PermissionManager::getInstance();
        $manager->addPermission(new Permission("ban.command"));
        $manager->addPermission(new Permission("unban.command"));
        $manager->addPermission(new Permission("chat.command"));
        $manager->addPermission(new Permission("spy.command"));
        $manager->addPermission(new Permission("kick.command"));
        $manager->addPermission(new Permission("mute.command"));
        $manager->addPermission(new Permission("unmute.command"));
        $manager->addPermission(new Permission("redem.command"));
        $manager->addPermission(new Permission("rank.command"));

    }

    public function onDisable() : void {
        foreach($this->getServer()->getOnlinePlayers() as $players) {
            $players->kick(self::PREFIX . "§f- §bRestarting the server §f-");
        }
    }

    private function saveCapes() : void {
        $open = opendir("plugins/" . $this->getName() . "/resources/capes/");
        while ($file = readdir($open)) {
            $this->saveResource("capes/" . $file);
        }
    }
}
