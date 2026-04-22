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

namespace saru\core\database\provider\redis;

use Redis;
use saru\core\database\provider\Provider;
use function method_exists;

class RedisProvider extends Provider {

	private ?Redis $connection = null;

	public function __construct(
		private readonly string $host,
		private readonly int    $port = 6379,
	) {
		parent::__construct();
		$this->connection = new Redis();
		$this->connection->connect($this->host, $this->port);
	}

	public function getConnectionState() : bool {
		return $this->connection->ping();
	}

	public function execute(string $query, array $parameters = []) : mixed {
		if (!$this->connection) {
			throw new \RuntimeException('Redis connection is not established');
		}

		if (method_exists($this->connection, $query)) {
			return $this->connection->$query(...$parameters);
		} else {
			throw new \RuntimeException('Method ' . $query . ' does not exist in Redis class');
		}
	}

	public function reconnect() : bool {
		$this->close();
		$this->connection = new Redis();
		return $this->connection->connect($this->host, $this->port);
	}

	public function close() : void {
		$this->connection?->close();
	}

	public function __destruct() {
		$this->close();
		$this->connection = null;
	}
}
