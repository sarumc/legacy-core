<?php

declare(strict_types=1);

namespace saru\core\network\packet\portal;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use saru\core\network\Network;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\ProtocolInfo;

class AuthResponseBasePacket extends BasePacket
{
    public const int NETWORK_ID = ProtocolInfo::AUTH_RESPONSE_PACKET;

    public const int RESPONSE_SUCCESS = 0;
    public const int RESPONSE_UNSUPPORTED_PROTOCOL = 1;
    public const int RESPONSE_INCORRECT_SECRET = 2;
    public const int RESPONSE_ALREADY_CONNECTED = 3;
    public const int RESPONSE_UNAUTHENTICATED = 4;

	private int $protocol;
    private int $status;

    public static function create(int $protocol, int $status): self
    {
        $result = new self;
        $result->protocol = $protocol;
        $result->status = $status;
        return $result;
    }

	public function getProtocol(): int
	{
		return $this->protocol;
	}

	public function getStatus(): int
	{
		return $this->status;
	}

    protected function decodePayload(PacketSerializer $in): void
    {
        $this->protocol = $in->getLInt();
        $this->status = $in->getByte();
    }

    protected function encodePayload(PacketSerializer $out): void
    {
        $out->putLInt($this->protocol);
        $out->putByte($this->status);
    }

    public function handlePacket(): void
    {
	    Network::getInstance()->handleAuthResponse($this);
    }
}
