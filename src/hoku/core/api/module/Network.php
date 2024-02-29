<?php

declare(strict_types=1);

namespace hoku\core\api\module;

use hoku\core\Core;
use JetBrains\PhpStorm\Pure;

final class Network {

    const ADDRESS = "hoku.fun";

    /**
     * Server array "name" => port
     *
     * @var array|int[]
     */
    public static array $servers = [
        "Lobby" => 19132,
    ];

    /**
     * Server array port => "name"
     *
     * @var array|string[]
     */
    public static array $names = [
        19132 => "Lobby",
    ];

    /**
     * Return server's ports array
     *
     * @return array|int[]
     */
    public function getServers() : array {
        return self::$servers;
    }

    /**
     * Return server's names array
     *
     * @return array|string[]
     */
    public function getNames() : array {
        return self::$names;
    }

    /**
     * Return a server
     *
     * @return string
     */
    public function getServer() : string {
        $port = Core::getInstance()->getServer()->getPort();
        if (isset(self::getNames()[$port])) {
            return self::getNames()[$port];
        }
        return "None";
    }

    /**
     * Return a server following the port
     *
     * @param int $port
     * @return string
     */
   public function getServerByPort(int $port) : string {
        if (isset(self::getNames()[$port])) {
            return self::getNames()[$port];
        }
        return "None";
   }
}