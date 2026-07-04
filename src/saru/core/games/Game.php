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

namespace saru\core\games;

use Minestrate\Models\Server as MinestrateServer;
use Minestrate\ValueObjects\CreateServerOptions;
use pocketmine\player\Player;
use saru\core\player\CustomPlayer;

/**
 * Base class for all minigames.
 *
 * Extend this, implement the lifecycle hooks, and register
 * with {@link GameManager}.
 */
abstract class Game {

	private(set) GameState $state = GameState::WAITING;
	private(set) ?MinestrateServer $server = null;

	/** @var array<string, CustomPlayer> players in this game */
	private array $players = [];

	/**
	 * Human-readable game type key (e.g. "bedwars", "skywars").
	 */
	abstract public function getType() : string;

	/**
	 * Friendly name shown in menus.
	 */
	abstract public function getDisplayName() : string;

	/**
	 * Minimum players required to start.
	 */
	abstract public function getMinPlayers() : int;

	/**
	 * Maximum players.
	 */
	abstract public function getMaxPlayers() : int;

	/**
	 * Template name on Minestrate to use when creating the server.
	 */
	abstract public function getTemplate() : string;


	/** Called when the Minestrate server is provisioned. */
	public function onServerReady(MinestrateServer $server) : void {
		$this->server = $server;
		if ($this->state === GameState::WAITING) {
			$this->state = GameState::STARTING;
		}
	}

	/** Called every server tick while the game is alive. */
	public function tick() : void {}

	/**
	 * Called when the game enters the RUNNING state
	 * (enough players, countdown finished, etc.).
	 */
	public function onStart() : void {
		$this->state = GameState::RUNNING;
	}

	/** Called when the game is shutting down. */
	public function onStop() : void {
		$this->state = GameState::STOPPED;
	}


	public function addPlayer(CustomPlayer $player) : void {
		$this->players[$player->getUUID()] = $player;
	}

	public function removePlayer(CustomPlayer $player) : void {
		unset($this->players[$player->getUUID()]);
	}

	/** @return array<string, CustomPlayer> */
	public function getPlayers() : array {
		return $this->players;
	}

	public function getPlayerCount() : int {
		return count($this->players);
	}

	public function canStart() : bool {
		return $this->getPlayerCount() >= $this->getMinPlayers()
			&& $this->state === GameState::STARTING
			&& $this->server !== null;
	}


	/**
	 * Build the server-creation options for Minestrate.
	 */
	public function buildServerOptions() : CreateServerOptions {
		return new CreateServerOptions(
			template: $this->getTemplate(),
			maxPlayers: $this->getMaxPlayers(),
		);
	}

	/**
	 * The Minestrate server ID, if provisioned.
	 */
	public function getServerId() : ?string {
		return $this->server?->id;
	}
}
