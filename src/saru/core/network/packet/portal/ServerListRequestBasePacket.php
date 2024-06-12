<?php
declare(strict_types=1);

namespace saru\core\network\packet\portal;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\ProtocolInfo;

class ServerListRequestBasePacket extends BasePacket
{

    public const int NETWORK_ID = ProtocolInfo::SERVER_LIST_REQUEST_PACKET;

    public static function create(): self
    {
        return new self;
    }

    public function decodePayload(PacketSerializer $in): void
    {
    }

    public function encodePayload(PacketSerializer $out): void
    {
    }

    public function handlePacket(): void
    {
        // NOOP
    }
}
