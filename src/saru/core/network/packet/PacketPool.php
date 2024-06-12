<?php

declare(strict_types=1);

namespace SaruMc\Core\saru\core\network\packet;

use pocketmine\utils\Binary;
use pocketmine\utils\BinaryDataException;
use saru\core\network\packet\Packet;
use saru\core\network\packet\portal\AuthRequestPacket;
use saru\core\network\packet\portal\AuthResponsePacket;
use saru\core\network\packet\portal\FindPlayerRequestPacket;
use saru\core\network\packet\portal\FindPlayerResponsePacket;
use saru\core\network\packet\portal\PlayerInfoRequestPacket;
use saru\core\network\packet\portal\PlayerInfoResponsePacket;
use saru\core\network\packet\portal\RegisterServerPacket;
use saru\core\network\packet\portal\ServerListRequestPacket;
use saru\core\network\packet\portal\ServerListResponsePacket;
use saru\core\network\packet\portal\TransferRequestPacket;
use saru\core\network\packet\portal\TransferResponsePacket;
use saru\core\network\packet\portal\UnknownPacket;
use saru\core\network\packet\portal\UpdatePlayerLatencyPacket;

class PacketPool
{
    /** @var Packet[] */
    private static array $pool = [];

    public static function init(): void
    {
        static::registerPacket(new AuthRequestPacket());
        static::registerPacket(new AuthResponsePacket());
        static::registerPacket(new RegisterServerPacket());
        static::registerPacket(new TransferRequestPacket());
        static::registerPacket(new TransferResponsePacket());
        static::registerPacket(new PlayerInfoRequestPacket());
        static::registerPacket(new PlayerInfoResponsePacket());
        static::registerPacket(new ServerListRequestPacket());
        static::registerPacket(new ServerListResponsePacket());
        static::registerPacket(new FindPlayerRequestPacket());
        static::registerPacket(new FindPlayerResponsePacket());
        static::registerPacket(new UpdatePlayerLatencyPacket());
    }

    public static function registerPacket(Packet $packet): void
    {
        static::$pool[$packet->pid()] = clone $packet;
    }

    public static function getPacketById(int $pid): Packet
    {
        return isset(static::$pool[$pid]) ? clone static::$pool[$pid] : new UnknownPacket();
    }

    /**
     * @throws BinaryDataException
     */
    public static function getPacket(string $buffer): Packet
    {
        return static::getPacketById(Binary::readLShort($buffer));
    }
}
