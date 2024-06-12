<?php

declare(strict_types=1);

namespace saru\core\network\packet\portal;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use Ramsey\Uuid\UuidInterface;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\ProtocolInfo;

class FindPlayerRequestBasePacket extends BasePacket
{
    public const int NETWORK_ID = ProtocolInfo::FIND_PLAYER_REQUEST_PACKET;

    public UuidInterface $playerUUID;
    public string $playerName;

    public static function create(UuidInterface $uuid, string $name): self
    {
        $result = new self;
        $result->playerUUID = $uuid;
        $result->playerName = $name;
        return $result;
    }

    public function decodePayload(PacketSerializer $in): void
    {
        $this->playerUUID = $in->getUUID();
        $this->playerName = $in->getString();
    }

    public function encodePayload(PacketSerializer $out): void
    {
        $out->putUUID($this->playerUUID);
        $out->putString($this->playerName);
    }

    public function handlePacket(): void
    {
        // NOOP
    }
}
