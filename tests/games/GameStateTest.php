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

namespace saru\core\tests\games;

use PHPUnit\Framework\TestCase;
use saru\core\games\GameState;

final class GameStateTest extends TestCase
{
	public function testWaitingIsAlive() : void
	{
		$this->assertTrue(GameState::WAITING->isAlive());
	}

	public function testStartingIsAlive() : void
	{
		$this->assertTrue(GameState::STARTING->isAlive());
	}

	public function testRunningIsAlive() : void
	{
		$this->assertTrue(GameState::RUNNING->isAlive());
	}

	public function testStoppingIsNotAlive() : void
	{
		$this->assertFalse(GameState::STOPPING->isAlive());
	}

	public function testStoppedIsNotAlive() : void
	{
		$this->assertFalse(GameState::STOPPED->isAlive());
	}

	public function testStoppedIsTerminal() : void
	{
		$this->assertTrue(GameState::STOPPED->isTerminal());
	}

	public function testWaitingIsNotTerminal() : void
	{
		$this->assertFalse(GameState::WAITING->isTerminal());
	}

	public function testRunningIsNotTerminal() : void
	{
		$this->assertFalse(GameState::RUNNING->isTerminal());
	}

	public function testStoppingIsNotTerminal() : void
	{
		$this->assertFalse(GameState::STOPPING->isTerminal());
	}

	public function testAllStatesHaveValues() : void
	{
		$states = GameState::cases();
		$this->assertCount(5, $states);
		foreach ($states as $state) {
			$this->assertNotEmpty($state->value);
		}
	}
}
