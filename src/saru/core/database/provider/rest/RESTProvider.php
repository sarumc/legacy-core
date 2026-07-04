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

use saru\core\database\provider\rest\exception\RestException;
use saru\core\database\provider\Provider;

use function array_key_exists;
use function is_array;
use function preg_replace_callback;
use function sprintf;

/**
 * REST API provider — translates named PocketMine queries into
 * HTTP calls against the SaruMC REST API (Go / chi router).
 *
 * Uses {@link RestClient} (Guzzle-based, X-API-Key auth).
 *
 * ## Atomicity
 *
 * - Banana / host changes use `POST /players/{id}/delta`
 *   (atomic `UPDATE SET banana = banana + ?` in SQL).
 * - Sanction deactivation uses dedicated endpoints
 *   (`POST /players/{id}/bans/deactivate`) instead of
 *   read-modify-write.
 * - Sanction checks use `GET /bans?player_id=X&active=true`
 *   (server-side active filter).
 */
final class RESTProvider extends Provider
{
    /**
     * Named-query → [HTTP method, endpoint pattern].
     *
     * `:param` placeholders in the endpoint are substituted
     * from query parameters.  Remaining params go to JSON body
     * (POST/PUT/PATCH) or query string (GET/DELETE).
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const QUERY_MAP = [
        'player.check'               => ['GET',  'players'],
        'player.offline'             => ['GET',  'players'],
        'player.select.staffs'       => ['GET',  'players'],
        'player.select.id'           => ['GET',  'players'],
        'player.select.summary'      => ['GET',  'players/:player_id/summary'],

        'player.create.simple'       => ['POST', 'players'],
        'player.create.stats'        => ['PUT',  'players/:player_id/stats'],
        'player.create.link'         => ['PUT',  'players/:player_id/link'],

        'player.lang.update'         => ['PUT',  'players/:player_id'],
        'player.lang.select'         => ['GET',  'players/:player_id'],
        'player.role.update'         => ['PUT',  'players/:player_id'],
        'player.role.select'         => ['GET',  'players/:player_id'],
        'player.last_login.update'   => ['PUT',  'players/:player_id'],
        'player.bananas.select'      => ['GET',  'players/:player_id'],

        'player.bananas.increase'    => ['POST', 'players/:player_id/delta'],
        'player.bananas.decrease'    => ['POST', 'players/:player_id/delta'],
        'player.host.add'            => ['POST', 'players/:player_id/delta'],
        'player.host.use'            => ['POST', 'players/:player_id/delta'],

        'sanction.warn.resume'       => ['GET',  'players/:player_id/warns'],
        'sanction.report.resume'     => ['GET',  'players/:player_id/reports'],
        'sanction.ban.resume'        => ['GET',  'players/:player_id/bans'],
        'sanction.mute.resume'       => ['GET',  'players/:player_id/mutes'],

        'sanction.ban.check'         => ['GET',  'bans'],
        'sanction.mute.check'        => ['GET',  'mutes'],

        'sanction.warn.apply'        => ['POST', 'warns'],
        'sanction.report.apply'      => ['POST', 'reports'],
        'sanction.ban.apply'         => ['POST', 'bans'],
        'sanction.mute.apply'        => ['POST', 'mutes'],

        'sanction.ban.remove'        => ['POST', 'players/:player_id/bans/deactivate'],
        'sanction.mute.remove'       => ['POST', 'players/:player_id/mutes/deactivate'],

        'player.friend.select'         => ['GET',  'players/:player_id/friends'],
        'player.friend.request.select' => ['GET',  'players/:player_id/friend-requests'],
        'player.friend.request.send'   => ['POST', 'friend-requests'],
        'player.friend.request.deny'   => ['POST', 'friend-requests/:sender_id/:receiver_id/decline'],
        'player.friend.request.accept' => ['POST', 'friend-requests/:sender_id/:receiver_id/accept'],
        'player.friend.remove'           => ['DELETE', 'friendships/:player_id/:friend_id'],

        'player.settings.list'    => ['GET',    'players/:player_id/settings'],
        'player.settings.set'     => ['PUT',    'players/:player_id/settings/:key'],
        'player.settings.delete'  => ['DELETE', 'players/:player_id/settings/:key'],

        'player.select.topbanana' => ['GET',  'players'],
        'player.kit.cooldown'     => ['GET',  'players/:player_id/settings'],
    ];

    private RestClient $client;

    public function __construct(
        string $host,
        string $apiKey,
        int    $port = 80,
        float  $timeout = 30.0,
        bool   $useHttps = false,
        ?RestClient $client = null,
    ) {
        parent::__construct();

        if ($client !== null) {
            $this->client = $client;
        } else {
            $protocol = $useHttps ? 'https' : 'http';
            $baseUrl  = sprintf('%s://%s:%d', $protocol, $host, $port);
            $this->client = new RestClient($baseUrl, $apiKey, $timeout);
        }
    }

    public function getConnectionState(): bool
    {
        return $this->client->isOnline();
    }

    //  IProvider implementation

    public function executeSelect(string $query, array $parameters = []): array
    {
        $result = $this->dispatch($query, $parameters);

        // Paginated: {data: [...], ...}
        if (is_array($result) && array_key_exists('data', $result) && is_array($result['data'])) {
            return $result['data'];
        }

        // Single object → wrap as one-row result set
        if (is_array($result) && !empty($result) && !isset($result[0])) {
            return [$result];
        }

        return is_array($result) ? $result : [];
    }

    public function executeInsert(string $query, array $parameters = []): array
    {
        $result = $this->dispatch($query, $parameters);

        $id = 0;
        if (is_array($result)) {
            $id = (int) ($result['id'] ?? $result['player_id'] ?? 0);
        }

        return [$id, $id > 0 ? 1 : 0];
    }

    public function executeChange(string $query, array $parameters = []): int
    {
        $result = $this->dispatch($query, $parameters);

        if (is_array($result) && array_key_exists('affected', $result)) {
            return (int) $result['affected'];
        }

        return is_array($result) ? 1 : 0;
    }

    public function executeGeneric(string $query, array $parameters = []): bool
    {
        try {
            $this->dispatch($query, $parameters);
            return true;
        } catch (RestException) {
            return false;
        }
    }

    public function reconnect(): bool
    {
        return $this->getConnectionState();
    }

    public function close(): void
    {
        // Guzzle client lifecycle managed by destructor.
    }

    //  Query dispatch

    /**
     * Dispatch a named query to the REST API.
     *
     * @param string               $query      Named query key
     * @param array<string, mixed> $parameters Bound parameters
     * @return array<string, mixed>
     * @throws RestException|\InvalidArgumentException
     */
    private function dispatch(string $query, array $parameters): array
    {
        if (!isset(self::QUERY_MAP[$query])) {
            throw new \InvalidArgumentException(
                sprintf('Unknown named query "%s" — add it to RESTProvider::QUERY_MAP', $query),
            );
        }

        // Transform params before mapping (e.g. amount → banana_delta)
        $parameters = $this->transformParams($query, $parameters);

        [$method, $pattern] = self::QUERY_MAP[$query];

        // Substitute :param placeholders in the URL
        $endpoint = $this->buildEndpoint($pattern, $parameters);

        // For sanction checks: force active=true query param
        if ($query === 'sanction.ban.check' || $query === 'sanction.mute.check') {
            $parameters['active'] = 'true';
        }

        // GET / DELETE → remaining params go to query string
        // POST / PUT / PATCH → remaining params go to JSON body
        if ($method === 'GET' || $method === 'DELETE') {
            return $this->client->request($method, $endpoint, [
                'query' => $this->cleanParams($parameters),
            ]);
        }

        return $this->client->request($method, $endpoint, [
            'json' => $this->cleanParams($parameters),
        ]);
    }

