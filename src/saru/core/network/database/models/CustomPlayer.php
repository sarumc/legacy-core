<?php

declare(strict_types=1);

namespace saru\core\network\database\models;

use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use saru\core\player\ERank;

final class CustomPlayer extends Player {

    private ERank $rank;
    private ?string $ip;
    private ?int $banana;
    private ?int $host;

    private ?bool $scoreboard;
    private ?bool $friendRequest;
    private ?bool $friendRequestNotification;

    private ?bool $privateMessage;
    private ?bool $privateMessageNotification;
    private ?bool $privateMessageNotificationSound;

    private ?int $kills;
    private ?int $deaths;
    private ?int $wins;
    private ?int $looses;
    private ?int $gamePlayed;

    private array $friends = [];
    private array $cosmetics = [];

    private string $discordId;
    private ?string $code = null;
    private string $linkStatus;
    private ?bool $connected;

    public function getRank(): ERank {
        return $this->rank;
    }

    public function getName(): string {
        return str_replace(" ", "_", parent::getName());
    }

    public function getUuid() : string {
        return $this->getUniqueId()->toString();
    }

    public function playSound(string $name, float $volume = 0.5) : void {
        $pk = new PlaySoundPacket();
        $pk->soundName = $name;
        $pk->pitch = 1;
        $pk->x = $this->getPosition()->x;
        $pk->y = $this->getPosition()->y;
        $pk->z = $this->getPosition()->z;
        $pk->volume = $volume;
        $this->getNetworkSession()->sendDataPacket($pk);
    }

    public function sendPrivateMessage(CustomPlayer $target, string $message) : void {
        if(!$this->privateMessage) return;
        if($this->privateMessageNotificationSound) $target->playSound("note.bell");

        if($this->privateMessageNotification) {
            $target->sendToastNotification("{$this->getName()} just sent you a message.", "{$message}");

        } else {
            $target->sendMessage(TextFormat::GRAY . "(" . TextFormat::GRAY . "From {$this->rank->getColor()}{$this->getName()}" . TextFormat::GRAY . ") » " . TextFormat::WHITE . $message);
            $this->sendMessage(TextFormat::GRAY . "(" . TextFormat::GRAY . "To {$target->rank->getColor()}{$target->getName()}" . TextFormat::GRAY . ") » " . TextFormat::WHITE . $message);
        }
    }
}