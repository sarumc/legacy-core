<?php

declare(strict_types=1);

namespace saru\core\data\provider\asynql;

use poggit\libasynql\DataConnector;
use poggit\libasynql\libasynql;
use saru\core\Core;
use saru\core\data\provider\Provider;

class ASYNSQLProvider extends Provider {

    private DataConnector $connector;

    public function init(Core $plugin): void
    {
        $plugin->saveDefaultConfig();
        $this->connector = libasynql::create($plugin, $plugin->getConfig()->get("database"), [
            "mysql" => "mysql.sql"
        ]);

        $plugin->getLogger()->info("AsynSQL provider has been initialized.");
    }

    public function execute(string $query, array $options, \Closure $closure): void
    {
        $this->connector->executeGeneric($query, $options, $closure);
    }

    public function close(): void
    {
        $this->connector->close();
    }
}