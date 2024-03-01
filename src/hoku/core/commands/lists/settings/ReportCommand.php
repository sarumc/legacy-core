<?php

declare(strict_types=1);

namespace hoku\core\commands\lists\settings;

use hoku\core\commands\types\BaseCommand;
use hoku\core\commands\types\EnumType;
use hoku\core\commands\types\Parameter;
use hoku\core\Core;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;
use hoku\core\api\discord\Discord;
use hoku\core\api\discord\types\Embed;
use hoku\core\api\discord\types\Message;
use pocketmine\command\CommandSender;

class ReportCommand extends BaseCommand implements Constants {

    private Core $plugin;

    public function __construct(Core $plugin) {
        parent::__construct("report", "Report a player", "/report <player> (reason)");
        $this->plugin = $plugin;

        $this->setOverload([
            Parameter::create("player", EnumType::TARGET(), null, 0x0, false),
            Parameter::create("reason", EnumType::STRING(), null, 0x0, false)
        ], 0);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) {
        if($sender instanceof SPlayer) {
            if(!isset($args[0]) || !isset($args[1])) $sender->sendMessage(self::ERROR . $this->usageMessage);

            if(isset($args[1])) {
                if($sender->canReport()) {
                    $target = $this->plugin->getServer()->getPlayerByPrefix($args[0]);

                    $reason = isset($args[1]) ? implode(" ", array_slice($args, 1)) : "None";

                    if($target instanceof SPlayer) {
                        if($target->getName() !== $sender->getName()) {
                            $target->addReportCount();
                            $sender->sendMessage($sender->translateMessage("REPORT_SENT"));
                            $msg = new Message();
                            $msg->setUsername("Horus");
                            $msg->setAvatarURL("https://media.discordapp.net/attachments/988895932160565338/1000372303676317756/logo.png?width=612&height=609");

                            $embed = new Embed();
                            $embed->setTitle($target->getName() . " has been report by {$sender->getName()}.");
                            $embed->setDescription("**Count :** {$target->getReportsCount()}\n**Reason :** $reason");
                            $embed->setColor(16064030);
                            $embed->setFooter("Horus", "https://media.discordapp.net/attachments/988895932160565338/1000372303676317756/logo.png?width=612&height=609");
                            $embed->setTimestamp(new \DateTime("now"));

                            $msg->addEmbed($embed);
                            (new Discord(self::REPORT_WEBHOOK))->sendWebHook($msg);

                        } else {
                            $sender->sendMessage($sender->translateMessage("SELF_REPORT"));
                        }
                    } else {
                        $sender->sendMessage($sender->translateMessage("PLAYER_NOT_OFFLINE_OR_NOT_EXISTS"));
                    }
                } else {
                    $sender->sendMessage($sender->translateMessage("SPAM_REPORT"));
                }
            }
        }
    }
}