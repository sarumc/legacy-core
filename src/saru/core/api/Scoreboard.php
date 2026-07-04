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

namespace saru\core\api;

use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use saru\core\player\CustomPlayer;

abstract class Scoreboard {

	private(set) string $displayName;
	private(set) string $objectiveName;
	private(set) string $displaySlot;
	private(set) int $sortOrder;
	private(set) string $criteriaName;
	private(set) array $lines = [];

	public function __construct(
		string $displayName,
		string $objectiveName,
		string $displaySlot = SetDisplayObjectivePacket::DISPLAY_SLOT_SIDEBAR,
		int $sortOrder = SetDisplayObjectivePacket::SORT_ORDER_DESCENDING,
		string $criteriaName = "dummy"
	) {
		$this->displayName = $displayName;
		$this->objectiveName = $objectiveName;
		$this->displaySlot = $displaySlot;
		$this->sortOrder = $sortOrder;
		$this->criteriaName = $criteriaName;
	}

	public function addLine(int $index, string $text) : void {
		if($index >= 0 && $index < 15) {
			$this->lines[$index] = $text;
		}
	}

	public function removeLine(int $index) : void {
		unset($this->lines[$index]);
	}

	abstract public function update() : void;

	public static function sendToPlayer(Scoreboard $scoreboard, CustomPlayer $player): void {
		$displayObjectivePacket = new SetDisplayObjectivePacket();

		$displayObjectivePacket->displayName = $scoreboard->displayName;
		$displayObjectivePacket->objectiveName = $scoreboard->objectiveName;
		$displayObjectivePacket->displaySlot = $scoreboard->displaySlot;
		$displayObjectivePacket->sortOrder = $scoreboard->sortOrder;
		$displayObjectivePacket->criteriaName = $scoreboard->criteriaName;

		$player->getNetworkSession()->sendDataPacket($displayObjectivePacket);

		$scorePacket = new SetScorePacket();
		$scorePacket->type = SetScorePacket::TYPE_CHANGE;

		foreach ($scoreboard->lines as $index => $line) {
			$entry = new ScorePacketEntry();
			$entry->objectiveName = $scoreboard->objectiveName;
			$entry->customName = $line;
			$entry->score = $index;
			$entry->scoreboardId = $index;
			$entry->type = ScorePacketEntry::TYPE_FAKE_PLAYER;

			$scorePacket->entries[] = $entry;
		}

		$player->getNetworkSession()->sendDataPacket($scorePacket);
	}
}
