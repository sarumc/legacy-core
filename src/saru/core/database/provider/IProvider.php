<?php

declare(strict_types=1);

namespace saru\core\database\provider;

interface IProvider {
    public function init(): mixed;
    public function execute(string $query, array $parameters, \Closure $closure) : mixed;
    public function close(): bool;
}