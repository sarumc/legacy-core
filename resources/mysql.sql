-- #!mysql
-- #{select-player
SELECT * FROM player
JOIN player_settings ON player.id = player_settings.player_id
JOIN player_stats ON player.id = player_stats.player_id
JOIN player_friendship ON player.id = player_friendship.player_id
JOIN player_link ON player.id = player_link.player_id
JOIN player_cosmetics ON player.id = player_cosmetics.player_id
JOIN player_scenario ON player.id = player_scenario.player_id
-- #    }