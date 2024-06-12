<?php

declare(strict_types=1);

namespace saru\core\data\provider\rest;

use saru\core\data\provider\Provider;
use saru\core\Core;

class RESTProvider extends Provider {

    public function __construct(Core $plugin) {
        parent::__construct($plugin);
    }

    public function init(): \CurlHandle
    {
        return curl_init();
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