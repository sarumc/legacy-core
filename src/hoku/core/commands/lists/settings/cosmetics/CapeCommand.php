<?php

namespace hoku\core\commands\lists\settings\cosmetics;

use hoku\core\api\form\types\SimpleForm;
use hoku\core\commands\types\BaseCommand;
use hoku\core\database\base\Cache;
use hoku\core\HPlayer;
use hoku\core\api\cosmetics\Cape;
use hoku\werewolf\Main;
use pocketmine\command\CommandSender;

class CapeCommand extends BaseCommand {

    public function __construct() {
        parent::__construct("cape", "Equips a cape");
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args) : void {
        if($sender instanceof HPlayer) {
            $this->sendCapeMenuForm($sender);
        }
    }

    private function sendCapeMenuForm(HPlayer $player) : void {
        $form = new SimpleForm(function (HPlayer $player, $data) {
            if(is_null($data)) return;
            switch ($data) {
                case 0:
                    if($player->isVipNoStaff() || $player->isStaff()) {
                        $this->sendRankCapesForm($player);
                    } else {
                        $player->sendMessage($player->translateMessage("VIP_ACCESS_ONLY"));
                    }
                    break;

                case 1:
                    $this->sendPaidCapesForm($player);
                    break;

                case 2:
                    $player->removeCape();
            }
        });

        $form->setTitle("Capes");
        $form->setContent("- Choose an option :");
        $form->addButton("Rank Capes");
        $form->addButton("Paid Capes");
        $form->addButton("Remove Cape");

        $player->sendForm($form);
    }

    private function sendRankCapesForm(HPlayer $player) : void {
        $form = new SimpleForm(function (HPlayer $player, $data) {
            if(isset($data)) {
                $player->equipCape(new Cape($data));
            }
        });

        $form->setTitle("Rank Capes");
        $form->setContent("- Choose a cape to equip :");

        foreach ($player->getRankCapes() as $cape) {
            $form->addButton($cape->getName(), 0, "", $cape->getId());
        }

        var_dump(Cache::getInstance()->gambler[$player->getUuid()]);
        $player->sendForm($form);
    }

    private function sendPaidCapesForm(HPlayer $player) : void {
        $form = new SimpleForm(function (HPlayer $player, $data) {
            if(isset($data)) {
                $player->equipCape(new Cape($data));
            }
        });

        $form->setTitle("Paid Capes");
        $form->setContent("- Choose a cape to equip :");

        foreach ($player->getPaidCapes() as $cape) {
            $form->addButton($cape->getName(), 0, "", $cape->getId());
        }

        $player->sendForm($form);
    }
}