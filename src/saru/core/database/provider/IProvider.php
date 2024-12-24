<?php

declare(strict_types=1);

namespace saru\core\database\provider;

interface IProvider {
    public function getProvider() : mixed;
    public function execute(string $query, array $parameters) : mixed;

    public function reconnect(): bool;
    public function close() : bool;
}