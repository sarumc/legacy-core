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

namespace saru\core\player;

use saru\core\Core;
use saru\core\utils\PlayerUtils;

trait SanctionTrait
{
	private function api()
	{
		return Core::getInstance()->getApi();
	}

	private function resolveStaffId(?CustomPlayer $mod) : int
	{
		if ($mod === null) {
			return -1;
		}
		return (int) $mod->getPlayerID();
	}

	private function pid() : ?int
	{
		$id = $this->getPlayerID();
		return $id !== null ? (int) $id : null;
	}

	// -- Warns

	public function getWarns() : array
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return [];
		}

		return $this->api()?->getWarns($playerId) ?? [];
	}

	public function warn(?CustomPlayer $mod, string $type, string $reason) : void
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return;
		}

		if ($mod !== null && !PlayerUtils::canApplySanction($mod, $this, 'warn')) {
			return;
		}

		$this->api()?->applyWarn($playerId, $this->resolveStaffId($mod), $type, $reason);
	}

	// -- Reports

	public function getReports() : array
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return [];
		}

		return $this->api()?->getReports($playerId) ?? [];
	}

	public function report(CustomPlayer $victim, string $type, string $reason) : void
	{
		$playerId = $this->pid();
		$victimId = $victim->getPlayerID();

		if ($playerId === null || $victimId === null) {
			return;
		}

		$this->api()?->applyReport($playerId, (int) $victimId, $type, $reason);
	}

	// -- Bans

	public function isBan() : bool
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return false;
		}

		return $this->api()?->isBanned($playerId) ?? false;
	}

	public function getBans() : array
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return [];
		}

		return $this->api()?->getBans($playerId) ?? [];
	}

	public function ban(?CustomPlayer $mod, string $type, string $reason, \DateTime $expirationDate) : void
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return;
		}

		if ($mod !== null && !PlayerUtils::canApplySanction($mod, $this, 'ban')) {
			return;
		}

		$this->api()?->applyBan(
			$playerId,
			$this->resolveStaffId($mod),
			$type,
			$reason,
			$expirationDate->format('Y-m-d H:i:s'),
		);
	}

	public function unban() : void
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return;
		}

		$this->api()?->removeBan($playerId);
	}

	// -- Mutes

	public function isMute() : bool
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return false;
		}

		return $this->api()?->isMuted($playerId) ?? false;
	}

	public function getMutes() : array
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return [];
		}

		return $this->api()?->getMutes($playerId) ?? [];
	}

	public function mute(CustomPlayer $mod, string $type, string $reason, \DateTime $expirationDate) : void
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return;
		}

		if (!PlayerUtils::canApplySanction($mod, $this, 'mute')) {
			return;
		}

		$this->api()?->applyMute(
			$playerId,
			$this->resolveStaffId($mod),
			$type,
			$reason,
			$expirationDate->format('Y-m-d H:i:s'),
		);
	}

	public function unmute() : void
	{
		$playerId = $this->pid();
		if ($playerId === null) {
			return;
		}

		$this->api()?->removeMute($playerId);
	}
}
