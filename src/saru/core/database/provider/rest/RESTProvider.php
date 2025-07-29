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

namespace saru\core\database\provider\rest;

use CurlHandle;
use saru\core\database\provider\Provider;

class RESTProvider extends Provider {

	private ?CurlHandle $connection = null;

	public function __construct(
		private readonly string $host,
		private readonly string $apiKey,
		private readonly int $port = 80,
	) {
		parent::__construct();
		$this->connection = curl_init();
		curl_setopt($this->connection, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($this->connection, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Bearer ' . $this->apiKey
		]);
	}

	public function getConnectionState() : bool {
		return $this->connection !== null;
	}

	public function execute(string $query, array $parameters = [], string $method = 'POST') : mixed {
		$url = $this->host . ':' . $this->port . $query;

		curl_setopt($this->connection, CURLOPT_URL, $url);

		if (strtoupper($method) === 'GET') {
			curl_setopt($this->connection, CURLOPT_HTTPGET, true);
			if (!empty($parameters)) {
				$url .= '?' . http_build_query($parameters);
				curl_setopt($this->connection, CURLOPT_URL, $url);
			}
		} else {
			curl_setopt($this->connection, CURLOPT_CUSTOMREQUEST, strtoupper($method));
			curl_setopt($this->connection, CURLOPT_POSTFIELDS, json_encode($parameters));
		}

		$response = curl_exec($this->connection);
		if (curl_errno($this->connection)) {
			throw new \RuntimeException('cURL error: ' . curl_error($this->connection));
		}

		return json_decode($response, true);
	}

	public function reconnect() : bool {
		$this->close();
		$this->connection = curl_init();
		curl_setopt($this->connection, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($this->connection, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Bearer ' . $this->apiKey
		]);
		return $this->connection !== false;
	}

	public function close() : void {
		if ($this->connection !== null) {
			curl_close($this->connection);
		}
	}

	public function __destruct() {
		$this->close();
		$this->connection = null;
	}
}