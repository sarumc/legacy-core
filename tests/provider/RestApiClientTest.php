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

namespace saru\core\tests\provider;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use saru\core\database\RestApiClient;
use saru\core\database\RestClient;
use function json_decode;
use function json_encode;

final class RestApiClientTest extends TestCase
{
	private MockHandler $mockHandler;
	private RestApiClient $api;
	private array $history = [];

	protected function setUp() : void
	{
		$this->history = [];
		$this->mockHandler = new MockHandler();

		$handlerStack = HandlerStack::create($this->mockHandler);
		$handlerStack->push(Middleware::history($this->history));

		$httpClient = new Client(['handler' => $handlerStack, 'http_errors' => false]);
		$restClient = new RestClient('http://localhost:8080', 'test-key', 30.0, $httpClient);

		$this->api = new RestApiClient('localhost', '', 8080, 30.0, false, $restClient);
	}

	// -- Health

	public function testIsOnline() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode(['status' => 'ok'])));
		$this->assertTrue($this->api->isOnline());
		$this->assertStringContainsString('api/v1/health', $this->history[0]['request']->getUri()->getPath());
	}

	// -- Players

	public function testFindPlayersByUuid() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode([
			'data' => [['player_id' => 1, 'uuid' => 'abc', 'name' => 'Steve']],
			'total' => 1,
		])));

		$result = $this->api->findPlayersByUuid('abc');
		$this->assertCount(1, $result);
		$this->assertEquals('Steve', $result[0]['name']);

		$request = $this->history[0]['request'];
		$this->assertEquals('GET', $request->getMethod());
		$this->assertStringContainsString('api/v1/players', $request->getUri()->getPath());
	}

	public function testCreatePlayer() : void
	{
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 42, 'uuid' => 'abc', 'name' => 'Steve'])));

		[$id, $affected] = $this->api->createPlayer('abc', 'Steve', 'en');
		$this->assertEquals(42, $id);
		$this->assertEquals(1, $affected);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
	}

	public function testGetPlayerSummary() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode([
			'uuid' => 'abc', 'name' => 'Steve', 'warn_count' => 2, 'ban_count' => 0,
		])));

		$result = $this->api->getPlayerSummary(1);
		$this->assertEquals('abc', $result['uuid']);
		$this->assertEquals(2, $result['warn_count']);
	}

	// -- Bananas

	public function testAddBananas() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode(['id' => 1, 'banana' => 50])));
		$this->api->addBananas(1, 10);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('api/v1/players/1/delta', $request->getUri()->getPath());

		$body = json_decode((string) $request->getBody(), true);
		$this->assertEquals(10, $body['banana_delta'] ?? null);
	}

	public function testRemoveBananas() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode(['id' => 1])));
		$this->api->removeBananas(1, 5);

		$body = json_decode((string) $this->history[0]['request']->getBody(), true);
		$this->assertEquals(-5, $body['banana_delta']);
	}

	// -- Sanctions

	public function testApplyBan() : void
	{
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 99])));
		[$id, $affected] = $this->api->applyBan(1, 2, 'CHEAT', 'Hacks', '2026-12-31 23:59:59');

		$this->assertEquals(99, $id);
		$this->assertEquals(1, $affected);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('api/v1/bans', $request->getUri()->getPath());
	}

	public function testIsBanned() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode([
			'data' => [['ban_id' => 1]], 'total' => 1,
		])));
		$this->assertTrue($this->api->isBanned(5));
	}

	public function testIsBannedFalse() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode(['data' => [], 'total' => 0])));
		$this->assertFalse($this->api->isBanned(999));
	}

	public function testRemoveBan() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode([])));
		$this->api->removeBan(5);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('api/v1/players/5/bans/deactivate', $request->getUri()->getPath());
	}

	// -- Friends

	public function testSendFriendRequest() : void
	{
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 1])));
		[$id] = $this->api->sendFriendRequest(1, 2);

		$this->assertEquals(1, $id);
		$this->assertStringContainsString('api/v1/friend-requests', $this->history[0]['request']->getUri()->getPath());
	}

	// -- Settings

	public function testSetSetting() : void
	{
		$this->mockHandler->append(new Response(200, [], json_encode([])));
		$this->api->setSetting(1, 'toggle_pm', 'off');

		$request = $this->history[0]['request'];
		$this->assertStringContainsString('api/v1/players/1/settings/toggle_pm', $request->getUri()->getPath());
	}

	// -- Error handling

	public function test404ThrowsException() : void
	{
		$this->mockHandler->append(new Response(404, [], json_encode(['error' => 'not found'])));
		$this->expectException(\saru\core\database\exception\RestException::class);
		$this->api->findPlayersByName('Nobody');
	}

	public function test5xxThrowsServerException() : void
	{
		$this->mockHandler->append(new Response(500, [], 'Internal Error'));
		$this->expectException(\saru\core\database\exception\RestServerException::class);
		$this->api->findPlayersByUuid('x');
	}
}