    //  Helpers

    /**
     * Substitute `:param` placeholders in the endpoint pattern.
     *
     * Matched keys are **removed** from `$parameters`.
     */
    private function buildEndpoint(string $pattern, array &$parameters): string
    {
        return preg_replace_callback(
            '/:([a-zA-Z_]+)/',
            function (array $m) use (&$parameters): string {
                $key = $m[1];
                if (array_key_exists($key, $parameters)) {
                    $value = (string) $parameters[$key];
                    unset($parameters[$key]);
                    return $value;
                }
                return $m[0];
            },
            $pattern,
        );
    }

    /**
     * Remove null/empty values.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    private function cleanParams(array $params): array
    {
        $out = [];
        foreach ($params as $k => $v) {
            if ($v !== null && $v !== '') {
                $out[$k] = $v;
            }
        }
        return $out;
    }

    /**
     * Translate mysql.sql parameter names to REST API field names.
     *
     * All mutations are atomic — banana/host use the delta endpoint,
     * sanctions use deactivate-by-player.
     *
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    private function transformParams(string $query, array $params): array
    {
        return match ($query) {
            'player.bananas.increase' => [
                'banana_delta' => (int) ($params['amount'] ?? 0),
            ] + $params,

            'player.bananas.decrease' => [
                'banana_delta' => -(int) ($params['amount'] ?? 0),
            ] + $params,

            'player.host.add' => [
                'host_delta' => 1,
            ] + $params,

            'player.host.use' => [
                'host_delta' => -1,
            ] + $params,

            default => $params,
        };
    }
}
