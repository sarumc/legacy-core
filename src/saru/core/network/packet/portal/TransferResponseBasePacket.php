<?php

declare(strict_types=1);

namespace saru\core\network\packet\portal;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use Ramsey\Uuid\UuidInterface;
use saru\core\network\Network;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\ProtocolInfo;

class TransferResponseBasePacket extends BasePacket
{
    public const int NETWORK_ID = ProtocolInfo::TRANSFER_RESPONSE_PACKET;

    public const int RESPONSE_SUCCESS = 0;
    public const int RESPONSE_SERVER_NOT_FOUND = 1;
    public const int RESPONSE_ALREADY_ON_SERVER = 2;
    public const int RESPONSE_PLAYER_NOT_FOUND = 3;
    public const int RESPONSE_ERROR = 4;

    public UuidInterface $playerUUID;
    public int $status;
    public string $error = "";

    public static function create(UuidInterface $playerUUID, int $status, string $error = ""): self
    {
        $result = new self;
        $result->playerUUID = $playerUUID;
        $result->status = $status;
        $result->error = $error;

        return $result;
    }

    public function getPlayerUUID(): UuidInterface
    {
        return $this->playerUUID;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getError(): string
    {
        return $this->error;
    }

    protected function decodePayload(PacketSerializer $in): void
    {
        $this->playerUUID = $in->getUUID();
        $this->status = $in->getByte();
        if($this->status === self::RESPONSE_ERROR){
            $this->error = $in->getString();
        }
    }

    protected function encodePayload(PacketSerializer $out): void
    {
        $out->putUUID($this->playerUUID);
        $out->putByte($this->status);
        if($this->status === self::RESPONSE_ERROR){
            $out->putString($this->error);
        }
    }

    public function handlePacket(): void
    {
        Network::getInstance()->handleTransferResponse($this);
    }
}
