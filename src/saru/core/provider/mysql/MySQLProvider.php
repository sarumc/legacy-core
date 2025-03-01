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

namespace saru\core\provider\mysql;

use saru\core\provider\Provider;

use mysqli;
use function mysqli_report;
use const MYSQLI_REPORT_ERROR;
use const MYSQLI_REPORT_STRICT;

final class MySQLProvider extends Provider {

	private ?mysqli $connection = null;

	public function __construct(
		private readonly string $host,
		private readonly string $username,
		private readonly string $password,
		private readonly string $databaseName,
		private readonly int    $port = 3306,
	) {
		parent::__construct();
		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
		$this->connection = new mysqli($this->host, $this->username, $this->password, $this->databaseName, $this->port);
	}

	public function getProvider() : mysqli {
		return $this->connection;
	}

	public function reconnect() : bool {
		$this->close();
		$this->connection = new mysqli($this->host, $this->username, $this->password, $this->databaseName, $this->port);
		return $this->connection->connect_error === false;
	}

	public function execute(string $query, array $parameters = []) : ?Promise {
		 return null;
	}

	public function close() : bool {
		$status = $this->connection?->close();
		$this->connection = null;
		return $status;
	}

	public function __destruct() {
		$this->close();
	}
}
