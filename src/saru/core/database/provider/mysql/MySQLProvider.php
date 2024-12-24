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
use saru\core\database\handler\CachingQueryHandler;
use saru\core\database\provider\Provider;
use saru\core\database\ResultQuery;
use saru\core\utils\DataUtils;
use vennv\vapm\FiberManager;
use vennv\vapm\Promise;
use function count;
use function is_bool;
use function iterator_to_array;
use function microtime;
use function mysqli_poll;
use function mysqli_report;
use function str_repeat;
use const MYSQLI_REPORT_ERROR;
use const MYSQLI_REPORT_STRICT;

final class MySQLProvider extends Provider {

	private ?mysqli $connection = null;
	private bool $isBusy = false;
	private int $queryTimeout = 2;

	public function __construct(
		private readonly string $host,
		private readonly string $username,
		private readonly string $password,
		private readonly string $databaseName,
		private readonly int $port = 3306,
	) {
	  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	  $this->connection = new mysqli($this->host, $this->username, $this->password, $this->databaseName, $this->port);
	}

	public function getHost() : string {
		return $this->host;
	}

	public function getUsername() : string {
		return $this->username;
	}

	public function getDatabaseName() : string {
		return $this->databaseName;
	}

	public function getPort() : int {
		return $this->port;
	}

	public function getProvider() : mysqli {
		return $this->connection;
	}

	public function isBusy() : bool {
		return $this->isBusy;
	}

	public function getQueryTimeout() : int {
		return $this->queryTimeout;
	}

	public function setQueryTimeout(int $queryTimeout) : void {
		$this->queryTimeout = $queryTimeout;
	}

	public function reconnect() : bool {
		$this->connection = new mysqli($this->host, $this->username, $this->password, $this->databaseName, $this->port);
		return $this->connection->connect_error === false;
	}

	// ToDO : refactor using libasynql
	// By using this third party library our request will be efficient asf ;)
	// In addition, we are using promise of vapm libs so no problem about optz
	public function execute(string $query, array $parameters = []) : Promise {
		if (count($parameters) > 0) $query = DataUtils::buildQueryByParameters($query, $parameters);

		return new Promise(function ($resolve, $reject) use ($query) : void {
			$errors = [];
			$rejects = [];

			try {
				if (($cached = CachingQueryHandler::getResultFromCache($query)) !== null) $resolve($cached);
				if ($this->connection === null) $this->reconnect();

				while ($this->isBusy) {
					FiberManager::wait();
				}

				$this->isBusy = true;
				$statement = $this->connection->prepare($query);
				if ($statement === false) {
					throw new \Exception($this->connection->error);
				}

				if (!empty($parameters)) {
					$types = str_repeat('s', count($parameters));
					$statement->bind_param($types, ...$parameters);
				}

				if (!$statement->execute()) {
					throw new \Exception($statement->error);
				}

				$poll = [$this->connection];
				$begin = microtime(true);
				$num = 0;

				while (microtime(true) - $begin <= $this->queryTimeout) {
					$num = (int) mysqli_poll($poll, $errors, $rejects, $this->getQueryTimeout());
					if($num > 0) break;
					FiberManager::wait();
				}

				if ($num === 0) {
					throw new \Exception("Query timed out");
				}

				$result = $statement->get_result();
				if ($result === false) {
					throw new \Exception($this->connection->error);
				}

				$resolve(new ResultQuery(ResultQuery::SUCCESS, "", $errors, $rejects, is_bool($result) ? true : iterator_to_array($result->getIterator())));

			} catch(\Throwable $e) {
				$reject(new ResultQuery(ResultQuery::ERROR, $e->getMessage(), $errors, $rejects, []));

			} finally {
				$this->isBusy = false;
				$this->connection->next_result();
			}
		});
	}

	public function close() : bool {
		return $this->connection->close();
	}

	public function __destruct() {
		$this->close();
	}
}
