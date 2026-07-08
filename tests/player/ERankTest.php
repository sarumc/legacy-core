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

namespace saru\core\tests\player;

use PHPUnit\Framework\TestCase;
use saru\core\player\ERank;
use function array_map;
use function max;
use function min;

final class ERankTest extends TestCase
{
	public function testGuestIsNotStaff() : void
	{
		$this->assertFalse(ERank::RANK_GUEST->isStaff());
	}

	public function testAdminIsStaff() : void
	{
		$this->assertTrue(ERank::RANK_ADMIN->isStaff());
	}

	public function testModeratorIsStaff() : void
	{
		$this->assertTrue(ERank::RANK_MODERATOR->isStaff());
	}

	public function testHelperIsStaff() : void
	{
		$this->assertTrue(ERank::RANK_HELPER->isStaff());
	}

	public function testVipIsNotStaff() : void
	{
		$this->assertFalse(ERank::RANK_VIP->isStaff());
	}

	public function testStaffHierarchyHigherThanNonStaff() : void
	{
		$this->assertGreaterThan(
			ERank::RANK_VIP->getHierarchyLevel(),
			ERank::RANK_HELPER->getHierarchyLevel(),
		);
	}

	public function testAdminHighestHierarchy() : void
	{
		$levels = array_map(fn (ERank $r) => $r->getHierarchyLevel(), ERank::cases());
		$this->assertEquals(max($levels), ERank::RANK_ADMIN->getHierarchyLevel());
	}

	public function testGuestLowestHierarchy() : void
	{
		$levels = array_map(fn (ERank $r) => $r->getHierarchyLevel(), ERank::cases());
		$this->assertEquals(min($levels), ERank::RANK_GUEST->getHierarchyLevel());
	}

	public function testBoosterIsVip() : void
	{
		$this->assertTrue(ERank::RANK_BOOSTER->isVip());
	}

	public function testGuestIsNotVip() : void
	{
		$this->assertFalse(ERank::RANK_GUEST->isVip());
	}

	public function testStaffIsNotVip() : void
	{
		$this->assertFalse(ERank::RANK_ADMIN->isVip());
	}

	public function testAdminHasPermissions() : void
	{
		$this->assertNotEmpty(ERank::RANK_ADMIN->getPermissions());
	}

	public function testGuestHasNoPermissions() : void
	{
		$this->assertEmpty(ERank::RANK_GUEST->getPermissions());
	}

	public function testRankColorNotEmpty() : void
	{
		foreach (ERank::cases() as $rank) {
			$this->assertNotEmpty($rank->getColor(), "{$rank->name} should have a color");
		}
	}

	public function testDisplayNameNotEmpty() : void
	{
		foreach (ERank::cases() as $rank) {
			$this->assertNotEmpty($rank->getDisplayName(), "{$rank->name} should have a display name");
		}
	}
}
