<?php

declare(strict_types=1);

namespace saru\core\network\packet\portal;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use Ramsey\Uuid\UuidInterface;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\ProtocolInfo;

class PlayerInfoRequestBasePacket extends BasePacket
{
    public const int NETWORK_ID = ProtocolInfo::PLAYER_INFO_REQUEST_PACKET;

    public UuidInterface $playerUUID;

    public static function create(UuidInterface $playerUUID): self
    {
        $result = new self;
        $result->playerUUID = $playerUUID;
        return $result;
    }

    public function decodePayload(PacketSerializer $in): void
    {
        $this->playerUUID = $in->getUUID();
    }

    public function encodePayload(PacketSerializer $out): void
    {
        $out->putUUID($this->playerUUID);
    }

    public function handlePacket(): void
    {
        // NOOP
    }
}
