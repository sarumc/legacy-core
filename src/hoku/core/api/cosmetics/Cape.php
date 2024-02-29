<?php

namespace hoku\core\api\cosmetics;

use hoku\core\Core;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\HPlayer;
use hoku\core\utils\interfaces\ICapes;
use pocketmine\nbt\tag\CompoundTag;

final class Cape extends Cosmetic implements ICapes {

    const RANK_CAPES = [
        self::AILS,
        self::BACON,
        self::BADLION,
        self::BIRTHDAY,
        self::C,
        self::CHERRY_TREE,
        self::CHRISTMAS,
        self::COEUR,
        self::COLOR_WINGS,
        self::CREEPER,
        self::DIAMOND,
        self::EARTH,
        self::EMERALD,
        self::ENCHANTING,
        self::ENDERMAN,
        self::ENDER_PEARL,
        self::EYE_OF_ENDER,
        self::FLAME,
        self::FRENCH_FLAG,
        self::GALAXY,
        self::GAPPLE,
        self::GOLD_CREEPER,
        self::GOLDEN_PICKAXE,
        self::GRIFFES,
        self::HYPIXEL,
        self::INSTAGRAM,
        self::IRON_GOLEM,
        self::LIGTHNING,
        self::MELON,
        self::MOJANG,
        self::MOON,
        self::OPTIFINE,
        self::PANCAKE,
        self::PARROT,
        self::PISTON,
        self::PORTAL,
        self::PUMPKIN,
        self::RED_CREEPER,
        self::SLIME,
        self::SPACE,
        self::STAR,
        self::SUNSET,
        self::SWORD,
        self::THUNDER,
        self::TURTLE,
        self::TROPHY,
        self::TWITCH,
        self::WAVES,
        self::YOUTUBE,
    ];

    const PAID_CAPES = [
        "non-exclusive" => [

        ],

        "exclusive" => [

        ]
    ];

    private Cache $cache;

    public function __construct(int $id) {
        parent::__construct(self::CAPE_COSMETIC, $id);

        $this->cache = Cache::getInstance();
    }

    public function isExclusive() : bool {
        return in_array($this->id, self::PAID_CAPES["exclusive"]);
    }

    public function getName() : string {
        return match($this->id) {
            default => "None",
            self::AILS => "Ails",
            self::BACON => "Bacon",
            self::BADLION => "Badlion",
            self::BIRTHDAY => "Birthday",
            self::C => "C",
            self::CHERRY_TREE => "CherryTree",
            self::CHRISTMAS => "Christmas",
            self::COEUR => "Coeur",
            self::COLOR_WINGS => "ColorWings",
            self::CREEPER => "Creeper",
            self::DIAMOND => "Diamond",
            self::EARTH => "Earth",
            self::EMERALD => "Emerald",
            self::ENCHANTING => "Enchanting",
            self::ENDERMAN => "Enderman",
            self::ENDER_PEARL => "EnderPearl",
            self::EYE_OF_ENDER => "EyeOfEnder",
            self::FLAME => "Flame",
            self::FRENCH_FLAG => "FrenchFlag",
            self::GALAXY => "Galaxy",
            self::GAPPLE => "Gapple",
            self::GOLD_CREEPER => "GoldCreeper",
            self::GOLDEN_PICKAXE => "GoldenPickaxe",
            self::GRIFFES => "Griffes",
            self::HYPIXEL => "Hypixel",
            self::INSTAGRAM => "Instagram",
            self::IRON_GOLEM => "IronGolem",
            self::LIGTHNING => "Ligthning",
            self::MELON => "Melon",
            self::MOJANG => "Mojang",
            self::MOON => "Moon",
            self::OPTIFINE => "Optifine",
            self::PANCAKE => "Pancake",
            self::PARROT => "Parrot",
            self::PISTON => "Piston",
            self::PORTAL => "Portal",
            self::PUMPKIN => "Pumpkin",
            self::RED_CREEPER => "RedCreeper",
            self::SLIME => "Slime",
            self::SPACE => "Space",
            self::STAR => "Star",
            self::SUNSET => "SunSet",
            self::SWORD => "Sword",
            self::THUNDER => "Thunder",
            self::TURTLE => "Turtle",
            self::TROPHY => "Trophy",
            self::TWITCH => "Twitch",
            self::WAVES => "Waves",
            self::YOUTUBE => "Youtube"
        };
    }

