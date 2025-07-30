-- #!mysql

-- ########## PLAYER ##########

-- #{ player.check
-- # :uuid string
SELECT COUNT(*) as count FROM player WHERE uuid = :uuid;
-- #}

-- #{ player.offline
-- # :name string
SELECT * FROM player WHERE name = :name;
-- #}

-- #{ player.select.staffs
-- # :nickname string
SELECT 1 FROM player WHERE role >= 'Helper' AND name = :nickname
-- #}

-- #{ player.select.id
-- # :uuid string
SELECT player_id FROM player WHERE uuid = :uuid;
-- #}

-- #{ player.select.summary
-- # :player_id int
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
-- #}

-- #{ player.create.simple
-- # :uuid string
-- # :name string
-- # :lang string
INSERT INTO player (uuid, name, lang) VALUES (:uuid, :name, :lang);
-- #}

-- #{ player.create.stats
-- # :player_id int
INSERT INTO player_stats (player_id) VALUES (:player_id);
-- #}

-- #{ player.create.link
-- # :player_id int
INSERT INTO player_link (player_id) VALUES (:player_id);
-- #}

-- #{ player.lang.update
-- # :player_id int
-- # :lang string
UPDATE player SET lang = :lang WHERE player_id = :player_id;
-- #}

-- #{ player.lang.select
-- # :player_id int
SELECT lang FROM player WHERE player_id = :player_id;
-- #}

-- #{ player.role.update
-- # :player_id int
-- # :role string
UPDATE player SET role = :role WHERE player_id = :player_id;
-- #}

-- #{ player.role.select
-- # :player_id int
SELECT role FROM player WHERE player_id = :player_id;
-- #}

-- #{ player.last_login.update
-- # :player_id int
UPDATE player SET last_login = CURRENT_TIMESTAMP WHERE player_id = :player_id
-- #}

-- #{ player.bananas.select
-- # :player_id int
SELECT banana FROM player WHERE player_id = :player_id;
-- #}

-- #{ player.bananas.increase
-- # :player_id int
-- # :amount int
UPDATE player SET banana = banana + :amount WHERE player_id = :player_id;
-- #}

-- #{ player.bananas.decrease
-- # :player_id int
-- # :amount int
UPDATE player SET banana = banana - :amount WHERE player_id = :player_id;
-- #}

-- #{ player.host.select
-- # :player_id int
SELECT host FROM player WHERE player_id = :player_id;
-- #}

-- #{ player.host.add
-- # :player_id int
UPDATE player SET host = host + 1 WHERE player_id = :player_id;
-- #}

-- #{ player.host.use
-- # :player_id int
UPDATE player SET host = host - 1 WHERE player_id = :player_id;
-- #}

-- ########## FRIEND ##########

-- #{ player.friend.request.select
-- # :sender_id int
-- # :receiver_id int
SELECT * FROM friend_request WHERE sender_id = :sender_id AND receiver_id = :receiver_id;
-- #}

-- #{ player.friend.request.send
-- # :sender_id int
-- # :receiver_id int
INSERT INTO friend_request (sender_id, receiver_id) VALUES (:sender_id, :receiver_id);
-- #}

-- #{ player.friend.request.deny
-- # :player_id int
-- # :friend_id int
DELETE FROM friend_request WHERE sender_id = :friend_id AND receiver_id = :player_id;
-- #}

-- #{ player.friend.request.accept
-- # :player_id int
-- # :friend_id int
START TRANSACTION;
INSERT INTO friendship (player_id, friend_id) VALUES (:player_id, :friend_id);
INSERT INTO friendship (player_id, friend_id) VALUES (:friend_id, :player_id);
DELETE FROM friend_request WHERE sender_id = :friend_id AND receiver_id = :player_id;
COMMIT;
-- #}

-- #{ player.friend.select
-- # :player_id int
SELECT * FROM friendship WHERE player_id = :player_id;
-- #}

-- ########## SANCTION - WARN ##########

-- #{ sanction.warn.resume
-- # :player_id int
SELECT * FROM warn WHERE player_id = :player_id;
-- #}

-- #{ sanction.warn.apply
-- # :player_id int
-- # :staff_id int
-- # :type string
-- # :reason string
INSERT INTO warn (player_id, staff_id, type, reason)
VALUES (:player_id, :staff_id, :type, :reason);
-- #}

-- ########## SANCTION - REPORT ##########

-- #{ sanction.report.resume
-- # :player_id int
SELECT * FROM report WHERE player_id = :player_id;
-- #}

-- #{ sanction.report.apply
-- # :player_id int
-- # :victim_id int
-- # :type string
-- # :reason string
INSERT INTO report (player_id, victim_id, type, reason)
VALUES (:player_id, :victim_id, :type, :reason);
-- #}

-- ########## SANCTION - BAN ##########

-- #{ sanction.ban.resume
-- # :player_id int
SELECT * FROM ban WHERE player_id = :player_id;
-- #}

-- #{ sanction.ban.check
-- # :player_id int
SELECT * FROM ban
WHERE player_id = :player_id AND (expiration_date IS NULL OR expiration_date > CURRENT_TIMESTAMP);
-- #}

-- #{ sanction.ban.apply
-- # :player_id int
-- # :staff_id int
-- # :type string
-- # :reason string
-- # :expiration_date datetime
INSERT INTO ban (player_id, staff_id, type, reason, expiration_date)
VALUES (:player_id, :staff_id, :type, :reason, :expiration_date);
-- #}

-- #{ sanction.ban.remove
-- # :player_id int
UPDATE ban SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;
-- #}

-- ########## SANCTION - MUTE ##########

-- #{ sanction.mute.resume
-- # :player_id int
SELECT * FROM mute WHERE player_id = :player_id;
-- #}

-- #{ sanction.mute.check
-- # :player_id int
SELECT * FROM mute
WHERE player_id = :player_id AND (expiration_date IS NULL OR expiration_date > CURRENT_TIMESTAMP);
-- #}

-- #{ sanction.mute.apply
-- # :player_id int
-- # :staff_id int
-- # :type string
-- # :reason string
-- # :expiration_date datetime
INSERT INTO mute (player_id, staff_id, type, reason, expiration_date)
VALUES (:player_id, :staff_id, :type, :reason, :expiration_date);
-- #}

-- #{ sanction.mute.remove
-- # :player_id int
UPDATE mute SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;
-- #}
