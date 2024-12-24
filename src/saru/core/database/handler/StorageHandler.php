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

namespace saru\core\database\handler;

use saru\core\database\DataStorage;
use saru\core\database\provider\IProvider;
use vennv\vapm\Async;
use vennv\vapm\FiberManager;

trait StorageHandler {

	/** @var DataStorage[] $storages */
	private static array $storages = [];

	public static function getStorage(string $name) : ?DataStorage {
		return self::$storages[$name] ?? null;
	}

	public static function createStorage(string $name, IProvider $provider, mixed $hashData = false) : DataStorage {
		if(isset(self::$storages[$name])) throw new \Exception("Storage $name already exists");
		$storage = new DataStorage($name, $provider, $hashData);

		self::$storages[$name] = $storage;
		return self::$storages[$name];
	}

	public static function removeStorage(string $name) : void {
		if (isset(self::$storages[$name])) {
			unset(self::$storages[$name]);
		}
	}

	public static function getStorages() : array {
		return self::$storages;
	}

	public static function clearStorages() : void {
		self::$storages = [];
	}

	public static function saveAll() : void {
		foreach (self::$storages as $storage) {
			$storage->save();
		}
	}

	public static function saveAllAsync() : Async {
		return new Async(function () : void {
			foreach (self::$storages as $storage) {
				$storage->save();
				FiberManager::wait();
			}
		});
	}
}
