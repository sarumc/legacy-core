<?php

declare(strict_types=1);

namespace saru\core\network\packet;

use pocketmine\utils\Binary;
use pocketmine\utils\BinaryDataException;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\portal\AuthRequestBasePacket;
use saru\core\network\packet\portal\AuthResponseBasePacket;
use saru\core\network\packet\portal\FindPlayerRequestBasePacket;
use saru\core\network\packet\portal\FindPlayerResponseBasePacket;
use saru\core\network\packet\portal\PlayerInfoRequestBasePacket;
use saru\core\network\packet\portal\PlayerInfoResponseBasePacket;
use saru\core\network\packet\portal\RegisterServerBasePacket;
use saru\core\network\packet\portal\ServerListRequestBasePacket;
use saru\core\network\packet\portal\ServerListResponseBasePacket;
use saru\core\network\packet\portal\TransferRequestBasePacket;
use saru\core\network\packet\portal\TransferResponseBasePacket;
use saru\core\network\packet\portal\UnknownBasePacket;
use saru\core\network\packet\portal\UpdatePlayerLatencyBasePacket;

class PacketPool
{
    /** @var BasePacket[] */
    private static array $pool = [];

    public static function init(): void
    {
        static::registerPacket(new AuthRequestBasePacket());
        static::registerPacket(new AuthResponseBasePacket());
        static::registerPacket(new RegisterServerBasePacket());
        static::registerPacket(new TransferRequestBasePacket());
        static::registerPacket(new TransferResponseBasePacket());
        static::registerPacket(new PlayerInfoRequestBasePacket());
        static::registerPacket(new PlayerInfoResponseBasePacket());
        static::registerPacket(new ServerListRequestBasePacket());
        static::registerPacket(new ServerListResponseBasePacket());
        static::registerPacket(new FindPlayerRequestBasePacket());
        static::registerPacket(new FindPlayerResponseBasePacket());
        static::registerPacket(new UpdatePlayerLatencyBasePacket());
    }

    public static function registerPacket(BasePacket $packet): void
    {
        static::$pool[$packet->pid()] = clone $packet;
    }

    public static function getPacketById(int $pid): BasePacket
    {
        return isset(static::$pool[$pid]) ? clone static::$pool[$pid] : new UnknownBasePacket();
    }

    /**
     * @throws BinaryDataException
     */
    public static function getPacket(string $buffer): BasePacket
    {
        return static::getPacketById(Binary::readLShort($buffer));
    }
}
