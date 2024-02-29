<?php

declare(strict_types=1);

namespace hoku\core\api\form;

use pocketmine\form\Form as IForm;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use pocketmine\player\Player;

abstract class Form implements IForm {
    /** @var array */
    protected array $data = [];

    /** @var callable|null */
    private $callable;

    public function __construct(?callable $callable) {
        $this->callable = $callable;
    }

    /**
     * set the to return (button etc.) in array format.
     *
     * @param array $data
     */
    public function setData(array $data) : void {
        $this->data = $data;
    }

    /**
     * Returns the data (button etc.) in array format.
     *
     * @return array
     */
    public function getData() : array {
        return $this->data;
    }

    /**
     * Data processing, nothing more.
     *
     * @param $data
     * @return void
     */
    public function processData(&$data) : void {}

    /**
     * Serialize data into JSON format
     *
     * @return array
     */
    public function jsonSerialize() : array {
        return $this->data;
    }

    /**
     * Get the callable of the form
     *
     * @return callable|null
     */
    public function getCallable(): ?callable {
        return $this->callable;
    }

    /**
     * Set a callable in your form
     *
     * @param callable|null $callable
     * @return callable
     */
    public function setCallable(?callable $callable) : callable {
        return $this->callable = $callable;
    }

    /**
     * Handles a form response from a player
     *
     * @param Player $player
     * @param mixed $data
     */
    public function handleResponse(Player $player, $data) : void {
        $this->processData($data);
        $callable = $this->getCallable();

        if($callable !== null) {
            $callable($player, $data);
        }
    }

    /**
     * Send a form with Pop Sound to a player
     *
     * @param Player $player
     * @return void
     */
    public function sendToPlayer(Player $player) : void {
        $pk = new LevelSoundEventPacket();
        $pk->sound = LevelSoundEvent::POP;
        $pk->position = $player->getPosition();
        $player->getNetworkSession()->sendDataPacket($pk);

        $player->sendForm($this);
    }
}