<?php

declare(strict_types=1);

namespace saru\core\database\provider\rest;

use saru\core\Core;
use saru\core\database\provider\Provider;

class RESTProvider extends Provider {

    public function init(): mixed
    {
        return null; // NOOP
    }

    public function execute(string $query, array $parameters, \Closure $closure): array
    {
        return []; // NOOP
    }

    public function close(): bool
    {
        return true; // NOOP
    }
}