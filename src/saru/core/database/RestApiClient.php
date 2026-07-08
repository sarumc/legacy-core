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

namespace saru\core\database;

use saru\core\database\exception\RestException;
use function rawurlencode;
use function sprintf;

/**
 * REST API client for the SaruMC Go backend (X-API-Key auth).
 *
 * Every domain method maps 1:1 to a real API endpoint.
 */
final class RestApiClient implements RestApi
{
	private RestClient $client;

	public function __construct(
		string $host,
		string $apiKey,
		int    $port = 80,
		float  $timeout = 30.0,
		bool   $useHttps = false,
		?RestClient $client = null,
	) {
		if ($client !== null) {
			$this->client = $client;
		} else {
			$protocol = $useHttps ? 'https' : 'http';
			$baseUrl = sprintf('%s://%s:%d', $protocol, $host, $port);
			$this->client = new RestClient($baseUrl, $apiKey, $timeout);
		}
	}

	// -- Helpers ------------------------------------------------------------

	/** @param array<string, mixed> $query */
	private function get(string $path, array $query = []) : array
	{
		return $this->client->request('GET', $path, ['query' => $this->clean($query)]);
	}

	/** @param array<string, mixed> $body */
	private function post(string $path, array $body = []) : array
	{
		return $this->client->request('POST', $path, ['json' => $body]);
	}

	/** @param array<string, mixed> $body */
	private function put(string $path, array $body = []) : array
	{
		return $this->client->request('PUT', $path, ['json' => $body]);
	}

	private function del(string $path) : array
	{
		return $this->client->request('DELETE', $path);
	}

	/** @param array<string, mixed> $params */
	private function clean(array $params) : array
	{
		$out = [];
		foreach ($params as $k => $v) {
			if ($v !== null && $v !== '') {
				$out[$k] = $v;
			}
		}
		return $out;
	}

	private function e(string $s) : string
	{
		return rawurlencode($s);
	}

	// -- Health
	// GET /api/v1/health (no auth in spec — RestClient adds X-API-Key anyway)

	public function isOnline() : bool
	{
		try {
			$this->client->request('GET', 'health');
			return true;
		} catch (RestException) {
			return false;
		}
	}

	// -- Players -------------------------------------------------------------
	// GET    /api/v1/players
	// POST   /api/v1/players
	// GET    /api/v1/players/{id}
	// PUT    /api/v1/players/{id}
	// DELETE /api/v1/players/{id}
	// GET    /api/v1/players/{id}/summary
	// POST   /api/v1/players/{id}/delta

	public function findPlayersByUuid(string $uuid) : array
	{
		$result = $this->get('players', ['uuid' => $uuid]);
		return $result['data'] ?? $result;
	}

	public function findPlayersByName(string $name) : array
	{
		$result = $this->get('players', ['name' => $name]);
		return $result['data'] ?? $result;
	}

	public function createPlayer(string $uuid, string $name, string $lang) : array
	{
		$result = $this->post('players', [
			'uuid' => $uuid,
			'name' => $name,
			'lang' => $lang,
		]);
		$id = (int) ($result['id'] ?? $result['player_id'] ?? 0);
		return [$id, $id > 0 ? 1 : 0];
	}

	public function getPlayer(int $playerId) : ?array
	{
		$result = $this->get('players/' . $this->e((string) $playerId));
		return $result === [] ? null : $result;
	}

	public function updatePlayer(int $playerId, array $fields) : void
	{
		$this->put('players/' . $this->e((string) $playerId), $fields);
	}

