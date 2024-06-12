<?php

declare(strict_types=1);

namespace saru\core\data\provider\asynql;

use saru\core\Core;
use SaruMc\Core\saru\core\data\provider\Provider;

class ASYNSQLProvider extends Provider {

    public function __construct(Core $plugin) {
        parent::__construct($plugin);
    }

    public function init(): void
    {
        // TODO: Implement init() method.
    }

    public function loadSession(): void
    {
        // TODO: Implement loadSession() method.
    }

    public function saveSession(): void
    {
        // TODO: Implement saveSession() method.
    }
}