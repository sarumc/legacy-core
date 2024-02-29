<?php

declare(strict_types=1);

namespace hoku\core\api\module;

use hoku\core\Core;
use hoku\core\HPlayer;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\network\mcpe\protocol\RemoveObjectivePacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

final class ScoreBoard {

    const LOBBY = 0;
    const UHC = 1;

    /** @var array $sidebar */
    private static array $sidebar = [];

    /** @var array $list */
    private static array $list = [];

    /**
     * Send a scoreboard following the games
     *
     * @param HPlayer $player
     * @param int $type
     * @return void
     */
    public static function sendScoreboardForGame(HPlayer $player, int $type) : void {
        if($player->isOnline()) {
            switch ($type) {
                case self::LOBBY:
                    switch($player->getLang()) {
                        case "en":
                            self::createScoreboard($player, "sidebar", "§l§bLobby", false);
                            self::setScore($player, "sidebar", "§r––––––––––––––––––––––----------", 1, 1);
                            self::setScore($player, "sidebar", TextFormat::BLUE . " §l» Infos §r§7(" . count(Server::getInstance()->getOnlinePlayers()) . ")", 2, 2);
                            self::setScore($player, "sidebar", "   §fRank: §b" . HPlayer::RANK[$player->getRank()], 3, 3);
                            self::setScore($player, "sidebar", "   §fBananas: §b{$player->getBananas()}", 4, 4);
                            self::setScore($player, "sidebar", "   §fHosts: §b{$player->getHosts()}", 5, 5);
                            self::setScore($player, "sidebar", "  ", 6, 6);
                            self::setScore($player, "sidebar", " §l§bhoku.fun", 7, 7);
                            self::setScore($player, "sidebar", "––––––––––––––––––––––----------", 8, 8);
                        break;

                        case "fr":
                            self::createScoreboard($player, "sidebar", "§l§bLobby", false);
                            self::setScore($player, "sidebar", "§r––––––––––––––––––––––----------", 1, 1);
                            self::setScore($player, "sidebar", TextFormat::BLUE . " §l» Infos §r§7(" . count(Server::getInstance()->getOnlinePlayers()) . ")", 2, 2);
                            self::setScore($player, "sidebar", "   §fGrade: §b" . HPlayer::RANK[$player->getRank()], 3, 3);
                            self::setScore($player, "sidebar", "   §fBananes: §b{$player->getBananas()}", 4, 4);
                            self::setScore($player, "sidebar", "   §fHosts: §b{$player->getHosts()}", 5, 5);
                            self::setScore($player, "sidebar", "  ", 6, 6);
                            self::setScore($player, "sidebar", " §l§bhoku.fun", 7, 7);
                            self::setScore($player, "sidebar", "––––––––––––––––––––––----------", 8, 8);
                        break;
                    }

                break;

                case self::UHC:
                    //ToDo
                break;
            }
        }
    }

    /**
     * Create a scoreboard
     *
     * @param HPlayer $player
     * @param string $displaySlot
     * @param string $displayName
     * @param bool $sortOrder
     */
    public static function createScoreboard(HPlayer $player, string $displaySlot, string $displayName, bool $sortOrder) {
        if ($displaySlot !== "sidebar" && $displaySlot !== "lists") return;

        if ($displaySlot === "sidebar") {
            if (isset(self::$sidebar[$player->getName()])) {
                self::deleteScoreboard($player, $displaySlot);
            }
        } else if ($displaySlot === "lists") {
            if (isset(self::$list[$player->getName()])) {
                self::deleteScoreboard($player, $displaySlot);
            }
        }

        if ($sortOrder === true) {
            $sortOrder = 1;
        } else {
            $sortOrder = 0;
        }

        $pk = new SetDisplayObjectivePacket();
        $pk->displaySlot = $displaySlot;
        $pk->objectiveName = $displaySlot;
        $pk->displayName = $displayName;
        $pk->criteriaName = "dummy";
        $pk->sortOrder = $sortOrder;
        $player->getNetworkSession()->sendDataPacket($pk);

        if ($displaySlot === "sidebar") {
            self::$sidebar[$player->getName()] = true;

        } else if ($displaySlot === "lists") {
            self::$list[$player->getName()] = true;
        }
    }

    /**
     * Delete scoreboard
     *
     * @param HPlayer $player
     * @param string $displaySlot
     */
    public static function deleteScoreboard(HPlayer $player, string $displaySlot) {
        if ($displaySlot !== "sidebar" && $displaySlot !== "lists") return;

        $pk = new RemoveObjectivePacket();
        $pk->objectiveName = $displaySlot;
        $player->getNetworkSession()->sendDataPacket($pk);

        if ($displaySlot === "sidebar") {
            if (isset(self::$sidebar[$player->getName()])) {
                unset(self::$sidebar[$player->getName()]);
            }
        } elseif ($displaySlot === "lists") {
            if (isset(self::$list[$player->getName()])) {
                unset(self::$list[$player->getName()]);
            }
        }
    }

    /**
     * Set a line in the scoreboard
     *
     * @param HPlayer $player
     * @param string $displaySlot
     * @param string $message
     * @param int $score
     * @param int $scoreboardId
     */
    public static function setScore(HPlayer $player, string $displaySlot, string $message, int $score, int $scoreboardId) {
        if ($displaySlot !== "sidebar" && $displaySlot !== "lists") return;

        if ($displaySlot === "sidebar") {
            if (!isset(self::$sidebar[$player->getName()])) return;

        } elseif ($displaySlot === "lists") {
            if (!isset(self::$list[$player->getName()])) return;
        }

        $entry = new ScorePacketEntry();
        $entry->objectiveName = $displaySlot;
        $entry->type = $entry::TYPE_FAKE_PLAYER;
        $entry->customName = $message;
        $entry->score = $score;
        $entry->scoreboardId = $scoreboardId;

        $pk = new SetScorePacket();
        $pk->type = $pk::TYPE_CHANGE;
        $pk->entries[] = $entry;
        $player->getNetworkSession()->sendDataPacket($pk);
    }

    /**
     * Return true if the player has a scoreboard in his screen
     *
     * @param HPlayer $player
     * @param string $displaySlot
     * @return bool
     */
    public static function hasScoreboard(HPlayer $player, string $displaySlot) : bool {
        if ($displaySlot === "sidebar") {
            return (isset(self::$sidebar[$player->getName()])) ? true : false;

        } else if ($displaySlot === "lists") {
            return (isset(self::$list[$player->getName()])) ? true : false;
        }
        return false;
    }

    /**
     * Change the scoreboard status
     *
     * @param HPlayer $player
     * @param string $displaySlot
     * @param bool $status
     */
    public static function changeScoreboardStatus(HPlayer $player, string $displaySlot, bool $status) : void {
        if ($status) {
            if ($displaySlot === "sidebar") {
                self::$sidebar[$player->getName()] = true;
            } elseif ($displaySlot === "lists") {
                self::$list[$player->getName()] = true;
            }
        } else {
            if ($displaySlot === "sidebar") {
                if(isset(self::$sidebar[$player->getName()])) {
                    unset(self::$sidebar[array_search(self::$sidebar[$player->getName()], self::$sidebar)]);
                }

                self::deleteScoreboard($player, "sidebar");
            } elseif ($displaySlot === "lists") {
                unset(self::$list[array_search(self::$list[$player->getName()], self::$list)]);
                self::deleteScoreboard($player, "lists");
            }
        }
    }
}