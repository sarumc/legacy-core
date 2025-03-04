<?php

declare(strict_types=1);

namespace saru\core\database;

class Queries {

	public const CREATE_PLAYER = "INSERT INTO player (name, lang) VALUES (:name, :lang);";
	public const UPDATE_PLAYER_LANG = "UPDATE player SET lang = :lang WHERE name = :name;";
	public const GET_PLAYER_LANG = "SELECT lang FROM player WHERE name = :name;";
	public const DELETE_PLAYER = "DELETE FROM player WHERE name = :name;";

}