<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\staff\ban;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use hoku\core\utils\Utils;
use pocketmine\command\CommandSender;
use pocketmine\console\ConsoleCommandSender;
use pocketmine\scheduler\ClosureTask;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use Ramsey\Uuid\Uuid;

class UnBanCommand extends BaseCommand implements Constants {

    protected Cache $cache;

    public function __construct() {
        parent::__construct('unban', 'Unban a player','/pardon [name]');
        $this->setPermission("unban.command");
        $this->cache = Cache::getInstance();

        $this->addParameter(Parameter::create("player", EnumType::STRING(), null, 0x0, false), 0);
    }

    public function execute(CommandSender $sender, string $label, array $args) {
        if($this->testPermission($sender, "unban.command") || $sender instanceof ConsoleCommandSender) {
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
                    if (isset($this->cache->ban[$info["uuid"]->toString()])) {
                        (new Connection())->sendQuery("DELETE FROM `ban` WHERE `uuid` = '" . $info["uuid"]->toString() . "'");
                        unset($this->cache->ban[$info["uuid"]->toString()]);
                        if(!$sender instanceof HPlayer) return;
                        $sender->sendMessage($sender->translateMessage("UNBAN", [$info["name"]]));

                    } else {
                        $sender->sendMessage(self::ERROR . "The player isn't ban");
                    }
                } else {
                    $sender->sendMessage(self::ERROR . "This player isn't exists");
                }
            } else {
                $sender->sendMessage(self::ERROR . $this->usageMessage);
            }
        } else {
            $sender->sendMessage(self::MISSING_PERMISSION);
        }
    }
}