<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\network;

use pocketmine\Server;
use saru\core\Core;
use saru\core\player\CustomPlayer;
use function count;
use function str_starts_with;
use function strlen;
use function strtolower;
use const PHP_INT_MAX;

class Network {

	public static function getAveragePingForServer(string $server) : int {
		$players = Network::getOnlinePlayers();
		if (count($players) === 0) return 0;

		$totalPing = 0;
		foreach ($players as $player) {
			$totalPing += $player->getNetworkSession()->getPing();
		}

		return (int) ($totalPing / count($players));
	}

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
	 */
	public static function getOnlinePlayerByPrefix(string $name) : ?CustomPlayer {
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

	public static function getOnlinePlayers() : array
	{
		// ToDo : wait to have gameAPI
		return Core::getInstance()->getServer()->getOnlinePlayers();
	}

	public static function getOfflinePlayerInformation(string $name) : array {
		return Core::getInstance()->getProvider()->execute("player.offline", [
			"name" => $name
		])[0] ?? [];
	}
}
