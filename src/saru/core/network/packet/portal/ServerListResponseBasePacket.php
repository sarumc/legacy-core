<?php
declare(strict_types=1);

namespace saru\core\network\packet\portal;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use saru\core\network\Network;
use saru\core\network\packet\base\BasePacket;
use saru\core\network\packet\portal\types\ServerListEntry;
use saru\core\network\packet\ProtocolInfo;

class ServerListResponseBasePacket extends BasePacket
{
    public const int NETWORK_ID = ProtocolInfo::SERVER_LIST_RESPONSE_PACKET;

    /** @var ServerListEntry[] */
    private array $servers = [];

    /**
     * @return ServerListEntry[]
     */
    public function getServers(): array
    {
        return $this->servers;
    }

    /**
     * @param ServerListEntry[] $servers
     */
    public static function create(array $servers): self
    {
        $result = new self;
        $result->servers = $servers;
        return $result;
    }

    public function decodePayload(PacketSerializer $in): void
    {
        for($i = 0, $count = $in->getLInt(); $i < $count; ++$i) {
            $this->servers[$i] = ServerListEntry::create(
                $in->getString(),
                $in->getLLong(),
            );
        }
    }

    public function encodePayload(PacketSerializer $out): void
    {
        $out->putLInt(count($this->servers));
        foreach($this->servers as $server){
            $out->putString($server->getName());
            $out->putLLong($server->getPlayerCount());
        }
    }

    public function handlePacket(): void
    {
        Network::getInstance()->handleServerListResponse($this);
    }
}
