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

namespace saru\core;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use RuntimeException;
use saru\core\command\CommandLoader;
use saru\core\database\RestApi;
use saru\core\database\RestApiClient;
use saru\core\events\PlayerListener;
use saru\core\events\ProjectileListener;
use saru\core\games\GameManager;
use saru\core\network\NetworkListener;
use saru\core\orchestrator\ClientInterface as MinestrateClient;
use saru\core\orchestrator\MinestrateClient as MinestrateClientImpl;
use saru\core\translation\TranslationManager;
use function implode;

final class Core extends PluginBase
{
	use SingletonTrait;

	private ?RestApi $api = null;
	private ?MinestrateClient $orchestrator = null;

	public function onLoad() : void
	{
		// Load Composer autoloader for plugin dependencies (Guzzle, etc.)
		$vendorAutoload = __DIR__ . '/../../../vendor/autoload.php';
		if (file_exists($vendorAutoload)) {
			require_once $vendorAutoload;
		}

		self::setInstance($this);
	}

	public function onEnable() : void
	{
		$this->saveDefaultConfig();

		$resPath = __DIR__ . '/../../../resources/';

		try {
			$this->initProvider();
			$this->getLogger()->info('[Provider] REST provider initialized');
		} catch (\Exception $e) {
			$this->getLogger()->error('[Provider] ' . $e->getMessage());
		}

		try {
			if ($this->initOrchestrator()) {
				$this->getLogger()->info('[Orchestrator] Orchestrator connection established');
			} else {
				$this->getLogger()->info('[Orchestrator] No orchestrator configured — skipping');
			}
		} catch (\Exception $e) {
			$this->getLogger()->warning('[Orchestrator] ' . $e->getMessage());
		}

		TranslationManager::load($resPath . 'lang/');
		$this->getLogger()->info('[Lang] Loaded: ' . implode(', ', TranslationManager::availableLanguages()));

		GameManager::getInstance();

		CommandLoader::loadCommands($this);

		$pm = $this->getServer()->getPluginManager();
		$pm->registerEvents(new PlayerListener(), $this);
		$pm->registerEvents(new ProjectileListener(), $this);
		$pm->registerEvents(new NetworkListener($this), $this);
	}

	// -- Service accessors -------------------------------------------------

	public function getApi() : ?RestApi
	{
		return $this->api;
	}

	/** @internal For testing — inject a mock API. */
	public function setApi(?RestApi $api) : void
	{
		$this->api = $api;
	}

	public function getOrchestrator() : ?MinestrateClient
	{
		return $this->orchestrator;
	}

	/** @internal For testing — inject a mock orchestrator. */
	public function setOrchestrator(?MinestrateClient $orchestrator) : void
	{
		$this->orchestrator = $orchestrator;
	}

	// -- Initializers ------------------------------------------------------

	/** @throws RuntimeException */
	private function initProvider() : void
	{
		$config = $this->getConfig();
		$host = (string) $config->getNested('database.rest.host');
		$apiKey = (string) $config->getNested('database.rest.api_key');
		$port = (int) $config->getNested('database.rest.port', 8080);

		if ($host === '') {
			throw new RuntimeException('REST API host not configured (database.rest.host)');
		}

		$api = new RestApiClient($host, $apiKey, $port);

		if (!$api->isOnline()) {
			throw new RuntimeException("REST API unreachable: {$host}:{$port}");
		}

		$this->api = $api;
	}

	private function initOrchestrator() : bool
	{
		$config = $this->getConfig();
		$host = (string) $config->getNested('minestrate.host', '');
		$token = (string) $config->getNested('minestrate.token', '');

		if ($host === '' || $token === '') {
			return false;
		}

		$this->orchestrator = new MinestrateClientImpl($host, $token);
		return true;
	}
}
