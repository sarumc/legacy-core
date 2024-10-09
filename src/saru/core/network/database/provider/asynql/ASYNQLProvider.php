<?php

declare(strict_types=1);

namespace saru\core\network\database\provider\asynql;

use saru\core\Core;
use saru\core\network\database\provider\Provider;

class ASYNQLProvider extends Provider {

    public function init(): \mysqli
    {
        // Test when nathan will pay the VPS

//        $my = @new \mysqli(
//            $this->credsManager->getCredential("DB_HOST"),
//            $this->credsManager->getCredential("DB_USER"),
//            $this->credsManager->getCredential("DB_PASS"),
//            $this->credsManager->getCredential("DB_NAME"),
//            $this->credsManager->getCredential("DB_PORT")
//        );

        $my = @new \mysqli("127.0.0.1", "root", "root", "saru_db_mc", 3306);
        if($my->connect_error) {
            throw new \RuntimeException($my->connect_error);
        }

        Core::getInstance()->getLogger()->info("AsyncQL provider has been initialized.");
        return $my;
    }

    public function execute(string $query, array $options, \Closure $closure): void
    {
        $my = $this->init(); // polymorphisme a check

        $prep = $my->prepare($query);
        $prep->execute($options);
    }

    public function close(mixed $conn): void
    {
        $conn->close();
    }
}