<?php

declare(strict_types=1);

namespace saru\core\commands\default\player;

use pocketmine\scheduler\AsyncTask;

class DataLoader extends AsyncTask {

    public function onRun(): void {
        $result = [];
    }

    public function onCompletion() : void {
        $res = $this->getResult();

        if($res === null) return;
    }
}