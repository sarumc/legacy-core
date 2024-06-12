<?php

declare(strict_types=1);

namespace saru\core\network;

use pocketmine\snooze\SleeperNotifier;
use pocketmine\utils\SingletonTrait;
use saru\core\Core;
use saru\core\network\packet\PacketPool;
use saru\core\thread\SocketThread;

class Network {
   use SingletonTrait;

    /** @var Closure[] */
    private array $transferring = [];

    /** @var Closure[] */
    private array $playerInfoRequests = [];

    /** @var Closure[] */
    private array $serverListRequests = [];

    /** @var Closure[] */
    private array $findPlayerRequests = [];

    /** @var int[] */
    private  array $playerLatencies = [];

    private static SocketThread $thread;

    public function __construct() {
        self::setInstance($this);
    }

    public static function setup(Core $plugin): void {
        PacketPool::init();

        $plugin->getServer()->getTickSleeper()->addNotifier(function () {
            while (($buffer = $this->thread->getBuffer()) !== null) {
                $stream = new PacketSerializer($buffer);
                $packet = PacketPool::getPacket($stream->getBuffer());
                $packet->decodePayload($stream);
                $packet->handlePacket();
            }
        });

        self::$thread = new SocketThread("", 0, "", "", new SleeperNotifier());
    }
}