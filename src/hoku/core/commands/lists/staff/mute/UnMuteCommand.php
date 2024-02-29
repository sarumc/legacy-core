<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\mute;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use Ramsey\Uuid\Uuid;

class UnMuteCommand extends BaseCommand implements Constants {

    public function __construct() {
        parent::__construct('unmute', 'Unmute a player','/unmute <player>');
        $this->setPermission("unmute.command");
        $this->cache = Cache::getInstance();

        $this->addParameter(Parameter::create("player", EnumType::TARGET(), null, 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $label, array $args) {
        if($this->testPermission($sender, "unmute.command") || $sender instanceof ConsoleCommandSender) {
            if (isset($args[0])) {
                $info = [];
                foreach ($this->cache->gambler as $uuid => $information) {
                    if ($information["name"] === $args[0]) {
                        $info["name"] = $information["name"];
                        $info["uuid"] = Uuid::fromString($uuid);
                        $info["rank"] = $information["rank"];
                        break;
                    }
                }

                if (!empty($info)) {
                    if (isset($this->cache->mute[$info["uuid"]->toString()])) {
                        (new Connection())->sendQuery("DELETE FROM `mute` WHERE `uuid` = '" . $info["uuid"]->toString() . "'");
                        unset($this->cache->mute[$info["uuid"]->toString()]);
                        if(!$sender instanceof HPlayer) return;
                        $sender->sendMessage($sender->translateMessage("UNMUTE", [$info["name"]]));

                    } else {
                        $sender->sendMessage(self::ERROR . "This player isn't muted");
                    }
                } else {
                    $sender->sendMessage(self::ERROR . "This player isn't exist");
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}