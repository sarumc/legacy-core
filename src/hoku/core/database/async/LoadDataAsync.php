<?php

declare(strict_types=1);

namespace hoku\core\database\async;

use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\utils\interfaces\Constants;
use pocketmine\scheduler\AsyncTask;

class LoadDataAsync extends AsyncTask implements Constants {

    public function onRun() : void {
        $result = [[], [], [], []];
        $db = (new Connection)->newMySQLi();

        //use prepare statement in the future.

        $data = $db->query("SELECT * FROM `gambler`");
        if($data->num_rows != 0) {
            while($arr = $data->fetch_array(MYSQLI_ASSOC)) {
                $result[0][$arr["uuid"]] = ["name" => $arr["name"], "rank" => $arr["rank"], "bananas" => $arr["bananas"], "hosts" => $arr["hosts"], "lang" => $arr["lang"], "cape" => $arr["cape"]];
            }
        }

        $data = $db->query("SELECT * FROM `cosmetics`");
        if($data->num_rows != 0) {
            while($arr = $data->fetch_array(MYSQLI_ASSOC)) {
                $result[1][$arr["uuid"]] = ["capes" => unserialize($arr["capes"]), "emotes" => unserialize($arr["emotes"]), "trails" => unserialize($arr["trails"])];
            }
        }

        $data = $db->query("SELECT * FROM `ban`");
        if($data->num_rows != 0) {
            while($arr = $data->fetch_array(MYSQLI_ASSOC)) {
                $result[2][$arr["uuid"]] = ["mod" => $arr["mod"], "expiration" => $arr["expiration"], "bannedAt" => $arr["bannedAt"], "reason" => $arr["reason"]];
            }
        }

        $data = $db->query("SELECT * FROM `mute`");
        if($data->num_rows != 0) {
            while($arr = $data->fetch_array(MYSQLI_ASSOC)) {
                $result[3][$arr["uuid"]] = ["mod" => $arr["mod"], "expiration" => $arr["expiration"], "mutedAt" => $arr["mutedAt"], "reason" => $arr["reason"]];
            }
        }

        $data->close();
        $this->setResult($result);
    }

    public function onCompletion() : void {
        $result = $this->getResult();
        $cache = Cache::getInstance();

        $cache->gambler = $result[0];
        $cache->cosmetics = $result[1];
        $cache->ban = $result[2];
        $cache->mute = $result[3];
    }
}