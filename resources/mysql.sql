-- #!mysql
-- #{ init
CREATE DATABASE IF NOT EXISTS saru_db_mc;
USE saru_db_mc;

CREATE TABLE IF NOT EXISTS player (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    uuid VARCHAR(36) NOT NULL,
    ip VARCHAR(15) NOT NULL,

    # Player Information
    name VARCHAR(50) NOT NULL,
    role ENUM('Booster', 'Partner', 'VIP', 'MVP', 'Monkey', 'Helper', 'Moderator', 'Team', 'Admin') NULL,
    banana INT NULL DEFAULT 0,

    # Unique constraints
    UNIQUE (name, ip)
);

CREATE TABLE IF NOT EXISTS player_settings (
    # Identification
    player_id INT PRIMARY KEY NOT NULL,

    # Settings
    language ENUM('EN', 'FR') NULL DEFAULT 'FR',
    scoreboard BOOLEAN NULL DEFAULT TRUE,

    friend_request BOOLEAN NULL DEFAULT TRUE,
    friend_request_notification BOOLEAN NULL DEFAULT TRUE,

    private_message BOOLEAN NULL DEFAULT TRUE,
    private_message_sound BOOLEAN NULL DEFAULT TRUE,
    private_message_notification BOOLEAN NULL DEFAULT TRUE
);

CREATE TABLE IF NOT EXISTS player_stats (
    # Identification
    player_id INT PRIMARY KEY NOT NULL,

    # Stats
    kills INT NULL DEFAULT 0,
    deaths INT NULL DEFAULT 0,

    wins INT NULL DEFAULT 0,
    losses INT NULL DEFAULT 0,
    games_played INT NULL DEFAULT 0

    # elo INT NULL DEFAULT 0,
    # peak_elo INT NULL DEFAULT 0,
    # division ENUM('BRONZE', 'SILVER', 'GOLD', 'PLATINUM', 'DIAMOND', 'MASTER', 'GRANDMASTER') NULL
);

CREATE TABLE IF NOT EXISTS player_friendship (
    # Affected players
    player_id INT NOT NULL,
    friend_id INT NOT NULL,

    # Friendship information
    createdAt TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    # Primary key
    PRIMARY KEY (player_id, friend_id),

    # Check constraints
    CHECK(player_id != friend_id)
);


CREATE TABLE IF NOT EXISTS player_link (
    # Identification
    player_id INT PRIMARY KEY NOT NULL,

    # Linked information
    code VARCHAR(6) NULL, # 62^6 possibilities - 56,800,235,584
    status ENUM('N/A', 'PENDING', 'CONNECTED') NULL DEFAULT 'N/A',
    discord_id VARCHAR(25) NOT NULL,
    connected BOOLEAN NULL DEFAULT FALSE,

    # UC constraint
    UNIQUE(discord_id)
);

CREATE TABLE IF NOT EXISTS ban (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Affected players
    player_id INT NOT NULL,
    mod_id INT NOT NULL,

    # Ban information
    type ENUM('CHEAT', 'BAN WAVE', 'DISRESPECTFUL BEHAVIOUR') NOT NULL,
    reason VARCHAR(255) NULL DEFAULT 'No reason provided',
    expiration_date TIMESTAMP NOT NULL,

    # Check constraints
    CHECK (player_id != mod_id)
);

CREATE TABLE IF NOT EXISTS mute (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Affected players
    player_id INT NOT NULL,
    mod_id INT NOT NULL,

    # Mute information
    type ENUM(
    'FLOOD', 'SPAM', 'THREATS', 'FULL MAJ',
    'DISRESPECTFUL BEHAVIOUR', 'REVEAL YOURSELF'
    ) NOT NULL,
    reason VARCHAR(255) NULL DEFAULT 'No reason provided',
    expiration_date TIMESTAMP NOT NULL,

    # Check constraints
    CHECK (player_id != mod_id)
);

CREATE TABLE IF NOT EXISTS report (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Affected players
    player_id INT NOT NULL,
    victim_id INT NOT NULL,

    # Report information
    type ENUM(
    'TEXT ABUSE', 'VOICE ABUSE', 'OFFENSIVE NAME', 'THREATS', 'DISRESPECTFUL BEHAVIOUR',
    'CHEATING', 'ABUSING GLITCHES', 'BOTTING'
    ) NOT NULL,
    reason VARCHAR(255) NULL DEFAULT 'No reason provided',
    createdAt TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    # Check constraints
    CHECK (player_id != victim_id)
);

