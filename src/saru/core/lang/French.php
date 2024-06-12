<?php

declare(strict_types=1);

namespace saru\core\lang;

use pocketmine\utils\TextFormat;
use saru\core\lang\Language;

final class French extends Language {
    public const string PREFIX = TextFormat::AQUA . "Saru" . TextFormat::AQUA . " » " . TextFormat::WHITE;
    public const string ERROR = TextFormat::RED. "Erreur" . TextFormat::AQUA . " » " .  TextFormat::RED;
    public const string INFO = TextFormat::BLUE . "(" . TextFormat::GREEN ."!" . TextFormat::BLUE . ") " . TextFormat::AQUA . "» " . TextFormat::WHITE;

    public array $translates = [
        "FRENCH_LANG_NAME" => "Français",
        "ENGLISH_LANG_NAME" => "Anglais",

        // Alerts //
        "MISSING_PERMISSION" => self::ERROR . "Vous ne possédez pas les permissisons nécessaires à l'éxecution de cette commande !",
        "NOT_PLAYER" => self::ERROR . "Vous n'êtes pas un joueur",
        "PLAYER_NOT_OFFLINE_OR_NOT_EXISTS" => self::ERROR . "Ce joueur est hors-ligne ou n'existe pas !",
        "USE_STAFF_COMMAND_ON_STAFF" => self::ERROR . "Vous ne pouvez pas effectuer cette commande sur un membre du staff !",
        "STILL_IN_DEVELOPMENT" => self::ERROR . "Cette fonctionnalité est toujours en développement.",
        "VIP_ACCESS_ONLY" => self::ERROR . "Ceci est réservé aux joueurs gradés. Pour plus d'information, rejoignez notre serveur discord avec la commande /discord.",
        "JOIN_POPUP_TITLE" => "Bienvenue",
        "JOIN_POPUP_SUBTITLE" => "%",

        // Chat system //
        "COURTEOUS" => self::ERROR . "Soyez respectueux dans vos messages s'il vous plaît.",
        "TOO_FAST" => self::ERROR . "N'écrivez pas si vite, afin d'éviter le spam vous êtes soumis à une limite d'un message toute les 3 secondes.",
        "CAPITALS" => self::ERROR . "Vous ne pouvez pas envoyer de message contenant 75% de majuscules.",
        "LINK" => self::ERROR . "Afin d'éviter toutes pubs l'envoie de lien est interdit.",
        "DESACTIVATE" => self::ERROR . "La messagerie globale est actuellement désactivée",
        "DISABLE" => "\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n" . self::INFO . "La messagerie globale a été désactivée.",
        "ENABLE" => "\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n\n"  . self::INFO . "La messagerie globale a été activée.",
        "LOG_ON" => self::INFO . "Logs activées",
        "LOG_OFF" => self::INFO . "Logs désactivées",

        // Command system //
        "BAD_USAGE" => self::ERROR . "%",
        "KICK" =>  TextFormat::RED . TextFormat::BOLD . "% A ETE EXPULSE\n\n" . TextFormat::RESET . TextFormat::AQUA . "Moderateur : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Raison : " . TextFormat::WHITE . "%",
        "BAN" => TextFormat::RED . TextFormat::BOLD . "% A ETE BANNIS\n\n" . TextFormat::RESET . TextFormat::AQUA . "Moderateur : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Expiration : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Raison : " . TextFormat::WHITE . "%",
        "MUTE" => TextFormat::RED . TextFormat::BOLD . "% A ETE MUTE\n\n" . TextFormat::RESET . TextFormat::AQUA . "Moderateur : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Expiration : " . TextFormat::WHITE . "%\n" . TextFormat::AQUA . "Raison : " . TextFormat::WHITE . "%",
        "UNBAN" => self::INFO . "Vous avez bien débannis % du serveur.",
        "UNMUTE_STAFF" => self::INFO . "Vous avez bien rendu la voix à %.",
        "UNMUTE" => self::INFO . "% vous a rendu la voix sur le serveur",
        "BAN_LOGIN" => TextFormat::RED . TextFormat::BOLD ."VOUS ÊTES BANNIS DU SERVEUR !\n\n" . TextFormat::RESET . TextFormat::AQUA . "§bRaison: §f%\n" . "§bTemps restant: §f%",
        "REPORT_SENT" => self::PREFIX . "Votre accusassion a été envoyé à l'équipe de modération avec succès !",
        "SELF_REPORT" => self::ERROR . "Vous ne pouvez pas vous accuser vous même !",
        "SPAM_REPORT" => self::ERROR . "Afin de prohiber le spam de report vous êtes soumis à une limite d'un report par minute, merci de patienter...",
        "DISGUISE" => self::INFO . "Vous êtes maintenant sous couverture !",
        "UNDISGUISE" => self::INFO . "Votre couverture prend fin...",
        "TRANSFER_LOBBY" => self::PREFIX . "Vous avez été transféré au lobby avec succès !",
        "TP_LOBBY" => self::PREFIX . "Vous avez été téléporté au lobby avec succès !",
        "SELF_MSG" => self::ERROR . "Vous ne pouvez pas vous envoyer un message vous mêmes.",
        "BE_KICK" => self::PREFIX . TextFormat::RED . "Vous avez été expulsé du serveur par un modérateur !\n§9Raison: §b%",
        "REDEM" => self::PREFIX . "§fRedémarrage dans §b% seconde(s) !",
        "BAN_PERM" => self::PREFIX . "§fVous avez été bannis du serveur !\n§c[Modérateur] §7§l» §r%\n§c[Raison] §7§l» §r%\n§c[Durée] §7§l» §rA vie.",
        "BAN_TEMP" => self::PREFIX . "§fYou've been kick from the network !\n§c[Mod] §7§l» §r%\n§c[Reason] §7§l» §r%\n§c[Expiration] §7§l» §r%",
        "RANK_TITLE" => "Changement de grade !",
        "RANK_CONTENT" => "Vous venez de recevoir le grade %" . TextFormat::WHITE . ", pour plus d'informations rendez vous sur le discord ou la boutique !",
        "INVALID_NICKNAME" => self::ERROR . "Vous ne pouvez pas vous renommer ainsi.",

        // LOBBY //
        "HIDE" => self::PREFIX . TextFormat::RED . "Les joueurs sont désormais invisibles.",
        "SHOW" => self::PREFIX . TextFormat::GREEN . "Les joueurs sont désormais visibles.",
        "SETTINGS_UPDATE" => self::INFO . TextFormat::GREEN . "Paramètres actualisés avec succès !",
        "USING_FAST" => self::ERROR . "Attendez un peu avant de réutiliser cette fonctionnalitée.",

        // ITEMS //
        "SETTINGS_ITEM" => TextFormat::GRAY . "Paramètres",
        "SHOW_ITEM" => TextFormat::RED . "Masquer les joueurs",
        "HIDE_ITEM" => TextFormat::GREEN . "Afficher les joueurs",
        "COSMETICS_ITEM" => TextFormat::GREEN . "Cosmétiques",
        "ENDER_BUFF_ITEM" => TextFormat::GOLD . "Ender Buff",
        "NAVIGATOR_ITEM" => TextFormat::AQUA . "Navigateur",

        // UI //

        //Capes
        "CAPE_MENU_TITLE" => "Capes",
        "CAPE_MENU_DESCRIPTION" => "- Choisissez une option :",
        "RANK_CAPES_BUTTON" => "Capes des grades",
        "PAID_CAPES_BUTTON" => "Capes payées",
        "REMOVE_CAPE_BUTTON" => "Enlever sa cape",

        "RANK_CAPES_TITLE" => "Capes des grades",
        "RANK_CAPES_DESCRIPTION" => "- Choissez une cape à équiper :",

        "PAID_CAPES_TITLE" => "Capes payées",
        "PAID_CAPES_DESCRIPTION" => "- Choisissez une cape à équiper :"
    ];
}