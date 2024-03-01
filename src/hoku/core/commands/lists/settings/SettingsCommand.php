<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\settings;

use hoku\core\commands\types\BaseCommand;
use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;
use hoku\core\utils\resources\Capes;
use hoku\core\utils\Utils;
use pocketmine\command\CommandSender;

class SettingsCommand extends BaseCommand implements Constants {

    private Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("settings", "Access to settings UI", "/settings");
        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof SPlayer) {
            (new Utils)->sendSettingsForm($sender);

        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}