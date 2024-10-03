<?php

declare(strict_types=1);

namespace saru\core\data\provider\asynql;

use saru\core\Core;
use saru\core\data\provider\Provider;

class ASYNQLProvider extends Provider {

    public function init(Core $plugin): void
    {
        $plugin->getLogger()->info("AsynQL provider has been initialized.");
    }

    public function execute(string $query, array $options, \Closure $closure): void
    {

    }

    public function close(): void
    {

    }
}