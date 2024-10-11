<?php

declare(strict_types=1);

namespace saru\core\database\provider;

use saru\core\database\CredentialsManager;

abstract class Provider implements IProvider {

    public CredentialsManager $credsManager;

    public function __construct() { }

    public abstract function init(): mixed;
    public abstract function execute(string $query, array $parameters, \Closure $closure): mixed;
    public abstract function close(): bool;

    public function getDataCredentialsManager() : CredentialsManager {
        return $this->credsManager;
    }

    public function __toString(): string
    {
        $arr = explode("\\", get_class($this));
        return end($arr);
    }
}