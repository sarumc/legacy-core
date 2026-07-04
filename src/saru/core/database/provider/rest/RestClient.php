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

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\ResponseInterface;
use saru\core\database\provider\rest\exception\RestConnectionException;
use saru\core\database\provider\rest\exception\RestException;
use saru\core\database\provider\rest\exception\RestServerException;

use function is_array;
use function json_decode;
use function ltrim;
use function rtrim;
use function sprintf;

use const JSON_THROW_ON_ERROR;

/**
 * HTTP client for the SaruMC REST API.
 *
 * Patterned after Minestrate\MinestrateClient — uses Guzzle,
 * X-API-Key auth, returns decoded JSON arrays.
 *
 * Lives inside the provider namespace because the REST provider
 * is the only consumer; no other subsystem talks HTTP directly.
 */
final class RestClient
{
    private Client $httpClient;

    /**
     * @param string $baseUrl  e.g. "http://213.32.19.170:8080"
     * @param string $apiKey   X-API-Key value
     * @param float  $timeout  Request timeout in seconds
     */
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey,
        float $timeout = 30.0,
        ?Client $httpClient = null,
    ) {
        $this->httpClient = $httpClient ?? new Client([
            'base_uri'    => rtrim($this->baseUrl, '/') . '/',
            'timeout'     => $timeout,
            'http_errors' => false,
        ]);
    }

    /**
     * Send a GET request.
     *
     * @param string               $endpoint  e.g. "players"
     * @param array<string, mixed> $query     Query-string parameters
     * @return array<string, mixed>
     * @throws RestException
     */
    public function get(string $endpoint, array $query = []): array
    {
        $options = [];
        if (!empty($query)) {
            $options[RequestOptions::QUERY] = $query;
        }
        return $this->request('GET', $endpoint, $options);
    }

    /**
     * Send a POST request.
     *
     * @param string               $endpoint
     * @param array<string, mixed> $body      JSON body
     * @return array<string, mixed>
     * @throws RestException
     */
    public function post(string $endpoint, array $body = []): array
    {
        $options = [];
        if (!empty($body)) {
            $options[RequestOptions::JSON] = $body;
        }
        return $this->request('POST', $endpoint, $options);
    }

    /**
     * Send a PUT request.
     *
     * @param string               $endpoint
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     * @throws RestException
     */
    public function put(string $endpoint, array $body = []): array
    {
        $options = [];
        if (!empty($body)) {
            $options[RequestOptions::JSON] = $body;
        }
        return $this->request('PUT', $endpoint, $options);
    }

    /**
     * Send a PATCH request.
     *
     * @param string               $endpoint
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     * @throws RestException
     */
    public function patch(string $endpoint, array $body = []): array
    {
        $options = [];
        if (!empty($body)) {
            $options[RequestOptions::JSON] = $body;
        }
        return $this->request('PATCH', $endpoint, $options);
    }

    /**
     * Send a DELETE request.
     *
     * @param string               $endpoint
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     * @throws RestException
     */
    public function delete(string $endpoint, array $query = []): array
    {
        $options = [];
        if (!empty($query)) {
            $options[RequestOptions::QUERY] = $query;
        }
        return $this->request('DELETE', $endpoint, $options);
    }

    /**
     * Low-level request — returns the raw ResponseInterface.
     *
     * Automatically prepends /api/v1/ and injects X-API-Key.
     *
     * @param string               $method   HTTP method
     * @param string               $endpoint API endpoint (without leading slash)
     * @param array<string, mixed> $options  Guzzle request options
     * @return ResponseInterface
     * @throws RestException
     */
    public function send(string $method, string $endpoint, array $options = []): ResponseInterface
    {
        $path = 'api/v1/' . ltrim($endpoint, '/');

        if (!isset($options[RequestOptions::HEADERS])) {
            $options[RequestOptions::HEADERS] = [];
        }
        /** @var array<string, string> $headers */
        $headers = &$options[RequestOptions::HEADERS];
        $headers['X-API-Key'] = $this->apiKey;
        $headers['Accept']    = 'application/json';

        try {
            return $this->httpClient->request($method, $path, $options);
        } catch (GuzzleException $e) {
            throw new RestConnectionException(
                sprintf('REST API connection failed: %s', $e->getMessage()),
                (int) $e->getCode(),
                $e,
            );
        }
    }

    /**
     * Send a request and decode the JSON response.
     *
     * @param string               $method
     * @param string               $endpoint
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     * @throws RestException
     */
    public function request(string $method, string $endpoint, array $options = []): array
    {
        $response = $this->send($method, $endpoint, $options);
        return $this->decodeResponse($response);
    }

    /**
     * Decode a ResponseInterface body into an associative array.
     *
     * @return array<string, mixed>
     * @throws RestException
     */
    private function decodeResponse(ResponseInterface $response): array
    {
        $statusCode = $response->getStatusCode();
        $body       = (string) $response->getBody();

        if ($statusCode >= 200 && $statusCode < 300) {
            if ($body === '') {
                return [];
            }
            /** @var array<string, mixed> */
            return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        }

        $errorMsg = sprintf('REST API error HTTP %d', $statusCode);
        if ($body !== '') {
            $decoded = json_decode($body, true);
            if (is_array($decoded)) {
                $apiMsg = $decoded['error'] ?? $decoded['message'] ?? null;
                if ($apiMsg !== null) {
                    $errorMsg .= ': ' . $apiMsg;
                }
            }
        }

        if ($statusCode >= 500) {
            throw new RestServerException($errorMsg, $statusCode);
        }
        throw new RestException($errorMsg, $statusCode);
    }

    /**
     * Ping the API health endpoint.
     *
     * @return bool true if the API is reachable
     */
    public function isOnline(): bool
    {
        try {
            $this->get('health');
            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
