<?php

// SOON DEAD CODE

declare(strict_types=1);

namespace saru\core\network\data;

use pocketmine\scheduler\AsyncTask;
use saru\core\Core;
use saru\core\network\data\models\CustomPlayer;
use const saru\core\commands\default\player\banana;
use const saru\core\commands\default\player\c;
use const saru\core\commands\default\player\cosmetic_id;
use const saru\core\commands\default\player\createdAt;
use const saru\core\commands\default\player\deaths;
use const saru\core\commands\default\player\expiration_date;
use const saru\core\commands\default\player\friend_id;
use const saru\core\commands\default\player\friend_request;
use const saru\core\commands\default\player\FROM;
use const saru\core\commands\default\player\games_played;
use const saru\core\commands\default\player\host;
use const saru\core\commands\default\player\id;
use const saru\core\commands\default\player\INNER;
use const saru\core\commands\default\player\JOIN;
use const saru\core\commands\default\player\kills;
use const saru\core\commands\default\player\language;
use const saru\core\commands\default\player\losses;
use const saru\core\commands\default\player\mod_id;
use const saru\core\commands\default\player\name;
use const saru\core\commands\default\player\ON;
use const saru\core\commands\default\player\pc;
use const saru\core\commands\default\player\player_id;
use const saru\core\commands\default\player\price;
use const saru\core\commands\default\player\private_message;
use const saru\core\commands\default\player\ps;
use const saru\core\commands\default\player\rarity;
use const saru\core\commands\default\player\reason;
use const saru\core\commands\default\player\role;
use const saru\core\commands\default\player\s;
use const saru\core\commands\default\player\scenario_id;
use const saru\core\commands\default\player\scoreboard;
use const saru\core\commands\default\player\SELECT;
use const saru\core\commands\default\player\type;
use const saru\core\commands\default\player\uuid;
use const saru\core\commands\default\player\victim_id;
use const saru\core\commands\default\player\wins;

class DataLoader extends AsyncTask {

    private CustomPlayer $player;

    public function __construct(CustomPlayer $player) : void {
        $this->player = $player;
    }

    public function onRun(): void {
        $result = [
            [ /* 0 => player */ ],
            [ /* 1 => settings */ ],
            [ /* 2 => stats */ ],
            [ /* 3 => friendship */ ],
            [ /* 4 => ban */ ],
            [ /* 5 => mute */ ],
            [ /* 6 => report */ ],
            [ /* 7 => warn */ ],
            [ /* 8 => penalty */ ],
            [ /* 9 => cosmetic */ ],
            [ /* 10 => scenario */ ],
            [ /* 11 => game */ ]
        ];

        // Fetch provider via connection system
        $provider = Core::getInstance()->getConnection()->getProvider();

        // Loading player data
        $provider->execute("SELECT * FROM `player` WHERE uuid = `" . $this->player->getUuid() . "`, [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[0][$row['uuid']] = [
                    "name" => $row["name"],
                    "role" => $row["role"],
                    "banana" => $row["banana"],
                    "host" => $row["host"]
                ];
            }
        });

        // Loading player settings
        $provider->execute("SELECT * FROM `player_settings`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[1][$row['player_id']] = [
                    "language" => $row["language"],
                    "scoreboard" => $row["scoreboard"],
                    "friend_request" => $row["friend_request"],
                    "private_message" => $row["private_message"]
                ];
            }
        });

        // Loading player stats
        $provider->execute("SELECT * FROM `player_stats`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[2][$row['player_id']] = [
                    "kills" => $row["kills"],
                    "deaths" => $row["deaths"],
                    "wins" => $row["wins"],
                    "losses" => $row["losses"],
                    "games_played" => $row["games_played"]
                ];
            }
        });

        // Loading player friendships
        $provider->execute("SELECT * FROM `player_friendship`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[3][$row['player_id']][] = $row['friend_id'];
            }
        });

        // Loading ban data
        $provider->execute("SELECT * FROM `ban`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[4][$row['player_id']] = [
                    "mod_id" => $row["mod_id"],
                    "type" => $row["type"],
                    "expiration_date" => $row["expiration_date"],
                    "reason" => $row["reason"]
                ];
            }
        });

        // Loading mute data
        $provider->execute("SELECT * FROM `mute`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[5][$row['player_id']] = [
                    "mod_id" => $row["mod_id"],
                    "type" => $row["type"],
                    "expiration_date" => $row["expiration_date"],
                    "reason" => $row["reason"]
                ];
            }
        });

        // Loading report data
        $provider->execute("SELECT * FROM `report`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[6][$row['player_id']][] = [
                    "victim_id" => $row["victim_id"],
                    "type" => $row["type"],
                    "createdAt" => $row["createdAt"],
                    "reason" => $row["reason"]
                ];
            }
        });

        // Loading warn data
        $provider->execute("SELECT * FROM `warn`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[7][$row['player_id']] = [
                    "mod_id" => $row["mod_id"],
                    "reason" => $row["reason"],
                    "createdAt" => $row["createdAt"]
                ];
            }
        });

        // Loading penalty data
        $provider->execute("SELECT * FROM `penalty`", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[8][$row['player_id']] = [
                    "type" => $row["type"],
                    "reason" => $row["reason"],
                    "expiration_date" => $row["expiration_date"]
                ];
            }
        });

        // Loading cosmetic data
        $provider->execute("SELECT * FROM `player_cosmetic` pc INNER JOIN `cosmetic` c ON pc.cosmetic_id = c.id", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[9][$row['player_id']][] = [
                    "name" => $row["name"],
                    "type" => $row["type"],
                    "rarity" => $row["rarity"]
                ];
            }
        });

        // Loading scenario data
        $provider->execute("SELECT * FROM `player_scenario` ps INNER JOIN `scenario` s ON ps.scenario_id = s.id", [], function(array $rows) use (&$result) {
            foreach ($rows as $row) {
                $result[10][$row['player_id']][] = [
                    "name" => $row["name"],
                    "rarity" => $row["rarity"],
                    "price" => $row["price"]
                ];
            }
        });

        // Finalize and set result
        $this->setResult($result);
    }

    public function onCompletion(): void {
        $result = $this->getResult();
        if ($result === null) return;

        // Process result, for example, store it in cache or use it in-game
        $cache = Cache::getInstance();
        $cache->player = $result[0];
        $cache->settings = $result[1];
        $cache->stats = $result[2];
        $cache->friendships = $result[3];
        $cache->ban = $result[4];
        $cache->mute = $result[5];
        $cache->report = $result[6];
        $cache->warn = $result[7];
        $cache->penalty = $result[8];
        $cache->cosmetics = $result[9];
        $cache->scenarios = $result[10];
    }
}
