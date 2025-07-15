<?php

declare(strict_types=1);

namespace saru\core\network;

use raklib\server\Server;
use saru\core\Core;
use saru\core\database\QueryManager;
use saru\core\player\CustomPlayer;

class Network {

    /**
     * Searches for an online player by prefix across all servers (lobby and docker servers).
     * 
     * Why this function is useful:
     * 
     * Function 'getPlayerByPrefix' has been deprecated. This method's results are unpredictable. The string "Steve" will return the player named "SteveJobs",
     * until another player named "SteveJ" joins the server, at which point it will return that player instead.
     * Prefer filtering the results of {@link Server::getOnlinePlayers()} ourselves.
     * 
     * Returns an online player whose name begins with or equals the given string (case-insensitive).
     * The closest match will be returned, or null if there are no online matches.
     *
     * @param string $name
     * @return CustomPlayer|null
     */
    public static function getOnlinePlayerByPrefix(string $name): ?CustomPlayer {
        $name = strtolower($name);
        $bestMatch = null;
        $bestMatchLength = PHP_INT_MAX;

        $players = Core::getInstance()->getServer()->getOnlinePlayers();

        // If you have a way to get players from docker servers, merge them here.
        // For example, if Core has a method getDockerServers():
        // foreach (Core::getInstance()->getDockerServers() as $dockerServer) {
        //     foreach ($dockerServer->getOnlinePlayers() as $dockerPlayer) {
        //         $players[] = $dockerPlayer;
        //     }
        // }

        foreach ($players as $player) {
            if (!$player instanceof CustomPlayer) {
                continue;
            }
            $playerName = strtolower($player->getName());
            if (str_starts_with($playerName, $name)) {
                $matchLength = strlen($playerName) - strlen($name);
                if ($matchLength < $bestMatchLength) {
                    $bestMatch = $player;
                    $bestMatchLength = $matchLength;
                    if ($matchLength === 0) {
                        break;
                    }
                }
            }
        }

        return $bestMatch;
    }

	public static function getOnlinePlayers(): array
	{
		return Core::getInstance()->getServer()->getOnlinePlayers();
		// same here as getOnlinePlayerByPrefix()
		// ToDO : have to wait for gameAPI
	}

	public static function getOfflinePlayerInformations(string $name) : array {
		$row = Core::getInstance()->getProvider()->execute(QueryManager::get("player.offline"), [
			"name" => $name
		])[0] ?? null;

		if ($row === null) return [];
		return [
			"player_id" => $row['player_id'],
			"uuid" => $row['uuid'],
			"name" => $name,
			"role" => $row['role'],
			"last_login" => $row['last_login'],
			"lang" => $row['lang'],
			"banana" => $row['banana'],
			"host" => $row['host']
		];
	}
}