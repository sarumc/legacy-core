<?php

declare(strict_types=1);

namespace saru\core\network\database\provider;

use saru\core\network\database\DataCredentialsManager;

abstract class Provider {

    public DataCredentialsManager $credsManager;

    public function __construct() {
        $this->init();
        $this->credsManager = new DataCredentialsManager("/secure/mc_credentials/db_creds.env.sec", "");
    }

    public abstract function init(): mixed;
    public abstract function execute(string $query, array $options, \Closure $closure): void;
    public abstract function close(mixed $conn): void;

    public function getDataCredentialsManager() : DataCredentialsManager {
        return $this->credsManager;
    }

    public function __toString(): string
    {
        $arr = explode("\\", get_class($this));
        return $arr[count($arr) - 1];
    }
}