	public function getPlayerSummary(int $playerId) : ?array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/summary');
		return $result === [] ? null : $result;
	}

	public function getStaffPlayers() : array
	{
		$result = $this->get('players', ['staff' => 'true']);
		return $result['data'] ?? $result;
	}

	// -- Stats
	// GET /api/v1/players/{id}/stats
	// PUT /api/v1/players/{id}/stats

	public function createPlayerStats(int $playerId) : void
	{
		$this->put('players/' . $this->e((string) $playerId) . '/stats');
	}

	// -- Link
	// GET /api/v1/players/{id}/link
	// PUT /api/v1/players/{id}/link

	public function createPlayerLink(int $playerId) : void
	{
		$this->put('players/' . $this->e((string) $playerId) . '/link');
	}

	// -- Language (stored as player field)

	public function getPlayerLang(int $playerId) : ?string
	{
		$result = $this->get('players/' . $this->e((string) $playerId));
		return isset($result['lang']) ? (string) $result['lang'] : null;
	}

	public function setPlayerLang(int $playerId, string $lang) : void
	{
		$this->updatePlayer($playerId, ['lang' => $lang]);
	}

	// -- Rank / Role (stored as player field)

	public function getPlayerRole(int $playerId) : ?string
	{
		$result = $this->get('players/' . $this->e((string) $playerId));
		return isset($result['role']) ? (string) $result['role'] : null;
	}

	public function setPlayerRole(int $playerId, string $role) : void
	{
		$this->updatePlayer($playerId, ['role' => $role]);
	}

	// -- Last login (stored as player field)

	public function updateLastLogin(int $playerId) : void
	{
		$this->updatePlayer($playerId, ['last_login' => true]);
	}

	// -- Bananas (via delta endpoint)
	// POST /api/v1/players/{id}/delta

	public function getBananas(int $playerId) : ?int
	{
		$result = $this->get('players/' . $this->e((string) $playerId));
		return isset($result['banana']) ? (int) $result['banana'] : null;
	}

	public function addBananas(int $playerId, int $amount) : void
	{
		$this->post('players/' . $this->e((string) $playerId) . '/delta', [
			'banana_delta' => $amount,
		]);
	}

	public function removeBananas(int $playerId, int $amount) : void
	{
		$this->post('players/' . $this->e((string) $playerId) . '/delta', [
			'banana_delta' => -$amount,
		]);
	}

	// -- Hosts (via delta endpoint)

	public function getHosts(int $playerId) : ?int
	{
		$result = $this->get('players/' . $this->e((string) $playerId));
		return isset($result['host']) ? (int) $result['host'] : null;
	}

	public function addHost(int $playerId) : void
	{
		$this->post('players/' . $this->e((string) $playerId) . '/delta', [
			'host_delta' => 1,
		]);
	}

	public function useHost(int $playerId) : void
	{
		$this->post('players/' . $this->e((string) $playerId) . '/delta', [
			'host_delta' => -1,
		]);
	}

	// -- Top bananas

	public function getTopBananas(int $limit = 10) : array
	{
		$result = $this->get('players', ['sort' => 'banana', 'order' => 'desc', 'limit' => (string) $limit]);
		return $result['data'] ?? $result;
	}

	// -- Warns ---------------------------------------------------------------
	// GET    /api/v1/warns
	// POST   /api/v1/warns
	// GET    /api/v1/warns/{id}
	// DELETE /api/v1/warns/{id}
	// GET    /api/v1/players/{id}/warns

	public function getWarns(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/warns');
		return $result['data'] ?? $result;
	}

	public function applyWarn(int $playerId, int $staffId, string $type, string $reason) : array
	{
		$result = $this->post('warns', [
			'player_id' => $playerId,
			'staff_id' => $staffId,
			'type' => $type,
			'reason' => $reason,
		]);
		$id = (int) ($result['id'] ?? 0);
		return [$id, $id > 0 ? 1 : 0];
	}

	// -- Reports -------------------------------------------------------------
	// GET    /api/v1/reports
	// POST   /api/v1/reports
	// GET    /api/v1/reports/{id}
	// DELETE /api/v1/reports/{id}
	// GET    /api/v1/players/{id}/reports

	public function getReports(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/reports');
		return $result['data'] ?? $result;
	}

	public function applyReport(int $playerId, int $victimId, string $type, string $reason) : array
	{
		$result = $this->post('reports', [
			'player_id' => $playerId,
			'victim_id' => $victimId,
			'type' => $type,
			'reason' => $reason,
		]);
		$id = (int) ($result['id'] ?? 0);
		return [$id, $id > 0 ? 1 : 0];
	}

	// -- Bans ----------------------------------------------------------------
	// GET    /api/v1/bans
	// POST   /api/v1/bans
	// GET    /api/v1/bans/{id}
	// PUT    /api/v1/bans/{id}
	// DELETE /api/v1/bans/{id}
	// GET    /api/v1/players/{id}/bans
	// POST   /api/v1/players/{id}/bans/deactivate

	public function isBanned(int $playerId) : bool
	{
		$result = $this->get('bans', ['player_id' => (string) $playerId, 'active' => 'true']);
		$data = $result['data'] ?? $result;
		return !empty($data);
	}

	public function getBans(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/bans');
		return $result['data'] ?? $result;
	}

	public function applyBan(int $playerId, int $staffId, string $type, string $reason, string $expirationDate) : array
	{
		$result = $this->post('bans', [
			'player_id' => $playerId,
			'staff_id' => $staffId,
			'type' => $type,
			'reason' => $reason,
			'expiration_date' => $expirationDate,
		]);
		$id = (int) ($result['id'] ?? 0);
		return [$id, $id > 0 ? 1 : 0];
	}

	public function removeBan(int $playerId) : void
	{
		$this->post('players/' . $this->e((string) $playerId) . '/bans/deactivate');
	}

	// -- Mutes ---------------------------------------------------------------
	// GET    /api/v1/mutes
	// POST   /api/v1/mutes
	// GET    /api/v1/mutes/{id}
	// PUT    /api/v1/mutes/{id}
	// DELETE /api/v1/mutes/{id}
	// GET    /api/v1/players/{id}/mutes
	// POST   /api/v1/players/{id}/mutes/deactivate

	public function isMuted(int $playerId) : bool
	{
		$result = $this->get('mutes', ['player_id' => (string) $playerId, 'active' => 'true']);
		$data = $result['data'] ?? $result;
		return !empty($data);
	}

	public function getMutes(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/mutes');
		return $result['data'] ?? $result;
	}

	public function applyMute(int $playerId, int $staffId, string $type, string $reason, string $expirationDate) : array
	{
		$result = $this->post('mutes', [
			'player_id' => $playerId,
			'staff_id' => $staffId,
			'type' => $type,
			'reason' => $reason,
			'expiration_date' => $expirationDate,
		]);
		$id = (int) ($result['id'] ?? 0);
		return [$id, $id > 0 ? 1 : 0];
	}

	public function removeMute(int $playerId) : void
	{
		$this->post('players/' . $this->e((string) $playerId) . '/mutes/deactivate');
	}

	// -- Friends -------------------------------------------------------------
	// GET    /api/v1/players/{id}/friends
	// GET    /api/v1/players/{id}/friend-requests
	// POST   /api/v1/friend-requests
	// POST   /api/v1/friend-requests/{senderId}/{receiverId}/accept
	// POST   /api/v1/friend-requests/{senderId}/{receiverId}/decline
	// DELETE /api/v1/friendships/{playerId}/{friendId}

	public function getFriends(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/friends');
		return $result['data'] ?? $result;
	}

	public function getFriendRequests(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/friend-requests');
		return $result['data'] ?? $result;
	}

	public function sendFriendRequest(int $senderId, int $receiverId) : array
	{
		$result = $this->post('friend-requests', [
			'sender_id' => $senderId,
			'receiver_id' => $receiverId,
		]);
		$id = (int) ($result['id'] ?? 0);
		return [$id, $id > 0 ? 1 : 0];
	}

	public function acceptFriendRequest(int $senderId, int $receiverId) : void
	{
		$this->post('friend-requests/' . $this->e((string) $senderId) . '/' . $this->e((string) $receiverId) . '/accept');
	}

	public function declineFriendRequest(int $senderId, int $receiverId) : void
	{
		$this->post('friend-requests/' . $this->e((string) $senderId) . '/' . $this->e((string) $receiverId) . '/decline');
	}

	public function removeFriend(int $playerId, int $friendId) : void
	{
		$this->del('friendships/' . $this->e((string) $playerId) . '/' . $this->e((string) $friendId));
	}

	// -- Settings ------------------------------------------------------------
	// GET    /api/v1/players/{id}/settings
	// PUT    /api/v1/players/{id}/settings/{key}
	// DELETE /api/v1/players/{id}/settings/{key}

	public function getSettings(int $playerId) : array
	{
		$result = $this->get('players/' . $this->e((string) $playerId) . '/settings');
		return $result['data'] ?? $result;
	}

	public function setSetting(int $playerId, string $key, string $value) : void
	{
		$this->put('players/' . $this->e((string) $playerId) . '/settings/' . $this->e($key), [
			'value' => $value,
		]);
	}

	public function deleteSetting(int $playerId, string $key) : void
	{
		$this->del('players/' . $this->e((string) $playerId) . '/settings/' . $this->e($key));
	}

	// -- Kit cooldowns (stored as settings)

	public function getKitCooldowns(int $playerId) : array
	{
		return $this->getSettings($playerId);
	}
}
