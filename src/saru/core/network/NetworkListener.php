<?php

declare(strict_types=1);

namespace saru\core\network;

use pocketmine\entity\Attribute;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerPreLoginEvent;
use pocketmine\event\server\DataPacketReceiveEvent;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\ModalFormRequestPacket;
use pocketmine\network\mcpe\protocol\ModalFormResponsePacket;
use pocketmine\network\mcpe\protocol\NetworkStackLatencyPacket;
use pocketmine\network\mcpe\protocol\ResourcePacksInfoPacket;
use pocketmine\network\mcpe\protocol\ServerSettingsResponsePacket;
use pocketmine\network\mcpe\protocol\types\entity\Attribute as NetworkAttribute;
use pocketmine\network\mcpe\protocol\types\resourcepacks\ResourcePackInfoEntry;
use pocketmine\network\mcpe\protocol\UpdateAttributesPacket;
use pocketmine\scheduler\CancelTaskException;
use pocketmine\scheduler\ClosureTask;
use pocketmine\utils\TextFormat;
use saru\core\Core;
use saru\core\database\models\player\CustomPlayer;

/**
 * NetworkListener is a class implementing the Listener interface,
 * responsible for handling various network-related events and interactions
 * within a server environment, such as managing player pre-login, data packet
 * transmissions, and form submissions.
 */
class NetworkListener implements Listener {

    private array $callbacks = [];
    private Core $plugin;

    public function __construct(Core $plugin)
    {
        $this->plugin = $plugin;
    }

    /**
     * Handles the pre-login event for a player. Ensures that only whitelisted players are allowed
     * to join the server. If the player is not whitelisted, they are kicked with a custom message.
     *
     * @param PlayerPreLoginEvent $event The event triggered when a player attempts to log in.
     * @return void
     */
    public function onPreLogin(PlayerPreLoginEvent $event) : void {
        $player = $event->getPlayerInfo();

        if(!$this->plugin->getServer()->isWhitelisted($player->getUsername())) {
            $event->setKickFlag(
                PlayerPreLoginEvent::KICK_FLAG_SERVER_WHITELISTED,
                TextFormat::DARK_BLUE . "- " . TextFormat::RED . "Server in maintenance " . TextFormat::DARK_BLUE . "-\n" .
                TextFormat::AQUA . "       discord.gg/saru        "
            );
        }
    }

    /**
     * Handles the event when data packets are sent. The method processes the packets within the event
     * and performs specific actions for certain packet types, such as scheduling tasks to update attributes
     * or modifying resource pack entries.
     *
     * @param DataPacketSendEvent $event The event containing the data packets to be sent and their targets.
     * @return void
     */
    public function onDataPacketSend(DataPacketSendEvent $event) : void {
        foreach ($event->getPackets() as $pk) {
            if($pk instanceof ModalFormRequestPacket || $pk instanceof ServerSettingsResponsePacket) {
                foreach($event->getTargets() as $session) {
                    $this->plugin->getScheduler()->scheduleDelayedTask(new ClosureTask(function() use($session) : void {
                        $player = $session->getPlayer();
                        if($player instanceof CustomPlayer) {
                            $this->onPacketSend($player, function() use($player, $session) : void {
                                if($player->isOnline()) {
                                    $times = 5; // send for up to 5 x 10 ticks (or 2500ms)
                                    $this->plugin->getScheduler()->scheduleRepeatingTask(new ClosureTask(static function() use($player, $session, &$times) : void {
                                        if(--$times >= 0 && $session->isConnected()) {
                                            $entries = [];
                                            $attr = $player->getAttributeMap()->get(Attribute::EXPERIENCE_LEVEL);
                                            /** @noinspection NullPointerExceptionInspection */
                                            $entries[] = new NetworkAttribute($attr->getId(), $attr->getMinValue(), $attr->getMaxValue(), $attr->getValue(), $attr->getDefaultValue(), []);
                                            $session->sendDataPacket(UpdateAttributesPacket::create($player->getId(), $entries, 0));
                                            return;
                                        }

                                        throw new CancelTaskException("Maximum retries exceeded");
                                    }), 10);
                                }
                            });
                        }
                    }), 1);
                }
            } else if($pk instanceof ResourcePacksInfoPacket) {
                foreach($pk->resourcePackEntries as $index => $entry){
                    $key = openssl_digest(php_uname(), "MD5", true) . "TODO";
                    $pk->resourcePackEntries[$index] = new ResourcePackInfoEntry(
                        $entry->getPackId(), $entry->getVersion(),
                        $entry->getSizeBytes(), $key,
                        $entry->getSubPackName(),
                        $entry->getPackId()->toString(), $entry->hasScripts(),
                        $entry->isRtxCapable()
                    );
                }
            }
        }
    }

    public function onPacketReceive(DataPacketReceiveEvent $event) : void {
        $packet = $event->getPacket();
        $player = $event->getOrigin()->getPlayer();

        if ($player instanceof CustomPlayer) {
            if ($packet instanceof ModalFormResponsePacket) {
                if ($packet->formId == 9800) {
                    $data = (array)json_decode($packet->formData);
                    $player->onFormSubmit(9800, $data);
                }
            } else if ($packet instanceof NetworkStackLatencyPacket && isset($this->callbacks[$id = $player->getId()][$ts = $packet->timestamp])) {
                $cb = $this->callbacks[$id][$ts];
                unset($this->callbacks[$id][$ts]);
                if (count($this->callbacks[$id]) === 0){
                    unset($this->callbacks[$id]);
                }
                $cb();

            } /*else if($packet instanceof EmoteListPacket) {
                return;

            } else if($packet instanceof EmotePacket) {
                $player->emote($packet->getEmoteId());

            } else if ($packet instanceof ContainerClosePacket) {
                $this->cancel_send = false;
                $player->sendDataPacket($packet, false, true);
                $this->cancel_send = true;
            }*/
        }
    }

    /**
     * Handles the sending of a network stack latency packet to the specified player.
     *
     * @param CustomPlayer $player The player to whom the packet will be sent.
     * @param \Closure $callback A callback function to be executed upon receiving a response for the sent packet.
     * @return void
     */
    private function onPacketSend(CustomPlayer $player, \Closure $callback) {
        $ts = mt_rand() * 1000;
        $pk = new NetworkStackLatencyPacket();
        $pk->timestamp = $ts;
        $pk->needResponse = true;
        $player->getNetworkSession()->sendDataPacket($pk);
        $this->callbacks[$player->getId()][$ts] = $callback;
    }
}