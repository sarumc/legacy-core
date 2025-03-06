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

namespace saru\core\database\provider\mysql;

use mysqli;
use saru\core\database\provider\Provider;
use saru\core\utils\Promise;
use saru\core\utils\Utils;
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

	public function getConnectionState() : bool {
		return $this->connection !== null && $this->connection->connect_error === false;
	}

	public function reconnect() : bool {
		$this->close();
		$this->connection = new mysqli($this->host, $this->username, $this->password, $this->databaseName, $this->port);
		return $this->connection->connect_error === false;
	}

    public function execute(string $query, array $parameters = []): Promise
    {
        $query = Utils::buildSQLQueryByParameters($query, $parameters);
        return new Promise(function ($resolve, $reject) use ($query, $parameters) {
            try {
                $stmt = $this->connection->prepare($query);
                if ($stmt === false) {
                    throw new \RuntimeException('Failed to prepare statement: ' . $this->connection->error);
                }

                if (!empty($parameters)) {
                    $types = implode('', array_map(fn($param) => match (true) {
                        is_int($param) => 'i',
                        is_float($param) => 'd',
                        is_string($param) => 's',
                        default => throw new \InvalidArgumentException("Unsupported parameter type")
                    }, $parameters));

                    $stmt->bind_param($types, ...array_values($parameters));
                }

                if (!$stmt->execute()) {
                    throw new \RuntimeException('Failed to execute statement: ' . $stmt->error);
                }

                $result = $stmt->get_result();
                if ($result === false) {
                    throw new \RuntimeException('Failed to get result: ' . $stmt->error);
                }

                $data = $result->fetch_all(MYSQLI_ASSOC);
                $stmt->close();

                $resolve($data);
            } catch (\Throwable $e) {
                error_log("Database query error: " . $e->getMessage());
                $reject($e);
            }
        });
    }

	public function close() : bool {
		return $this->connection?->close();
	}

	public function __destruct() {
		$this->close();
		$this->connection = null;
	}
}
