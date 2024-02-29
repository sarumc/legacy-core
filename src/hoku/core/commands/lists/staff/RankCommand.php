<?php

namespace hoku\core\commands\lists\staff;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\events\misc\UpdateScoreBoardEvent;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\Server;

class RankCommand extends BaseCommand implements Constants {

    public function __construct() {
        parent::__construct("rank", "Sets rank to a player", "/rank <player> (rankName)");
        $this->setPermission("rank.command");

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("rank", EnumType::STRING(), [
                "Guest",
                "Booster",
                "Partner",
                "Vip",
                "Mvp",
                "Monkey",
                "Helper",
                "Mod",
                "Team",
                "Admin"
            ], 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if ($this->testPermission($sender, "rank.command") || $sender instanceof ConsoleCommandSender) {
            if (isset($args[0]) && isset($args[1])) {
                $target = Server::getInstance()->getPlayerByPrefix($args[0] ?? "");
                if ($target instanceof HPlayer || $target->isOnline()) {
                    $rank = match (strtolower($args[1])) {
                        "guest" => HPlayer::RANK_GUEST,
                        "booster" => HPlayer::RANK_BOOSTER,
                        "partner" => HPlayer::RANK_PARTNER,
                        "vip" => HPlayer::RANK_VIP,
                        "mvp" => HPlayer::RANK_MVP,
                        "monkey" => HPlayer::RANK_MONKEY,
                        "helper" => HPlayer::RANK_HELPER,
                        "mod" => HPlayer::RANK_MOD,
                        "team" => HPlayer::RANK_TEAM,
                        "admin" => HPlayer::RANK_ADMIN,
                    };

                    $target->setRank($rank);

                    if(!$this->canStillWearCape($target)) {
                        $target->removeCape();
                    }

                    (new UpdateScoreBoardEvent($target))->call();
                    $target->sendToastPacket($target->translateMessage("RANK_TITLE"), $target->translateMessage("RANK_CONTENT", [HPlayer::RANK[$target->getRank()]]));

                } else {
                    $sender->sendMessage(self::PLAYER_OFFLINE_OR_NOT_EXIST);
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }

    private function canStillWearCape(HPlayer $player) : bool {
        foreach($player->getPaidCapes() as $cape) {
            if($cape->getId() == $player->getEquippedCape()) {
                return true;
            }
        }

        return false;
    }
}
