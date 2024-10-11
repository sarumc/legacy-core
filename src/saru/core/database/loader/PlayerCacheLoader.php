<?php

declare(strict_types=1);

namespace saru\core\database\loader;

use pocketmine\scheduler\AsyncTask;
use saru\core\database\models\CustomPlayer;
use saru\core\database\provider\asynql\ASYNQLProvider;
use saru\core\database\provider\rest\RESTProvider;
use saru\core\utils\Internet;

class PlayerCacheLoader extends AsyncTask {

    private CustomPlayer $player;

    public function __construct(CustomPlayer $player) {
        $this->player = $player;
    }

    public function onRun(): void {
        $result = [];
        $provider = Internet::isOnline("http://localhost:8080") ? new RESTProvider() : new ASYNQLProvider();

        // ToDo : Load player data into cache...

        $this->setResult($result);
        $provider->close();
    }

    public function onCompletion(): void {
        $result = $this->getResult();
        if ($result === null) return;


    }
}
