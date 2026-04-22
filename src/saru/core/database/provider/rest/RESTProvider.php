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
use saru\core\database\Promise;
use saru\core\database\provider\Provider;
use function curl_error;
use function curl_exec;
use function curl_getinfo;
use function curl_init;
use function curl_setopt;
use function curl_setopt_array;
use function http_build_query;
use function is_array;
use function json_decode;
use function json_encode;
use function json_last_error;
use function json_last_error_msg;
use function ltrim;
use function strtoupper;
use const CURLINFO_HTTP_CODE;
use const CURLOPT_CONNECTTIMEOUT;
use const CURLOPT_CUSTOMREQUEST;
use const CURLOPT_FOLLOWLOCATION;
use const CURLOPT_HTTPGET;
use const CURLOPT_HTTPHEADER;
use const CURLOPT_MAXREDIRS;
use const CURLOPT_POST;
use const CURLOPT_POSTFIELDS;
use const CURLOPT_RETURNTRANSFER;
use const CURLOPT_SSL_VERIFYHOST;
use const CURLOPT_SSL_VERIFYPEER;
use const CURLOPT_TIMEOUT;
use const CURLOPT_URL;
use const CURLOPT_USERAGENT;
use const JSON_ERROR_NONE;

class RESTProvider extends Provider {

	private ?CurlHandle $connection = null;

	public function __construct(
		private readonly string $host,
		private readonly string $apiKey,
		private readonly int $port = 80,
		private readonly int $timeout = 30,
		private readonly bool $useHttps = false
	) {
		parent::__construct();
		$this->initConnection();
	}

	private function initConnection() : void {
		$this->connection = curl_init();
		if ($this->connection === false) {
			throw new \RuntimeException('Failed to initialize cURL');
		}

		curl_setopt_array($this->connection, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => $this->timeout,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_MAXREDIRS => 3,
			CURLOPT_SSL_VERIFYPEER => $this->useHttps,
			CURLOPT_SSL_VERIFYHOST => $this->useHttps ? 2 : 0,
			CURLOPT_USERAGENT => 'SaruCore/1.0 REST Provider',
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $this->apiKey,
				'Accept: application/json'
			]
		]);
	}

	public function getConnectionState() : bool {
		return $this->connection !== null;
	}

	public function execute(string $query, array $parameters = [], string $method = 'POST') : Promise {
		return new Promise(function (callable $resolve, callable $reject) use ($query, $parameters, $method) {
			try {
				$result = $this->executeSync($query, $parameters, $method);
				$resolve($result);
			} catch (\Throwable $e) {
				$reject($e);
			}
		});
	}

	public function executeSync(string $endpoint, array $parameters = [], string $method = 'POST') : mixed {
		if (!$this->getConnectionState()) {
			throw new \RuntimeException('REST provider connection not available');
		}

		$url = $this->buildUrl($endpoint);
		$method = strtoupper($method);

		// Create a new cURL handle for this request to avoid conflicts
		$ch = curl_init();
		if ($ch === false) {
			throw new \RuntimeException('Failed to create cURL handle');
		}

		$this->configureCurlHandle($ch, $url, $parameters, $method);

		$response = curl_exec($ch);
		if ($response === false) {
			throw new \RuntimeException('cURL error: ' . curl_error($ch));
		}

		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$this->validateHttpResponse($httpCode, $response, $endpoint);

		return $this->parseResponse($response);
	}

	private function buildUrl(string $endpoint) : string {
		$protocol = $this->useHttps ? 'https' : 'http';
		$endpoint = ltrim($endpoint, '/');
		return "{$protocol}://{$this->host}:{$this->port}/{$endpoint}";
	}

	private function configureCurlHandle(CurlHandle $ch, string $url, array $parameters, string $method) : void {
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => $this->timeout,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_MAXREDIRS => 3,
			CURLOPT_SSL_VERIFYPEER => $this->useHttps,
			CURLOPT_SSL_VERIFYHOST => $this->useHttps ? 2 : 0,
			CURLOPT_USERAGENT => 'SaruCore/1.0 REST Provider',
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $this->apiKey,
				'Accept: application/json'
			]
		]);

		switch ($method) {
			case 'GET':
				if (!empty($parameters)) {
					$url .= '?' . http_build_query($parameters);
				}
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_HTTPGET, true);
				break;

			case 'POST':
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_POST, true);
				if (!empty($parameters)) {
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($parameters));
				}
				break;

			case 'PUT':
			case 'PATCH':
			case 'DELETE':
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
				if (!empty($parameters)) {
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($parameters));
				}
				break;

			default:
				throw new \InvalidArgumentException("Unsupported HTTP method: {$method}");
		}
	}

	private function validateHttpResponse(int $httpCode, string $response, string $endpoint) : void {
		if ($httpCode >= 400) {
			$errorMessage = "HTTP {$httpCode} error for endpoint '{$endpoint}'";

			$decoded = json_decode($response, true);
			if (is_array($decoded) && isset($decoded['error'])) {
				$errorMessage .= ": " . $decoded['error'];
			} elseif (is_array($decoded) && isset($decoded['message'])) {
				$errorMessage .= ": " . $decoded['message'];
			}

			throw new \RuntimeException($errorMessage);
		}
	}

	private function parseResponse(string $response) : mixed {
		if (empty($response)) {
			return null;
		}

		$decoded = json_decode($response, true);
		if (json_last_error() !== JSON_ERROR_NONE) {
			throw new \RuntimeException('Invalid JSON response: ' . json_last_error_msg());
		}

		return $decoded;
	}

	public function reconnect() : bool {
		$this->close();
		try {
			$this->initConnection();
			return $this->getConnectionState();
		} catch (\Throwable) {
			return false;
		}
	}

	public function close() : void {
		if ($this->connection !== null) {
			$this->connection = null;
		}
	}

	public function __destruct() {
		$this->close();
	}
}
