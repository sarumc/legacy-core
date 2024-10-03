<?php

declare(strict_types=1);

namespace saru\core\commands\default\player;

use pocketmine\scheduler\AsyncTask;
use saru\core\Core;

class DataLoader extends AsyncTask {

    public function onRun(): void {
        $result = [
            [ /* 0 => player     */ ],
            [ /* 1 => ban        */ ],
            [ /* 2 => mute       */ ],
            [ /* 3 => report     */ ],
            [ /* 4 => warn       */ ],
            [ /* 5 => penalty    */ ],
            [ /* 6 => cosmetic   */ ],
            [ /* 7 => scenario   */ ],
            [ /* 8 => game       */ ]
        ];

        $provider = Core::getInstance()->getConnection()->getProvider();
        $provider->execute("select-player", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[0][$row['uuid']] = $row;
            }
        });

        $provider->close();
        $this->setResult($result);
    }

    public function onCompletion() : void {
        $res = $this->getResult();

        if($res === null) return;
    }
}