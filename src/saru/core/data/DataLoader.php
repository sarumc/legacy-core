<?php

declare(strict_types=1);

namespace saru\core\commands\default\player;

use pocketmine\scheduler\AsyncTask;
use saru\core\Core;

class DataLoader extends AsyncTask {

    public function onRun(): void {
        $result = [
            [ /* 0 => player     */],
            [ /* 1 => ban        */],
            [ /* 2 => mute       */],
            [ /* 3 => report     */],
            [ /* 4 => warn       */],
            [ /* 3 => penalty    */],
            [ /* 6 => cosmetic   */],
            [ /* 4 => scenario   */],
            [ /* 5 => game       */]
        ];

        $provider = Core::getInstance()->getConnection()->getProvider();
        $provider->execute("select-player", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[0][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-ban", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[1][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-mute", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[2][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-report", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[3][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-warn", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[4][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-penalty", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[5][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-cosmetic", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[6][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-scenario", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[7][$row['uuid']] = $row;
            }
        });

        $provider->execute("select-game", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[8][$row['uuid']] = $row;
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