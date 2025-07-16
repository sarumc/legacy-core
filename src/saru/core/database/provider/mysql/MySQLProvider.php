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

use http\Exception\InvalidArgumentException;
use http\Exception\RuntimeException;

use saru\core\database\provider\Provider;
use saru\core\database\QueryManager;
use saru\core\utils\Promise;

use mysqli;
use mysqli_stmt;
use function mysqli_report;
use const MYSQLI_REPORT_ERROR;
use const MYSQLI_REPORT_STRICT;

final class MySQLProvider extends Provider {

	private ?mysqli $connection = null;
	private array $cache;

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

	public static function prepareNamedQuery(string $query, array $params): array
	{
		$paramValues = [];
		$processedQuery = preg_replace_callback(
			'/:(\w+)/',
			function ($matches) use ($params, &$paramValues) {
				$key = $matches[1];
				if (!array_key_exists($key, $params)) {
					throw new InvalidArgumentException("Missing parameter '$key'");
				}

				$paramValues[] = $params[$key];
				return '?';
			},
			$query
		);

		return [$processedQuery, $paramValues];
	}

	public function execute(string $query, array $parameters = []): Promise
	{
		[$preparedQuery, $paramValues] = self::prepareNamedQuery($query, $parameters);

		return new Promise(function ($resolve, $reject) use ($preparedQuery, $paramValues) {
			try {
				$stmt = $this->connection->prepare($preparedQuery);
				if ($stmt === false) {
					throw new RuntimeException('Failed to prepare statement: ' . $this->connection->error);
				}

				try {
					if (!empty($paramValues)) {
						$this->bindParameters($stmt, $paramValues);
					}

					if (!$stmt->execute()) {
						throw new RuntimeException('Failed to execute statement: ' . $stmt->error);
					}

					$result = $stmt->get_result();
					if ($result === false) {
						$resolve([]);
						return;
					}

					$data = $result->fetch_all(MYSQLI_ASSOC);
					$resolve($data);
				} finally {
					$stmt->close();
				}
			} catch (\Throwable $e) {
				error_log(sprintf(
					"Database query error: %s for query: %s",
					$e->getMessage(),
					$preparedQuery,
				));
				$reject($e);
			}
		});
	}

	private function bindParameters(mysqli_stmt $stmt, array $params): void
	{
		if (empty($params)) return;

		$types = '';
		foreach ($params as $param) {
			$types .= $this->getParameterType($param);
		}

		$stmt->bind_param($types, ...$params);
	}

	private function getParameterType($param): string
	{
		return match (true) {
			is_int($param) => 'i',
			is_float($param) => 'd',
			is_string($param), is_null($param) => 's', // NULL values are bound as strings
			default => throw new InvalidArgumentException(
				'Unsupported parameter type: ' . gettype($param)
			)
		};
	}

	public function executeCached(string $cacheKey, string $queryName, array $params, callable $transform): void {
		$this->execute(QueryManager::get($queryName), $params)->then(function ($result) use ($cacheKey, $transform) {
			$this->cache[$cacheKey] = $transform($result);

		})->catch(function ($e) use ($cacheKey) {
			var_dump("Query failed for $cacheKey:", $e);
			$this->cache[$cacheKey] = null;
		});
	}

	public function getCached(string $cacheKey) {
		return $this->cache[$cacheKey] ?? null;
	}

	public function close() : bool {
		return $this->connection?->close();
	}

	public function __destruct() {
		$this->close();
		$this->connection = null;
	}
}
