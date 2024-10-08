<?php

declare(strict_types=1);

namespace saru\core\network\database\provider\rest;

use saru\core\Core;
use saru\core\network\database\provider\Provider;

class RESTProvider extends Provider {

    public function init(Core $plugin): void
    {
        // TODO: Implement saveSession() method.
    }

    public function execute(string $query, array $options, \Closure $closure): void
    {
        // TODO: Implement execute() method.
    }

    public function close(mixed $conn): void
    {
        // TODO: Implement close() method.
    }
}