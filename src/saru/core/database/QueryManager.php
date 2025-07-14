<?php

declare(strict_types=1);

namespace saru\core\database;

class QueryManager
{
	private static array $queries = [
		"player" => [
			"offline" => "SELECT * FROM player WHERE name = :name;",
			"select" => [
				"id" => "SELECT player_id FROM player WHERE uuid = :uuid;",
				"summary" => "
					 SELECT
						p.uuid,
						p.name,
						COUNT(DISTINCT w.warn_id) AS warn_count,
						COUNT(DISTINCT r.report_id) AS report_count,
						COUNT(DISTINCT m.mute_id) AS mute_count,
						COUNT(DISTINCT b.ban_id) AS ban_count
					FROM player p
					LEFT JOIN warn w ON p.player_id = w.player_id
					LEFT JOIN report r ON p.player_id = r.player_id
					LEFT JOIN mute m ON p.player_id = m.player_id
					LEFT JOIN ban b ON p.player_id = b.player_id
					WHERE p.player_id = :player_id
					GROUP BY p.player_id;
				",
			],

			"create" => "
                START TRANSACTION;
                INSERT INTO player (uuid, name) VALUES (:uuid, :name);
                SET @player_id = LAST_INSERT_ID();
                
                INSERT INTO player_stats (player_id) VALUES (@player_id);
                INSERT INTO player_link (player_id) VALUES (@player_id);
                
                -- Example default setting; adjust or repeat as needed
				-- INSERT INTO player_settings (player_id, setting_key, setting_value)
				-- VALUES (@player_id, 'chat_visibility', true);

                COMMIT;
            ",

			"lang" => [
				"update" => "UPDATE player SET lang = :lang WHERE player_id = :player_id;",
				"select" => "SELECT lang FROM player WHERE player_id = :player_id;"
			],

			"role" => [
				"update" => "UPDATE player SET role = :role WHERE player_id = :player_id;",
				"select" => "SELECT role FROM player WHERE player_id = :player_id;"
			],

			"bananas" => [
				"select" => "SELECT banana FROM player WHERE player_id = :player_id;",
				"increase" => "UPDATE player SET banana = banana + :amount WHERE player_id = :player_id;",
				"decrease" => "UPDATE player SET banana = banana - :amount WHERE player_id = :player_id;",
			],

			"host" => [
				"select" => "SELECT host FROM player WHERE player_id = :player_id;",
				"add" => "UPDATE player SET host = host + 1 WHERE player_id = :player_id;",
				"use" => "UPDATE player SET host = host - 1 WHERE player_id = :player_id;",
			],

			"friend" => [
				"request" => [
					"select" => "SELECT * FROM friend_request WHERE sender_id = :sender_id AND receiver_id = :receiver_id;",
					"send" => "INSERT INTO friend_request (sender_id, receiver_id) VALUES (:sender_id, :receiver_id);",
					"deny" => "DELETE FROM friend_request WHERE sender_id = :friend_id AND receiver_id = :player_id;",
					"accept" => "
						START TRANSACTION;
						INSERT INTO friendship (player_id, friend_id) VALUES (:player_id, :friend_id);
						INSERT INTO friendship (player_id, friend_id) VALUES (:friend_id, :player_id);
						DELETE FROM friend_request WHERE sender_id = :friend_id AND receiver_id = :player_id;
						COMMIT;
					",
				],
				"select" => "SELECT * FROM friendship WHERE player_id = :player_id;",
			],
		],

		"sanction" => [
			"warn" => [
				"resume" => "SELECT * FROM warn WHERE player_id = :player_id;",
				"apply" => "INSERT INTO warn (player_id, staff_id, type, reason) VALUES (:player_id, :staff_id, :type, :reason);",
			],

			"report" => [
				"resume" => "SELECT * FROM report WHERE player_id = :player_id;",
				"apply" => "INSERT INTO report (player_id, victim_id, type, reason) VALUES (:player_id, :victim_id, :type, :reason);",
			],

			"ban" => [
				"resume" => "SELECT * FROM ban WHERE player_id = :player_id;",
				"check" => "SELECT * FROM ban WHERE player_id = :player_id AND (expiration_date IS NULL OR expiration_date > CURRENT_TIMESTAMP);",
				"apply" => "INSERT INTO ban (player_id, staff_id, type, reason, expiration_date) VALUES (:player_id, :staff_id, :type, :reason, :expiration_date);",
				"remove" => "UPDATE ban SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;",
			],

			"mute" => [
				"resume" => "SELECT * FROM mute WHERE player_id = :player_id;",
				"check" => "SELECT * FROM mute WHERE player_id = :player_id AND (expiration_date IS NULL OR expiration_date > CURRENT_TIMESTAMP);",
				"apply" => "INSERT INTO mute (player_id, staff_id, type, reason, expiration_date) VALUES (:player_id, :staff_id, :type, :reason, :expiration_date);",
				"remove" => "UPDATE mute SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;",
			],
		],
	];

	public static function get(string $path): ?string
	{
		$keys = explode('.', $path);
		$query = self::$queries;

		foreach ($keys as $key) {
			if (!array_key_exists($key, $query)) {
				throw new \InvalidArgumentException("QueryManager: invalid path '$path' at '$key'.");
			}
			$query = $query[$key];
		}

		return is_string($query) ? $query : null;
	}
}