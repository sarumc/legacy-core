<?php

namespace hoku\core\database\async;

use hoku\core\database\Connection;
use hoku\core\utils\interfaces\Constants;
use pocketmine\scheduler\AsyncTask;
use Exception;

class AsyncQuery extends AsyncTask implements Constants {
    private string $query;

    public function __construct(string $query) {
        $this->query = $query;
    }

    public function onRun() : void {
        $db = (new Connection)->newMySQLi();
        $db->query($this->query);

        if($db->error) {
            throw new Exception($db->error);
        }

        $db->close();
    }
}

