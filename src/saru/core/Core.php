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
use saru\core\command\CommandLoader;
use saru\core\database\Database;
use saru\core\database\provider\IProvider;
use saru\core\database\provider\rest\RESTProvider;
use function basename;
use function file_get_contents;
use function glob;
use function is_array;
use function is_dir;
use function json_decode;
use function json_last_error;
use const JSON_ERROR_NONE;

class Core extends PluginBase {
	use SingletonTrait;

	public array $translations = [];
	public array $availableLanguages = [];

	private ?IProvider $provider;
	private ?IProvider $orchestrator;

	public function onLoad() : void {
		self::setInstance($this);
	}

	public function onEnable() : void {
		$this->initProviders();
		$this->loadTranslations();

		CommandLoader::loadCommands($this);
		$this->getServer()->getPluginManager()->registerEvents(new EventListener(), $this);
	}

	private function initProviders() : void {
		$this->saveDefaultConfig();

		try {
			$database = new Database();
			$this->provider = $database->init($this->getConfig());
		} catch (\Exception $e) {
			$this->getLogger()->error($e->getMessage());
		}

		try {
			$this->orchestrator = new RESTProvider("127.0.0.01", "", 8080);
		} catch (\Exception $e) {
			$this->getLogger()->error($e->getMessage());
		}
	}

	public function getProvider() : ?IProvider {
		return $this->provider;
	}

	public function getOrchestrator() : ?IProvider {
		return $this->orchestrator;
	}

	private function loadTranslations() : void {
		$directoryPath = __DIR__ . "/../../../resources/lang/";
		$this->translations = [];
		$this->availableLanguages = [];

		if (is_dir($directoryPath)) {
			$files = glob($directoryPath . "*.json");
			foreach ($files as $file) {
				$lang = basename($file, ".json");
				$this->availableLanguages[$lang] = [$lang];

				$content = file_get_contents($file);
				$parsed = json_decode($content, true);

				if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
					$this->translations[$lang] = [];
					continue;
				}

				$this->translations[$lang] = $parsed;
			}
		}
	}

	public function getTranslations() : array {
		return $this->translations;
	}
}
