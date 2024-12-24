<?php

declare(strict_types=1);

namespace saru\core\database\provider\rest;

use saru\core\database\provider\Provider;

class RESTProvider extends Provider {

    public function getProvider(): mixed
    {
        return null; // TODO: Implement getProvider() method.
    }

    public function execute(string $query, array $parameters = []): mixed
    {
        return null;// TODO: Implement execute() method.
    }

    public function reconnect(): bool
    {
        return false; // TODO: Implement reconnect() method.
    }

    public function close(): bool
    {
        return true; // TODO: Implement close() method.
    }
}