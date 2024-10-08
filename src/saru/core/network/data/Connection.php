<?php

declare(strict_types=1);

namespace saru\core\network\data;

use saru\core\network\data\provider\Provider;

final class Connection {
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