<?php

declare(strict_types=1);

namespace saru\core\network\database;

use pocketmine\scheduler\AsyncTask;
use saru\core\Core;
use saru\core\network\database\models\CustomPlayer;
use saru\core\network\database\provider\asynql\ASYNQLProvider;
use saru\core\network\database\provider\rest\RESTProvider;
use saru\core\player\PlayerCache;
use saru\core\utils\Internet;

class DataCacheLoader extends AsyncTask {

    private CustomPlayer $player;

    public function __construct(CustomPlayer $player) {
        $this->player = $player;
    }

    public function onRun(): void {
        $result = [
            [], // player
        ];

        $provider = Internet::isOnline("http://localhost:8080") ?
            new RESTProvider() : new ASYNQLProvider();

        // Loading player data
        $provider->execute("SELECT * FROM `player` WHERE `uuid` = ?", [$this->player->getUuid()], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[0][$row['uuid']] = [
                    "name" => $row["name"],
                    "role" => $row["role"],
                    "banana" => $row["banana"],
                    "host" => $row["host"]
                ];
            }
        });

        // Finalize and set result
        $this->setResult($result);
    }

    public function onCompletion(): void {
        $result = $this->getResult();
        if ($result === null) return;


    }
}
