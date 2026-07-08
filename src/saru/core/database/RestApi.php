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

/**
 * Domain REST API for the SaruMC backend.
 *
 * Every method maps to a specific REST endpoint.
 * No generic executeSelect/executeChange — each operation is explicit.
 */
interface RestApi
{
	// -- Health

	public function isOnline() : bool;

	// -- Players

	/** @return array<int, array<string, mixed>> */
	public function findPlayersByUuid(string $uuid) : array;

	/** @return array<int, array<string, mixed>> */
	public function findPlayersByName(string $name) : array;

	/** @return array{0: int, 1: int} [insertId, affectedRows] */
	public function createPlayer(string $uuid, string $name, string $lang) : array;

	/** Create stats row for a player. */
	public function createPlayerStats(int $playerId) : void;

	/** Create link row for a player. */
	public function createPlayerLink(int $playerId) : void;

	/** Update last-login timestamp. */
	public function updateLastLogin(int $playerId) : void;

	/** @return array<string, mixed>|null */
	public function getPlayerSummary(int $playerId) : ?array;

	/** @return array<int, array<string, mixed>> */
	public function getStaffPlayers() : array;

	// -- Language

	public function getPlayerLang(int $playerId) : ?string;

	public function setPlayerLang(int $playerId, string $lang) : void;

	// -- Rank / Role

	public function getPlayerRole(int $playerId) : ?string;

	public function setPlayerRole(int $playerId, string $role) : void;

	// -- Bananas

	public function getBananas(int $playerId) : ?int;

	public function addBananas(int $playerId, int $amount) : void;

	public function removeBananas(int $playerId, int $amount) : void;

	// -- Hosts

	public function getHosts(int $playerId) : ?int;

	public function addHost(int $playerId) : void;

	public function useHost(int $playerId) : void;

	// -- Top bananas (leaderboard)

	/** @return array<int, array<string, mixed>> */
	public function getTopBananas(int $limit = 10) : array;

	// -- Sanctions: Warns

	/** @return array<int, array<string, mixed>> */
	public function getWarns(int $playerId) : array;

	/** @return array{0: int, 1: int} [insertId, affectedRows] */
	public function applyWarn(int $playerId, int $staffId, string $type, string $reason) : array;

	// -- Sanctions: Reports

	/** @return array<int, array<string, mixed>> */
	public function getReports(int $playerId) : array;

	/** @return array{0: int, 1: int} [insertId, affectedRows] */
	public function applyReport(int $playerId, int $victimId, string $type, string $reason) : array;

	// -- Sanctions: Bans

	public function isBanned(int $playerId) : bool;

	/** @return array<int, array<string, mixed>> */
	public function getBans(int $playerId) : array;

	/** @return array{0: int, 1: int} [insertId, affectedRows] */
	public function applyBan(int $playerId, int $staffId, string $type, string $reason, string $expirationDate) : array;

	public function removeBan(int $playerId) : void;

	// -- Sanctions: Mutes

	public function isMuted(int $playerId) : bool;

	/** @return array<int, array<string, mixed>> */
	public function getMutes(int $playerId) : array;

	/** @return array{0: int, 1: int} [insertId, affectedRows] */
	public function applyMute(int $playerId, int $staffId, string $type, string $reason, string $expirationDate) : array;

	public function removeMute(int $playerId) : void;

	// -- Friends

	/** @return array<int, array<string, mixed>> */
	public function getFriends(int $playerId) : array;

	/** @return array<int, array<string, mixed>> */
	public function getFriendRequests(int $playerId) : array;

	/** @return array{0: int, 1: int} [insertId, affectedRows] */
	public function sendFriendRequest(int $senderId, int $receiverId) : array;

	public function acceptFriendRequest(int $senderId, int $receiverId) : void;

	public function declineFriendRequest(int $senderId, int $receiverId) : void;

	public function removeFriend(int $playerId, int $friendId) : void;

	// -- Settings

	/** @return array<int, array<string, mixed>> */
	public function getSettings(int $playerId) : array;

	public function setSetting(int $playerId, string $key, string $value) : void;

	public function deleteSetting(int $playerId, string $key) : void;

	// -- Kit cooldowns

	/** @return array<int, array<string, mixed>> */
	public function getKitCooldowns(int $playerId) : array;

}
