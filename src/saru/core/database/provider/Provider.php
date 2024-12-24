<?php

declare(strict_types=1);

namespace saru\core\database\provider;

abstract class Provider implements IProvider {

    // public function __construct() { }
    // public function __destruct()  { }

    abstract public function getProvider(): mixed;
    abstract public function execute(string $query, array $parameters = []): mixed;

    abstract public function reconnect(): bool;
    abstract public function close(): bool;

    public function __toString(): string
    {
        $arr = explode("\\", get_class($this));
        return end($arr);
    }
}