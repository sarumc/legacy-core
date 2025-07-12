<?php

declare(strict_types=1);

namespace saru\core\database;

class Queries
{
	private static array $queries = [
		'player' => [
			'create' => "
                START TRANSACTION;
                INSERT INTO player (uuid, name, lang) VALUES (:uuid, :name, :lang);
                INSERT INTO player_stats (uuid) VALUES (:uuid);
                INSERT INTO player_link (uuid) VALUES (:uuid);
                INSERT INTO player_settings (uuid) VALUES (:uuid);
                COMMIT;
            ",
			'update' => [
				'name' => "UPDATE player SET name = :name WHERE uuid = :uuid;",
				'lang' => "UPDATE player SET lang = :lang WHERE uuid = :uuid;",
				'role' => "UPDATE player SET role = :role WHERE uuid = :uuid;"
			],
		],
		'coins' => [
			'increase' => "UPDATE player_stats SET banana = banana + :amount WHERE uuid = :uuid;",
			'decrease' => "UPDATE player_stats SET banana = banana - :amount WHERE uuid = :uuid;",
		],
		'host' => [
			'add' => "UPDATE player_stats SET host = host + 1 WHERE uuid = :uuid;",
			'use' => "UPDATE player_stats SET host = host - 1 WHERE uuid = :uuid;",
		],
		'friend' => [
			'request' => "INSERT INTO friend_request (sender_id, receiver_id) VALUES (:sender_id, :receiver_id);",
			'accept' => "INSERT INTO friend (player_id, friend_id) VALUES (:player_id, :friend_id);",
		],
		'stats' => [
			'update' => "UPDATE player_stats SET banana = :banana, host = :host WHERE uuid = :uuid;",
		],
		'settings' => [
			'update' => "UPDATE player_settings SET settings = :settings WHERE uuid = :uuid;",
		],
		'ban' => [
			'check' => "SELECT * FROM ban WHERE player_id = :player_id AND expiration_date > CURRENT_TIMESTAMP;",
			'apply' => "INSERT INTO ban (player_id, staff_id, reason, expiration_date) VALUES (:player_id, :staff_id, :reason, :expiration_date);",
			'remove' => "UPDATE ban SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;",
		],
		'mute' => [
			'check' => "SELECT * FROM mute WHERE player_id = :player_id AND expiration_date > CURRENT_TIMESTAMP;",
			'apply' => "INSERT INTO mute (player_id, staff_id, reason, expiration_date) VALUES (:player_id, :staff_id, :reason, :expiration_date);",
			'remove' => "UPDATE mute SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;",
		],
		'sanction' => [
			'warn' => "INSERT INTO warn (player_id, staff_id, reason) VALUES (:player_id, :staff_id, :reason);",
			'report' => "INSERT INTO report (player_id, victim_id, reason, created_at) VALUES (:player_id, :victim_id, :reason, CURRENT_TIMESTAMP);",
		],
	];

	public static function get(string ...$path): ?string
	{
		$query = self::$queries;
		foreach ($path as $key) {
			if (!isset($query[$key])) {
				return null;
			}
			$query = $query[$key];
		}
		return is_string($query) ? $query : null;
	}
}