    /**
     * Get the tag of a skin
     *
     * @return CompoundTag
     */
    public function getSkinTag() : CompoundTag {
        $skin = str_repeat("\x00", 8192);
        $nbt = new CompoundTag();
        $nbt->setString("Name", "Standard_Custom");
        $nbt->setByteArray("Data", $skin);
        return $nbt;
    }

    public function getSize() : ?array {
        switch (strlen($this->create())) {
            case 64 * 64 * 4:
                $l = 64;
                $L = 64;
                return [$l, $L];
            case 64 * 32 * 4:
                $l = 64;
                $L = 32;
                return [$l, $L];
            case 128 * 128 * 4:
                $l = 128;
                $L = 128;
                return [$l, $L];
            case 128 * 32 * 4:
                $l = 128;
                $L = 64;
                return [$l, $L];
            case 256 * 256 * 4:
                $l = 128;
                $L = 32;
                return [$l, $L];
            case 256 * 128 * 4:
                $l = 256;
                $L = 128;
                return [$l, $L];
            default :
                return null;
        }
    }

    /**
     * Create a skin cape following an img
     *
     * @param $name
     * @return string
     */
    public function create() : string {
        var_dump(Core::getInstance()->getDataFolder());
        var_dump($this->getName());
        $path = Core::getInstance()->getDataFolder() . "capes/" . $this->getName() . ".png";
        $img = @imagecreatefrompng($path);
        var_dump($img);
        $bytes = '';
        $l = (int) @getimagesize($path)[1];

        for($y = 0; $y < $l; $y++) {
            for($x = 0; $x < 64; $x++) {
                $rgba = @imagecolorat($img, $x, $y);
                $a = ((~((int)($rgba >> 24))) << 1) & 0xff;
                $r = ($rgba >> 16) & 0xff;
                $g = ($rgba >> 8) & 0xff;
                $b = $rgba & 0xff;
                $bytes .= chr($r) . chr($g) . chr($b) . chr($a);
            }
        }

        @imagedestroy($img);

        return $bytes;
    }

    public function buy(HPlayer $player) : bool {
        if($player->getBananas() >= $this->getPrice()) {
            $player->setBananas($player->getBananas() - $this->getPrice());
            $capes = $this->cache->cosmetics[$player->getUuid()]["capes"];
            $capes[] = $this->id;
            (new Connection)->sendQuery("UPDATE `cosmetics` SET `capes` = '" . serialize($capes) . "' WHERE `uuid` = '" . $player->getUuid() . "");
        }

        return false;
    }

    public function isRankCape() : bool {
        return in_array($this->id, self::RANK_CAPES);
    }

    public static function getCapeIdsBasedOnRank(int $rank) : array {
        return match ($rank) {
            HPlayer::RANK_BOOSTER => [self::AILS, self::BACON, self::BADLION, self::BIRTHDAY, self::C],
            HPlayer::RANK_PARTNER => [self::AILS, self::BACON, self::BADLION, self::BIRTHDAY, self::C, self::WAVES, self::YOUTUBE, self::TWITCH, self::INSTAGRAM, self::MOJANG],
            HPlayer::RANK_VIP => [self::AILS, self::BACON, self::BADLION, self::BIRTHDAY, self::C, self::WAVES, self::TROPHY, self::SPACE, self::TURTLE, self::MOJANG],

            HPlayer::RANK_MVP => [
                self::AILS, self::BACON, self::BADLION, self::BIRTHDAY, self::C, self::WAVES, self::TROPHY, self::SPACE, self::TURTLE, self::MOJANG,
                self::PISTON, self::PARROT, self::PORTAL, self::GAPPLE, self::EMERALD, self::COLOR_WINGS, self::HYPIXEL, self::MELON, self::OPTIFINE, self::MOON
            ],

            HPlayer::RANK_MONKEY, HPlayer::RANK_HELPER, HPlayer::RANK_MOD, HPlayer::RANK_ADMIN => self::RANK_CAPES,

            default => [],
        };
    }

}