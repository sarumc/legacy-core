<?php

declare(strict_types=1);

namespace saru\core\network\database;

use saru\core\network\database\provider\Provider;

final class DataConnection {
    private Provider $provider;

    public function __construct(Provider $provider) {
        $this->provider = $provider;
    }

    public function sendQuery(string $query, array $options, \Closure $closure) : void {
        $this->provider->execute($query, $options, $closure);
    }

    public function getProvider() : Provider {
        return $this->provider;
    }
}