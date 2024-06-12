<?php

declare(strict_types=1);

namespace saru\core\data;

use saru\core\commands\default\player\DataLoader;
use saru\core\Core;
use saru\core\data\provider\Provider;

final class Connection {
    private Provider $provider;

    public function __construct(Provider $provider) {
        $this->provider = $provider;
    }

    public function getProvider() : Provider {
        return $this->provider;
    }

    public static function loadData() : void {
        Core::getInstance()->getServer()->getAsyncPool()->submitTask(new DataLoader());
    }
}