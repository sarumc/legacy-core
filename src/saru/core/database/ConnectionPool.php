<?php

declare(strict_types=1);

namespace saru\core\database;

use pocketmine\utils\SingletonTrait;

final class ConnectionPool {
    use SingletonTrait {
        reset as protected;
        setInstance as protected;
    }

    /** @var array<string, array{Closure, Closure} */
    protected array $completionsHandlers = [];

    /* @var array<int, SQLThread> **/
    protected array $threads = [];

    protected function __construct() {

    }
}