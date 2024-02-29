<?php

declare(strict_types=1);

namespace hoku\core\database;

use hoku\core\Core;
use hoku\core\database\async\AsyncQuery;
use hoku\core\database\async\LoadDataAsync;
use hoku\core\utils\interfaces\Constants;
use JetBrains\PhpStorm\ArrayShape;
use JsonSerializable;
use Exception;
use mysqli;
use pocketmine\Server;

class Connection implements JsonSerializable, Constants {
    private string $host, $username, $password, $database_name;
    private int $port;

    public function __construct() {
        $this->host = self::HOST;
        $this->username = self::USERNAME;
        $this->password = self::PASSWORD;
        $this->database_name = self::DATABASE_NAME;
        $this->port = self::PORT;
    }

    /**
     * Create a new Mysqli instance.
     *
     * @return mysqli
     * @throws Exception
     */
    public function newMySQLi() : \mysqli {
        $my = @new \mysqli($this->host, $this->username, $this->password, $this->database_name, $this->port);
        if($my->connect_error) {
            throw new Exception($my->error);
        }

        return $my;
    }

    public static function loadData() : void {
        foreach([
            "CREATE TABLE IF NOT EXISTS `gambler` (`uuid` VARCHAR(255), `name` VARCHAR(16), `rank` INT, `bananas` INT, `hosts` INT, `lang` VARCHAR(2), `cape` INT)",
            "CREATE TABLE IF NOT EXISTS `cosmetics` (`uuid` VARCHAR(255), `capes` VARCHAR(255), `emotes` VARCHAR(255), `trails` VARCHAR(255))",

            "CREATE TABLE IF NOT EXISTS `ban` (`uuid` VARCHAR(255), `mod` VARCHAR(16), `expiration` VARCHAR(100), `bannedAt` VARCHAR(100), `reason` TEXT)",
            "CREATE TABLE IF NOT EXISTS `mute` (`uuid` VARCHAR(255), `mod` VARCHAR(16), `expiration` VARCHAR(100), `mutedAt` VARCHAR(100), `reason` TEXT)"

        ] as $query) {
            (new Connection)->sendQuery($query);
        }

        Core::getInstance()->getServer()->getAsyncPool()->submitTask(new LoadDataAsync());
    }

    /**
     * Call the AsyncQuery class in order to create some sql request in asynchronous way.
     *
     * @param string $query
     * @return void
     */
    public function sendQuery(string $query) : void {
        Server::getInstance()->getAsyncPool()->submitTask(new AsyncQuery($query));
    }

    /**
     * Reconnect to an old mysqli instance.
     *
     * @param mysqli $db
     * @return void
     * @throws Exception
     */
    public function reconnectMySQLi(\mysqli &$db) : void {
        $db->connect($this->host, $this->username, $this->password, $this->database_name);
        if($db->connect_error) {
            throw new Exception($db->error);
        }
    }

    /**
     * Return mysqli credentials with a masked password
     *
     * @return array
     */
    #[ArrayShape(["host" => "string", "username" => "string", "password" => "string", "database-name" => "string", "port" => "int"])] public function debugInfo() : array {
        return [
            "host" => $this->host,
            "username" => $this->username,
            "password" => str_repeat("*", strlen(($this->password))),
            "database-name" => $this->database_name,
            "port" => $this->port
        ];
    }

    /**
     * Serialize mysqli credentials in a JSON format (yes with the password :p)
     *
     * @return array
     */
    #[ArrayShape(["host" => "string", "username" => "string", "password" => "string", "database-name" => "string", "port" => "int"])] public function jsonSerialize() : array {
        return [
            "host" => $this->host,
            "username" => $this->username,
            "password" => $this->password,
            "database-name" => $this->database_name,
            "port" => $this->port
        ];
    }
}