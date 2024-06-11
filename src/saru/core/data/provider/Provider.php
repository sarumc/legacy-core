<?php

declare(strict_types=1);

namespace saru\core\data\provider;

use saru\core\Core;

abstract class Provider {

    protected Core $plugin;

    public function __construct(Core $plugin) {
        $this->plugin = $plugin;
        $this->init();
    }

    public abstract function init(): void;

    public abstract function loadSession(): void;
    public abstract function saveSession(): void;
}