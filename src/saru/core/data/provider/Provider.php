<?php

declare(strict_types=1);

namespace saru\core\data\provider;

use saru\core\Core;
use SaruMc\Core\saru\core\data\CredentialsTrait;

abstract class Provider {

    use CredentialsTrait;

    protected Core $plugin;

    public function __construct(Core $plugin) {
        $this->plugin = $plugin;
        $this->init();
    }

    public abstract function init(): object;

    public abstract function loadSession(): void;
    public abstract function saveSession(): void;
}