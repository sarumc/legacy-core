<?php

declare(strict_types=1);

namespace saru\core\database;

class Queries {

    // PLAYER TABLE
    public const CREATE_PLAYER = "
        START TRANSACTION;
        INSERT INTO player (uuid, name, lang,) VALUES (:uuid, :name, :lang);
        INSERT INTO player_stats (uuid) VALUES (:uuid);
        INSERT INTO player_link (uuid) VALUES (:uuid);
        INSERT INTO player_settings (uuid) VALUES (:uuid);
        COMMIT;
    ";

    public const UPDATE_PLAYER_NAME = "UPDATE player SET name = :name WHERE uuid = :uuid;";
    public const UPDATE_PLAYER_LANG = "UPDATE player SET lang = :lang WHERE uuid = :uuid;";
    public const UPDATE_PLAYER_ROLE = "UPDATE player SET role = :role WHERE uuid = :uuid;";

    // PLAYER TABLE: COINS (BANANA) SYSTEM
    public const DECREASE_PLAYER_BANANA = "UPDATE player_stats SET banana = banana - :amount WHERE uuid = :uuid;";
    public const INCREASE_PLAYER_BANANA = "UPDATE player_stats SET banana = banana + :amount WHERE uuid = :uuid;";

    // PLAYER TABLE: HOST SYSTEM
    public const USE_PLAYER_HOST = "UPDATE player_stats SET host = host - 1 WHERE uuid = :uuid;";
    public const ADD_PLAYER_HOST = "UPDATE player_stats SET host = host + 1 WHERE uuid = :uuid;";

    // FRIEND TABLE
    public const NEW_FRIEND_REQUEST = "INSERT INTO friend_request (sender_id, receiver_id) VALUES (:sender_id, :receiver_id);";
    public const ACCEPT_FRIEND_REQUEST = "INSERT INTO friend (player_id, friend_id) VALUES (:player_id, :friend_id);";

    // OTHER PLAYER SUB_TABLES
    public const UPDATE_PLAYER_STATS = "UPDATE player_stats SET banana = :banana, host = :host WHERE uuid = :uuid;";
    public const UPDATE_PLAYER_SETTINGS = "UPDATE player_settings SET settings = :settings WHERE uuid = :uuid;";

    // BAN TABLE
    public const IS_PLAYER_BANNED = "SELECT * FROM ban WHERE player_id = :player_id AND expiration_date > CURRENT_TIMESTAMP;";
    public const BAN_PLAYER = "INSERT INTO ban (player_id, staff_id, reason, expiration_date) VALUES (:player_id, :staff_id, :reason, :expiration_date);";
    public const UNBAN_PLAYER = "UPDATE ban SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;";

    // MUTE TABLE
    public const IS_PLAYER_MUTED = "SELECT * FROM mute WHERE player_id = :player_id AND expiration_date > CURRENT_TIMESTAMP;";
    public const MUTE_PLAYER = "INSERT INTO mute (player_id, staff_id, reason, expiration_date) VALUES (:player_id, :staff_id, :reason, :expiration_date);";
    public const UNMUTE_PLAYER = "UPDATE mute SET expiration_date = CURRENT_TIMESTAMP WHERE player_id = :player_id;";

    // OTHER SANCTION TABLES (WARN & REPORT)
    public const WARN_PLAYER = "INSERT INTO warn (player_id, staff_id, reason) VALUES (:player_id, :staff_id, :reason);";
    public const REPORT_PLAYER = "INSERT INTO report (player_id, victim_id, reason, created_at) VALUES (:player_id, :victim_id, :reason, CURRENT_TIMESTAMP);";
}