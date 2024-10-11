<?php

declare(strict_types=1);

namespace saru\core\database\provider\asynql;

use saru\core\Core;
use saru\core\database\provider\Provider;

class ASYNQLProvider extends Provider {

    private ?\mysqli $mysql = null;

    public function init(): \mysqli
    {

        if($this->mysql === null) {
            // ToDo : replace with creds manager...
            $this->mysql = @new \mysqli("127.0.0.1", "root", "root", "saru_db_mc", 3306);
            if($this->mysql->connect_error) {
                throw new \RuntimeException($this->mysql->connect_error);
            }
            Core::getInstance()->getLogger()->info("AsyncQL provider has been initialized.");
        }

        return $this->mysql;
    }

    public function execute(string $query, array $parameters, \Closure $closure): \mysqli_stmt|bool
    {
        $conn = $this->init();
        $stmt = $conn->prepare($query);

        if(!$stmt) throw new \RuntimeException($conn->error);

        $stmt->bind_param(...$parameters);
        $stmt->execute();

        $closure($stmt);

        $stmt->close();
        return $stmt;
    }

    public function close(): bool
    {
        if ($this->mysql instanceof \mysqli) {
            $result = $this->mysql->close(); // to avoid a call on a null var
            $this->mysql = null;

            return $result;
        }

        return false;
    }
}