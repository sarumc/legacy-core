<?php

declare(strict_types=1);

namespace saru\core\player;

use pocketmine\lang\Translatable;
use pocketmine\network\mcpe\protocol\TransferPacket;
use pocketmine\player\Player;
use saru\core\utils\Internet;

final class SPlayer extends Player {

    public function getName() : string {
        return str_replace(" ", "_", $this->getName());
    }

    public function getPing() : int|null {
        return $this->getNetworkSession()->getPing();
    }

    public function sendMessage(Translatable|string $message, array $options, bool $translate = true): void
    {
        if ($message instanceof Translatable) {
            parent::sendMessage($message); // ToDO: Implement translation
            return;
        }

        parent::sendMessage($message);
    }

    public function transfer(string $address, int $port = 19132, Translatable|string|null $message = null): bool
    {
        $pk = new TransferPacket();
        $pk->address = $address;
        $pk->port = $port;

        $this->getNetworkSession()->sendDataPacket($pk);
        return parent::transfer($address, $port, $message);
    }

    public function getRank() : SPlayerRank {
        return SPlayerRank::RANK_ADMIN; // ToDO: Implement rank system
    }

    public function getCountry() : string {
        $defaultLanguage = "en";

        $host = "http://ip-api.com/php";
        if(!Internet::isOnline($host)) return $defaultLanguage;

        try {
            $response = file_get_contents($host . $this->getNetworkSession()->getIp());
            if ($response === false) {
                throw new \RuntimeException("Failed to retrieve data from IP API.");
            }

            $query = unserialize($response);
            if ($query === false || !isset($query["status"])) {
                throw new \RuntimeException("Invalid response from IP API.");
            }

            if ($query["status"] === "success") {
                $countryCode = strtolower($query["countryCode"]);

                $englishSpeakingCountries = ["en", "us"];
                $frenchSpeakingCountries = ["fr", "be", "lu", "ca"];

                if (in_array($countryCode, $englishSpeakingCountries, true)) {
                    return "en";
                }

                if (in_array($countryCode, $frenchSpeakingCountries, true)) {
                    return "fr";
                }
            }
        } catch (\Exception $e) {
            return $defaultLanguage;
        }

        return $defaultLanguage;
    }
}