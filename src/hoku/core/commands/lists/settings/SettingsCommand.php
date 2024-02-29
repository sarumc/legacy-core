<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\settings;

use hoku\core\api\form\types\CustomForm;
use hoku\core\api\form\types\SimpleForm;
use hoku\core\api\module\ScoreBoard;
use hoku\core\commands\types\BaseCommand;
use hoku\core\Core;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\Constants;
use hoku\core\utils\interfaces\ICapes;
use hoku\core\utils\resources\Capes;
use hoku\core\utils\Utils;
use pocketmine\command\CommandSender;
use pocketmine\utils\TextFormat;

class SettingsCommand extends BaseCommand implements Constants {

    private Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("settings", "Access to settings UI", "/settings");
        $this->plugin = $plugin;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof HPlayer) {
            (new Utils)->sendSettingsForm($sender);

        } else {
            $sender->sendMessage(self::NOT_PLAYER);
        }
    }
}