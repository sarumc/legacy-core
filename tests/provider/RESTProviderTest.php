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
use saru\core\database\provider\rest\RestClient;
use saru\core\database\provider\rest\RESTProvider;
use function json_decode;
use function json_encode;

final class RESTProviderTest extends TestCase {

	private MockHandler $mockHandler;
	private RESTProvider $provider;
	private array $history = [];

	protected function setUp() : void {
		$this->history = [];
		$this->mockHandler = new MockHandler();

		$handlerStack = HandlerStack::create($this->mockHandler);
		$handlerStack->push(Middleware::history($this->history));

		$httpClient = new Client(['handler' => $handlerStack, 'http_errors' => false]);
		$restClient = new RestClient('http://localhost:8080', 'test-key', 30.0, $httpClient);

		$this->provider = new RESTProvider('localhost', '', 8080, 30.0, false, $restClient);
	}

	public function testPlayerCheck() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([
			'data' => [['player_id' => 1, 'uuid' => 'abc', 'name' => 'Steve']],
			'total' => 1,
		])));

		$result = $this->provider->executeSelect('player.check', ['uuid' => 'abc']);
		$this->assertIsArray($result);
		$this->assertCount(1, $result);
		$this->assertEquals('Steve', $result[0]['name']);

		$request = $this->history[0]['request'];
		$this->assertEquals('GET', $request->getMethod());
		$this->assertStringContainsString('/api/v1/players', $request->getUri()->getPath());
	}

	public function testPlayerCreate() : void {
		$this->mockHandler->append(new Response(201, [], json_encode([
			'id' => 42,
			'uuid' => 'abc-def',
			'name' => 'Steve',
		])));

		[$id, $affected] = $this->provider->executeInsert('player.create.simple', [
			'uuid' => 'abc-def',
			'name' => 'Steve',
			'lang' => 'en',
		]);

		$this->assertEquals(42, $id);
		$this->assertEquals(1, $affected);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
	}

	public function testPlayerSummary() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([
			'uuid' => 'abc',
			'name' => 'Steve',
			'warn_count' => 2,
			'report_count' => 1,
			'mute_count' => 0,
			'ban_count' => 0,
		])));

		$result = $this->provider->executeSelect('player.select.summary', ['player_id' => 1]);
		$this->assertEquals('abc', $result[0]['uuid']);
		$this->assertEquals(2, $result[0]['warn_count']);
	}

	public function testBananaDelta() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([
			'id' => 1,
			'banana' => 50,
		])));

		$result = $this->provider->executeChange('player.bananas.increase', [
			'player_id' => 1,
			'amount' => 10,
		]);

		$this->assertEquals(1, $result);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('/api/v1/players/1/delta', $request->getUri()->getPath());

		$body = json_decode((string) $request->getBody(), true);
		$this->assertEquals(10, $body['banana_delta'] ?? null);
	}

	public function testBananaDecrease() : void {
		$this->mockHandler->append(new Response(200, [], json_encode(['id' => 1])));

		$this->provider->executeChange('player.bananas.decrease', [
			'player_id' => 1,
			'amount' => 5,
		]);

		$body = json_decode((string) $this->history[0]['request']->getBody(), true);
		$this->assertEquals(-5, $body['banana_delta']);
	}

	public function testBanApply() : void {
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 10])));

		[$id, $affected] = $this->provider->executeInsert('sanction.ban.apply', [
			'player_id' => 1,
			'staff_id' => 2,
			'type' => 'CHEAT',
			'reason' => 'Hacks',
		]);

		$this->assertEquals(10, $id);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('/api/v1/bans', $request->getUri()->getPath());
	}

	public function testBanCheck() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([
			'data' => [['ban_id' => 1, 'player_id' => 5, 'reason' => 'Hacks']],
			'total' => 1,
		])));

		$result = $this->provider->executeSelect('sanction.ban.check', ['player_id' => 5]);
		$this->assertCount(1, $result);
		$this->assertEquals('Hacks', $result[0]['reason']);

		$uri = (string) $this->history[0]['request']->getUri();
		$this->assertStringContainsString('active=true', $uri);
	}

	public function testBanRemove() : void {
		$this->mockHandler->append(new Response(200, [], json_encode(['id' => 1])));

		$result = $this->provider->executeChange('sanction.ban.remove', ['player_id' => 5]);
		$this->assertEquals(1, $result);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('/api/v1/players/5/bans/deactivate', $request->getUri()->getPath());
	}

	public function testFriendRequestSend() : void {
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 1])));

		$this->provider->executeInsert('player.friend.request.send', [
			'sender_id' => 1,
			'receiver_id' => 2,
		]);

		$request = $this->history[0]['request'];
		$this->assertStringContainsString('/api/v1/friend-requests', $request->getUri()->getPath());
	}

	public function testFriendAccept() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([])));

		$this->provider->executeChange('player.friend.request.accept', [
			'sender_id' => 3,
			'receiver_id' => 7,
		]);

		$request = $this->history[0]['request'];
		$this->assertStringContainsString('/api/v1/friend-requests/3/7/accept', $request->getUri()->getPath());
	}

	public function testSettingsSet() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([])));

		$this->provider->executeChange('player.settings.set', [
			'player_id' => 1,
			'key' => 'toggle_pm',
			'value' => 'off',
		]);

		$request = $this->history[0]['request'];
		$this->assertStringContainsString('/api/v1/players/1/settings/toggle_pm', $request->getUri()->getPath());
	}

	public function testWarnApply() : void {
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 42])));

		$this->provider->executeInsert('sanction.warn.apply', [
			'player_id' => 1,
			'staff_id' => 2,
			'type' => 'OTHER',
			'reason' => 'Spam',
		]);

		$request = $this->history[0]['request'];
		$this->assertEquals('POST', $request->getMethod());
		$this->assertStringContainsString('/api/v1/warns', $request->getUri()->getPath());
	}

	public function testReportApply() : void {
		$this->mockHandler->append(new Response(201, [], json_encode(['id' => 7])));

		$this->provider->executeInsert('sanction.report.apply', [
			'player_id' => 1,
			'victim_id' => 2,
			'type' => 'OTHER',
			'reason' => 'Cheat',
		]);

		$request = $this->history[0]['request'];
		$this->assertStringContainsString('/api/v1/reports', $request->getUri()->getPath());
	}

	public function testUnknownQueryThrows() : void {
		$this->expectException(\InvalidArgumentException::class);
		$this->provider->executeSelect('nonexistent.query', []);
	}

	public function testGetConnectionState() : void {
		$this->mockHandler->append(new Response(200, [], json_encode(['status' => 'ok'])));

		$this->assertTrue($this->provider->getConnectionState());

		$this->assertStringContainsString('/api/v1/health', $this->history[0]['request']->getUri()->getPath());
	}

	public function test404DoesNotThrowOnExecuteSelect() : void {
		$this->mockHandler->append(new Response(404, [], json_encode(['error' => 'not found'])));

		$this->expectException(\saru\core\database\provider\rest\exception\RestException::class);
		$this->provider->executeSelect('player.offline', ['name' => 'Nobody']);
	}

	public function test5xxThrowsServerException() : void {
		$this->mockHandler->append(new Response(500, [], 'Internal Error'));

		$this->expectException(\saru\core\database\provider\rest\exception\RestServerException::class);
		$this->provider->executeSelect('player.check', ['uuid' => 'x']);
	}

	public function testEmptyPaginationReturnsEmptyArray() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([
			'data' => [],
			'total' => 0,
		])));

		$result = $this->provider->executeSelect('sanction.ban.check', ['player_id' => 999]);
		$this->assertIsArray($result);
		$this->assertCount(0, $result);
	}

	public function testSingleObjectWrappedInArray() : void {
		$this->mockHandler->append(new Response(200, [], json_encode([
			'player_id' => 1,
			'uuid' => 'abc',
			'name' => 'Test',
		])));

		$result = $this->provider->executeSelect('player.select.id', ['uuid' => 'abc']);
		$this->assertIsArray($result);
		$this->assertCount(1, $result);
		$this->assertEquals('Test', $result[0]['name']);
	}
}
