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

use pocketmine\utils\SingletonTrait;
use saru\core\Core;
use saru\core\orchestrator\ClientInterface as MinestrateClient;
use saru\core\orchestrator\exceptions\MinestrateException;
use saru\core\orchestrator\models\Server as MinestrateServer;

/**
 * Central game orchestrator — manages minigame lifecycles
 * on top of the Minestrate server-provisioning API.
 *
 * Usage:
 *   $game = new MyBedWarsGame($map);
 *   GameManager::getInstance()->launch($game);
 *   // … players join naturally via events …
 *   // GameManager ticks every server tick.
 */
final class GameManager
{
	use SingletonTrait;

	/** @var array<string, Game> gameId → Game */
	private array $games = [];

	private ?MinestrateClient $orchestrator;

	public function __construct()
	{
		$this->orchestrator = Core::getInstance()->getOrchestrator();
	}

	/**
	 * Provision a Minestrate server and register the game.
	 *
	 * The game's state goes WAITING → STARTING once the
	 * server is ready.
	 *
	 * @throws MinestrateException
	 */
	public function launch(Game $game) : MinestrateServer
	{
		if ($this->orchestrator === null) {
			throw new \RuntimeException('Minestrate orchestrator not configured');
		}

		$server = $this->orchestrator->createServer($game->buildServerOptions());

		try {
			$game->onServerReady($server);
		} catch (\Throwable $e) {
			// Rollback: delete the provisioned server
			try {
				$this->orchestrator->deleteServer($server->id);
			} catch (MinestrateException) {
				// Best-effort cleanup
			}
			throw $e;
		}

		$this->games[$server->id] = $game;
		return $server;
	}

	/**
	 * Stop a game and tear down its Minestrate server.
	 */
	public function stop(string $serverId) : void
	{
		$game = $this->games[$serverId] ?? null;
		if ($game === null) {
			return;
		}

		unset($this->games[$serverId]);

		try {
			$game->onStop();
		} catch (\Throwable $e) { Core::getInstance()->getLogger()->warning("[GameManager] onStop threw: " . $e->getMessage());
			// Game cleanup threw — still try to release the server
		}

		if ($this->orchestrator !== null) {
			try {
				$this->orchestrator->deleteServer($serverId);
			} catch (MinestrateException) {
				// Server already gone — fine
			}
		}
	}

	/**
	 * Get a game by its Minestrate server ID.
	 */
	public function get(string $serverId) : ?Game
	{
		return $this->games[$serverId] ?? null;
	}

	/** @return array<string, Game> */
	public function all() : array
	{
		return $this->games;
	}

	/**
	 * Send a heartbeat for every active game server.
	 *
	 * Call this on a regular interval (e.g. every 30 seconds).
	 */
	public function heartbeat() : void
	{
		if ($this->orchestrator === null) {
			return;
		}
		foreach ($this->games as $serverId => $game) {
			if ($game->state->isAlive()) {
				try {
					$this->orchestrator->recordHeartbeat($serverId);
				} catch (MinestrateException) {
					// Server may have been deleted externally
				}
			}
		}
	}

	/**
	 * Tick every active game — call from a PocketMine scheduler.
	 */
	public function tick() : void
	{
		foreach ($this->games as $game) {
			if (!$game->state->isAlive()) {
				continue;
			}

			try {
				// Auto-start when ready
				if ($game->canStart()) {
					$game->onStart();
				}
				$game->tick();
			} catch (\Throwable $e) { Core::getInstance()->getLogger()->warning("[GameManager] tick threw: " . $e->getMessage());
				// Faulty game must not crash the scheduler — skip it this tick
			}
		}

		// Clean up stopped games whose servers are already gone
		$this->prune();
	}

	/** Remove terminal games and release orchestrator servers. */
	private function prune() : void
	{
		foreach ($this->games as $id => $game) {
			if ($game->state->isTerminal()) {
				$this->stop($id);
			}
		}
	}
}