CREATE TABLE IF NOT EXISTS warn
(
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Affected players
    player_id INT NOT NULL,
    mod_id INT NOT NULL,

    # Report Information
    reason VARCHAR(255) NULL DEFAULT 'No reason provided',
    createdAt TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    # Check constraints
    CHECK (player_id != mod_id)
);

CREATE TABLE IF NOT EXISTS penalty (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Affected players
    player_id INT NOT NULL,

    # Report Information
    type ENUM (
    'DC AFTER FIGHT', 'DIG DOWN', 'TOWER', 'LEAVE GAME', 'AFK', 'REVEAL YOURSELF'
    ) NOT NULL,
    reason VARCHAR(255) NULL DEFAULT 'No reason provided',
    expiration_date TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS cosmetic (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Cosmetic information
    name VARCHAR(50) NOT NULL,
    price INT NULL,

    # Special information
    type ENUM('HAT', 'PARTICLE', 'CAPE') NOT NULL,
    rarity ENUM(
    'COMMON', 'MEDIUM', 'RARE', 'EPIC', 'LEGENDARY',
    'SANTA', 'HALLOWEEN', 'ANNIVERSARY',
    'BETA', 'HOME_MADE'
    ) NULL DEFAULT 'COMMON',

    UNIQUE(name),

    # Check constraints
    CHECK (price >= 0)
);

CREATE TABLE IF NOT EXISTS player_cosmetic (
    player_id INT NOT NULL,
    cosmetic_id INT NOT NULL,

    PRIMARY KEY (player_id, cosmetic_id)
);

CREATE TABLE IF NOT EXISTS scenario (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Scenario information
    name VARCHAR(50) NOT NULL,
    price INT NULL,

    # Special information
    rarity ENUM(
    'COMMON', 'RARE', 'EPIC', 'LEGENDARY', 'EVENT'
    ) NULL DEFAULT 'COMMON',

    UNIQUE (name),

    # Check constraints
    CHECK (price >= 0)
);

CREATE TABLE IF NOT EXISTS player_scenario (
    # Identification
    player_id INT NOT NULL,
    scenario_id INT NOT NULL,

    PRIMARY KEY (player_id, scenario_id)
);

CREATE TABLE IF NOT EXISTS game (
    # Identification
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,

    # Game information
    name VARCHAR(50) NOT NULL,
    type ENUM('SOLO', 'DUO', 'UHC') NOT NULL,
    createdAt TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    # Docker information
    docker_id VARCHAR(64) NULL,
    docker_port INT NULL,

    # Game status
    status ENUM('WAITING', 'RUNNING', 'FINISHED') NULL DEFAULT 'WAITING'
);

############################################
############### FOREIGN KEYS ###############
############################################

ALTER TABLE player_settings
    ADD CONSTRAINT fk_settings_player_id FOREIGN KEY (player_id) REFERENCES player(id);

ALTER TABLE player_stats
    ADD CONSTRAINT fk_stats_player_id FOREIGN KEY (player_id) REFERENCES player(id);

ALTER TABLE player_link
    ADD CONSTRAINT fk_link_player_id FOREIGN KEY (player_id) REFERENCES player(id);

ALTER TABLE ban
    ADD CONSTRAINT fk_ban_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_ban_mod_id FOREIGN KEY (mod_id) REFERENCES player(id);

ALTER TABLE mute
    ADD CONSTRAINT fk_mute_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_mute_mod_id FOREIGN KEY (mod_id) REFERENCES player(id);

ALTER TABLE report
    ADD CONSTRAINT fk_report_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_report_victim_id FOREIGN KEY (victim_id) REFERENCES player(id);

ALTER TABLE warn
    ADD CONSTRAINT fk_warn_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_warn_mod_id FOREIGN KEY (mod_id) REFERENCES player(id);

ALTER TABLE penalty
    ADD CONSTRAINT fk_penalty_player_id FOREIGN KEY (player_id) REFERENCES player(id);

ALTER TABLE player_friendship
    ADD CONSTRAINT fk_player_friendship_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_player_friendship_friend_id FOREIGN KEY (friend_id) REFERENCES player(id);

ALTER TABLE player_cosmetic
    ADD CONSTRAINT fk_player_cosmetic_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_player_cosmetic_cosmetic_id FOREIGN KEY (cosmetic_id) REFERENCES cosmetic(id);

ALTER TABLE player_scenario
    ADD CONSTRAINT fk_player_scenario_player_id FOREIGN KEY (player_id) REFERENCES player(id),
    ADD CONSTRAINT fk_player_scenario_scenario_id FOREIGN KEY (scenario_id) REFERENCES scenario(id);

############################################
################# INDEXES #################
############################################

CREATE INDEX idx_player_name_ip ON player(name, ip);
CREATE INDEX idx_player_name ON player(name);
CREATE INDEX idx_player_ip ON player(ip);
CREATE INDEX idx_player_uuid ON player(uuid);
CREATE INDEX idx_player_role ON player(role);

CREATE INDEX idx_ban_player_id ON ban(player_id);
CREATE INDEX idx_ban_mod_id ON ban(mod_id);
CREATE INDEX idx_ban_expiration_date ON ban(expiration_date);

CREATE INDEX idx_mute_player_id ON mute(player_id);
CREATE INDEX idx_mute_mod_id ON mute(mod_id);
CREATE INDEX idx_mute_expiration_date ON mute(expiration_date);

CREATE INDEX idx_report_player_id ON report(player_id);
CREATE INDEX idx_report_victim_id ON report(victim_id);
CREATE INDEX idx_report_createdAt ON report(createdAt);

CREATE INDEX idx_player_friendship_player_id ON player_friendship(player_id);
CREATE INDEX idx_player_friendship_friend_id ON player_friendship(friend_id);
CREATE INDEX idx_player_friendship_createdAt ON player_friendship(createdAt);

CREATE INDEX idx_player_settings_player_id ON player_settings(player_id);
CREATE INDEX idx_player_stats_player_id ON player_stats(player_id);

CREATE INDEX idx_player_link_discord_id ON player_link(discord_id);
CREATE INDEX idx_player_link_status ON player_link(status);
CREATE INDEX idx_player_link_connected ON player_link(connected);
CREATE INDEX idx_player_link_code ON player_link(code);

############################################
################# TRIGGERS #################
############################################

CREATE TRIGGER check_ban_expirationDate
BEFORE INSERT
    ON ban FOR EACH ROW
BEGIN
    IF NEW.expiration_date < CURRENT_DATE THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot insert past dates';
    END IF;
END;

CREATE TRIGGER check_hierarchy_respect_onBan
BEFORE INSERT
    ON ban FOR EACH ROW
BEGIN
    DECLARE bannedPlayerRank INT;
    DECLARE banningModRank INT;

    SELECT role INTO bannedPlayerRank FROM player WHERE id = NEW.player_id;
    SELECT role INTO banningModRank FROM player WHERE id = NEW.mod_id;

    IF bannedPlayerRank IS NOT NULL AND banningModRank IS NOT NULL AND banningModRank <= bannedPlayerRank THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Banning player must have higher compared to the banned player';
    END IF;
END;

CREATE TRIGGER check_mute_expirationDate
BEFORE INSERT
    ON mute FOR EACH ROW
BEGIN
    IF NEW.expiration_date < CURRENT_DATE THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot insert past dates';
    END IF;
END;

CREATE TRIGGER check_hierarchy_respect_onMute
BEFORE INSERT
    ON mute FOR EACH ROW
BEGIN
    DECLARE mutedPlayerRank INT;
    DECLARE mutingModRank INT;

    SELECT role INTO mutedPlayerRank FROM player WHERE id = NEW.player_id;
    SELECT role INTO mutingModRank FROM player WHERE id = NEW.mod_id;

    IF mutedPlayerRank IS NOT NULL AND mutingModRank IS NOT NULL AND mutingModRank <= mutedPlayerRank THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Muting player must have higher compared to the banned player';
    END IF;
END;

CREATE TRIGGER check_report_date
BEFORE INSERT
    ON report FOR EACH ROW
BEGIN
    IF NEW.createdAt < CURRENT_DATE THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot insert past dates';
    END IF;
END;

CREATE TRIGGER check_warn_date
BEFORE INSERT
    ON warn FOR EACH ROW
BEGIN
    IF NEW.createdAt < CURRENT_DATE THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot insert past dates';
    END IF;
END;

CREATE TRIGGER check_penalty_date
BEFORE INSERT
    ON penalty FOR EACH ROW
BEGIN
    IF NEW.expiration_date < CURRENT_DATE THEN
        SIGNAL SQLSTATE '45000'
    S   ET MESSAGE_TEXT = 'Cannot insert past dates';
    END IF;
END;

CREATE TRIGGER set_default_scenario_price_before_insert
BEFORE INSERT
    ON scenario FOR EACH ROW
BEGIN
    IF NEW.price IS NULL THEN
        CASE NEW.rarity
            WHEN 'COMMON' THEN SET NEW.price = 0;
            WHEN 'RARE' THEN SET NEW.price = 150;
            WHEN 'EPIC' THEN SET NEW.price = 250;
            WHEN 'LEGENDARY' THEN SET NEW.price = 1000;

            WHEN 'EVENT' THEN SET NEW.price = -1; -- Set to any default value for 'EVENT'
        END CASE;
    END IF;
END;

# ToDo : need to handle update on scenarios

DELIMITER //

CREATE TRIGGER assign_free_scenarios_after_creating_new_player
AFTER INSERT
    ON player FOR EACH ROW
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE scenario_id INT;
    DECLARE scenario_cursor CURSOR FOR SELECT id FROM scenario WHERE rarity = 'COMMON';
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    IF NEW.role IS NOT NULL THEN
        OPEN scenario_cursor;

        read_loop: LOOP
            FETCH scenario_cursor INTO scenario_id;
            IF done THEN
                LEAVE read_loop;
            END IF;

            INSERT INTO player_scenario (player_id, scenario_id)
            VALUES (NEW.id, scenario_id);
        END LOOP;

        CLOSE scenario_cursor;
    END IF;
END;//

DELIMITER ;

DELIMITER //

CREATE TRIGGER assign_free_scenarios_after_updating_player
AFTER UPDATE
    ON player FOR EACH ROW
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE scenario_id INT;
    DECLARE scenario_cursor CURSOR FOR SELECT id FROM scenario WHERE rarity = 'COMMON';
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    IF NEW.role IS NOT NULL THEN
        OPEN scenario_cursor;

        read_loop: LOOP
        FETCH scenario_cursor INTO scenario_id;
            IF done THEN
                LEAVE read_loop;
                END IF;
                INSERT INTO player_scenario (player_id, scenario_id)
                VALUES (NEW.id, scenario_id);
            END LOOP;

        CLOSE scenario_cursor;
    END IF;
END;//

DELIMITER ;

DELIMITER //

CREATE TRIGGER delete_player_scenario_after_demote_role_to_guest
AFTER UPDATE
    ON player FOR EACH ROW
BEGIN
    IF NEW.role IS NULL THEN
        DELETE player_scenario
        FROM player_scenario
        INNER JOIN scenario ON player_scenario.scenario_id = scenario.id
        WHERE player_scenario.player_id = NEW.id AND scenario.rarity = 'COMMON';
    END IF;
END;//

DELIMITER ;

DELIMITER //

CREATE TRIGGER assign_common_scenario_to_all_ranked_players
AFTER INSERT
    ON scenario FOR EACH ROW
    BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE player_id INT;
    DECLARE player_cursor CURSOR FOR SELECT id FROM player WHERE role IS NOT NULL;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    IF NEW.rarity = 'COMMON' THEN
        OPEN player_cursor;

        read_loop: LOOP
            FETCH player_cursor INTO player_id;
            IF done THEN
                LEAVE read_loop;
            END IF;
            INSERT INTO player_scenario (player_id, scenario_id)
            VALUES (player_id, NEW.id);
        END LOOP;

        CLOSE player_cursor;
    END IF;
END; //

DELIMITER ;

DELIMITER //

CREATE PROCEDURE generateCode(IN codeLength INT)
BEGIN
    DECLARE charSet VARCHAR(62) DEFAULT 'azertyuiopqsdfghjklmwxcvbn1234567890AZERTYUIOPQSDFGHJKLMWXCVBN';
    DECLARE output VARCHAR(255) DEFAULT '';
    DECLARE i INT DEFAULT 0;

    WHILE i < codeLength DO
        SET output = CONCAT(output, SUBSTRING(charSet, FLOOR(RAND() * CHAR_LENGTH(charSet)) + 1, 1));
        SET i = i + 1;
    END WHILE;

    SELECT output;
END//

DELIMITER ;

DELIMITER //

CREATE TRIGGER generate_player_link_code_after_insert
AFTER INSERT
    ON player FOR EACH ROW
BEGIN
    DECLARE code CHAR(6);

    CALL generateCode(6, @code);

    INSERT INTO player_link (player_id, code, discord_id, connected)
    VALUES (NEW.id, @code, '', FALSE);
END;//

DELIMITER ;

############################################
################## EVENTS ##################
############################################

SET GLOBAL event_scheduler = ON;

CREATE EVENT IF NOT EXISTS delete_expired_bans
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE
DO
    DELETE FROM saru_db_mc.ban WHERE expiration_date < CURRENT_DATE;

CREATE EVENT IF NOT EXISTS delete_expired_mutes
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE
DO
    DELETE FROM saru_db_mc.mute WHERE expiration_date < CURRENT_DATE;

CREATE EVENT IF NOT EXISTS delete_expired_penalties
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE
DO
    DELETE FROM saru_db_mc.penalty WHERE expiration_date < CURRENT_DATE;
-- #}