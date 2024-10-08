<?php

declare(strict_types=1);

namespace saru\core\network\database\provider;

use saru\core\Core;
use saru\core\network\database\provider\IProviderCredentials;

abstract class Provider implements IProviderCredentials {

    protected Core $plugin;

    public function __construct(Core $plugin) {
        $this->plugin = $plugin;

        $this->init($plugin);
    }

    public abstract function init(Core $plugin): mixed;
    public abstract function execute(string $query, array $options, \Closure $closure): void;
    public abstract function close(mixed $conn): void;
}