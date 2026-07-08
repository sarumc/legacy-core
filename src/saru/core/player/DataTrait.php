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
use saru\core\utils\Internet;

trait DataTrait
{
	public function initPlayer() : void
	{
		$api = Core::getInstance()->getApi();
		if ($api === null) {
			return;
		}

		$rows = $api->findPlayersByUuid($this->getUUID());

		if ($rows === []) {
			[$insertId] = $api->createPlayer(
				$this->getUUID(),
				$this->getName(),
				Internet::getGeolocation($this->getNetworkSession()->getIp() ?? ''),
			);

			$this->playerId = (string) $insertId;
			$api->createPlayerStats($insertId);
			$api->createPlayerLink($insertId);
			$this->addPermissions();
		} else {
			$playerId = $this->getPlayerID();
			if ($playerId === null) {
				return;
			}

			$api->updateLastLogin((int) $playerId);
			$this->addPermissions();
		}
	}

	public function getSummary() : ?array
	{
		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return null;
		}

		return Core::getInstance()->getApi()?->getPlayerSummary((int) $playerId);
	}

	public function getPlayerID() : ?string
	{
		if ($this->playerId !== null) {
			return $this->playerId;
		}

		$api = Core::getInstance()->getApi();
		if ($api === null) {
			return null;
		}

		$rows = $api->findPlayersByUuid($this->getUUID());

		if ($rows !== []) {
			$this->playerId = (string) $rows[0]['player_id'];
		}

		return $this->playerId;
	}

	public function getLang() : ?string
	{
		if ($this->lang !== null) {
			return $this->lang;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return null;
		}

		$this->lang = Core::getInstance()->getApi()?->getPlayerLang((int) $playerId);

		return $this->lang;
	}

	public function setLang(string $lang) : void
	{
		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return;
		}

		Core::getInstance()->getApi()?->setPlayerLang((int) $playerId, $lang);
		$this->lang = $lang;
	}

	public function getRank() : ERank
	{
		if ($this->rank !== null) {
			return $this->rank;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return ERank::RANK_GUEST;
		}

		$role = Core::getInstance()->getApi()?->getPlayerRole((int) $playerId);
		$this->rank = $role !== null ? ERank::from($role) : ERank::RANK_GUEST;

		return $this->rank;
	}

	public function setRank(ERank $rank) : void
	{
		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return;
		}

		$this->removePermissions();

		Core::getInstance()->getApi()?->setPlayerRole((int) $playerId, $rank->value);

		$this->rank = $rank;
		$this->addPermissions();
	}

	public function getBananas() : int
	{
		if ($this->banana !== null) {
			return $this->banana;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return 0;
		}

		$val = Core::getInstance()->getApi()?->getBananas((int) $playerId);
		$this->banana = $val ?? 0;

		return $this->banana;
	}

	public function addBananas(int $amount) : void
	{
		if ($amount <= 0) {
			return;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return;
		}

		Core::getInstance()->getApi()?->addBananas((int) $playerId, $amount);

		if ($this->banana !== null) {
			$this->banana += $amount;
		}
	}

	public function removeBananas(int $amount) : void
	{
		if ($amount <= 0) {
			return;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return;
		}

		Core::getInstance()->getApi()?->removeBananas((int) $playerId, $amount);

		if ($this->banana !== null) {
			$this->banana -= $amount;
		}
	}

	public function getHosts() : int
	{
		if ($this->host !== null) {
			return $this->host;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return 0;
		}

		$val = Core::getInstance()->getApi()?->getHosts((int) $playerId);
		$this->host = $val ?? 0;

		return $this->host;
	}

	public function addHost() : void
	{
		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return;
		}

		Core::getInstance()->getApi()?->addHost((int) $playerId);

		if ($this->host !== null) {
			$this->host++;
		}
	}

	public function useHost() : bool
	{
		if ($this->getHosts() <= 0) {
			return false;
		}

		$playerId = $this->getPlayerID();
		if ($playerId === null) {
			return false;
		}

		Core::getInstance()->getApi()?->useHost((int) $playerId);

		if ($this->host !== null) {
			$this->host--;
		}

		return true;
	}
}
