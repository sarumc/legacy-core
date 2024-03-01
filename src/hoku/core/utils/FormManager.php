<?php

namespace hoku\core\utils;

use hoku\core\api\form\types\CustomForm;
use hoku\core\api\form\types\SimpleForm;
use hoku\core\api\module\ScoreBoard;
use hoku\core\events\misc\UpdateScoreBoardEvent;
use hoku\core\SPlayer;
use hoku\core\utils\interfaces\Constants;

class FormManager {

    public function sendCosmeticsForm(SPlayer $player) : void {
        $form = new SimpleForm(function (SPlayer $player, $data) {
            if(isset($data)) {
                switch($data) {
                    case 0:
                        $player->getServer()->dispatchCommand($player, "cape");
                        break;

                    case 1:
                        self::sendLangForm($player);
                        break;
                }
            }
        });
        $form->setTitle($player->translateMessage("COSMETICS_MENU_TITLE"));
        $form->setContent($player->translateMessage("COSMETICS_MENU_DESCRIPTION"));
        $form->addButton($player->translateMessage("CAPES_BUTTON"), 0, "textures/ui/dressing_room_capes");

        $player->sendForm($form);
    }

    public function sendSettingsForm(SPlayer $player) : void {
        $form = new CustomForm(function(SPlayer $player, $data) {
            if(isset($data)) {
                if(isset($data[0])) {
                    $scoreboard = (bool)$data[0];
                    if (!$scoreboard) {
                        ScoreBoard::changeScoreboardStatus($player, "sidebar", false);
                    } else {
                        ScoreBoard::sendScoreboardForGame($player, ScoreBoard::LOBBY);
                    }
                    $player->sendMessage($player->translateMessage("SETTINGS_UPDATE"));
                } else if(isset($data[1])) {
                    //$dark_mod = (bool)$data[1];
                    $player->sendMessage(Constants::ERROR . "Due to some lags when loading the dark mod, this features is still in development");
                }
            }
        });
        $form->setTitle($player->translateMessage("SETTINGS_MENU_TITLE"));
        $form->setTitle($player->translateMessage("SETTINGS_MENU_DESCRIPTION"));
        $form->addToggle($player->translateMessage("SCOREBOARD_TOGGLE"), Scoreboard::hasScoreboard($player, "sidebar"));
        $form->addToggle($player->translateMessage("DARK_MOD_TOGGLE"), false);

        $form->sendToPlayer($player);
    }

    public function sendLangForm(SPlayer $player) : void {
        $form = new SimpleForm(function (SPlayer $player, $data) {
            if(isset($data)) {
                switch($data) {
                    case 0:
                        $player->setLang("fr");
                        break;

                    case 1:
                        $player->setLang("en");
                        break;
                }

                $player->sendMessage($player->translateMessage("SETTINGS_UPDATE"));
                (new UpdateScoreBoardEvent($player))->call();
            }
        });
        $form->setTitle($player->translateMessage("LANG_MENU_TITLE"));
        $form->setContent($player->translateMessage("LANG_MENU_DESCRIPTION"));
        $form->addButton($player->translateMessage("FRENCH_BUTTON"));
        $form->addButton($player->translateMessage("ENGLISH_BUTTON"));

        $form->sendToPlayer($player);
    }

}