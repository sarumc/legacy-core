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

namespace saru\core\task;

use pocketmine\plugin\PluginBase;
use pocketmine\scheduler\Task;
use saru\core\Core;
use saru\core\database\handler\DataStorageTrait;
use vennv\vapm\Async;

/**
 * Represents a scheduled server tick task. The task handles periodic operations related to a plugin and its data storage.
 *
 * The task utilizes an asynchronous promise to manage time-sensitive data storage operations. It dynamically identifies
 * whether the plugin or the data storage object uses a specific trait and acts accordingly to safely persist data.
 */
final class ServerTickTask extends Task {

	private ?Async $promise = null;

	public function __construct(
		private readonly Core $plugin,
		private readonly object $dataStorage
	) {}

	public function onRun() : void {
		if ($this->promise === null) {
			$reflection = new \ReflectionClass($this->plugin);
			$traitsCore = $reflection->getTraits();

			$reflection = new \ReflectionClass($this->dataStorage);
			$traitsDataStorage = $reflection->getTraits();

			$plugin = null;
			if (isset($traitsCore[DataStorageTrait::class])) {
				$plugin = $this->plugin;

			} elseif (isset($traitsDataStorage[DataStorageTrait::class])) {
				$plugin = $this->dataStorage;
			}

			if ($plugin === null) return;
			$this->promise = new Async(function () use ($plugin) : void {
				/** @var DataStorageTrait|PluginBase $plugin */
				Async::await($plugin::saveAllAsync());
				$this->promise = null;
			});
		}
	}

	public function getPromise() : ?Async {
		return $this->promise;
	}

	public function getPlugin() : Core {
		return $this->plugin;
	}

	public function getDataStorage() : object {
		return $this->dataStorage;
	}
}
