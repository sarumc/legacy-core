<?php

declare(strict_types=1);

namespace saru\core\data\provider\asynql;

use pocketmine\Server;
use saru\core\Core;
use saru\core\data\provider\Provider;

class ASYNQLProvider extends Provider {

    public function init(Core $plugin): \mysqli
    {
        $my = @new \mysqli("", "", "", "", 0);
        if($my->connect_error) {
            throw new \RuntimeException($my->connect_error);
        }

        $plugin->getLogger()->info("AsynQL provider has been initialized.");
        return $my;
    }

    public function execute(string $query, array $options, \Closure $closure): void
    {
        $my = $this->init(Core::getInstance());

        $prep = $my->prepare($query);
        $prep->execute($options);
    }

    public function close(mixed $conn): void
    {
        $conn->close();
    }
}