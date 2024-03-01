<?php

declare(strict_types=1);

namespace hoku\core;

use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\translation\English;
use hoku\core\translation\French;
use hoku\core\utils\interfaces\Constants;
use hoku\core\utils\interfaces\ICapes;
use hoku\core\api\cosmetics\Cape;
use hoku\lobby\items\custom\Cosmetics;
use hoku\lobby\items\custom\Hide;
use hoku\lobby\items\custom\Settings;
use hoku\lobby\items\custom\Show;
use pocketmine\entity\Location;
use pocketmine\entity\Skin;
use pocketmine\item\ItemFactory;
use pocketmine\item\ItemIds;
use pocketmine\item\VanillaItems;
use pocketmine\lang\Translatable;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\EmotePacket;
use pocketmine\network\mcpe\protocol\OnScreenTextureAnimationPacket;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\network\mcpe\protocol\SetActorDataPacket;
use pocketmine\network\mcpe\protocol\SetDisplayObjectivePacket;
use pocketmine\network\mcpe\protocol\SetScorePacket;
use pocketmine\network\mcpe\protocol\ToastRequestPacket;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataProperties;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataTypes;
use pocketmine\network\mcpe\protocol\types\ScorePacketEntry;
use pocketmine\player\Player;
use pocketmine\player\PlayerInfo;
use pocketmine\Server;
use pocketmine\utils\TextFormat;
use pocketmine\world\Position;
use utils\scoreboard\Scoreboard;

class SPlayer extends Player implements Constants, ICapes {

    private int $reports_count = 0;
    private int $last_report_time = 0;
    protected Cache $cache;

    const RANK_GUEST = 0x69;
    const RANK_BOOSTER = 0x6a;
    const RANK_PARTNER = 0xb4;
    const RANK_VIP = 0xe6;
    const RANK_MVP = 0xd2;
    const RANK_MONKEY = 0xfc;
    const RANK_HELPER = 0x1c;
    const RANK_MOD = 0xc8;
    const RANK_TEAM = 0xb7;
    const RANK_ADMIN = 0xf5;

    const RANK = [
        self::RANK_GUEST => TextFormat::DARK_GRAY . "Guest",

        self::RANK_BOOSTER => TextFormat::LIGHT_PURPLE . "Booster",
        self::RANK_PARTNER => TextFormat::DARK_PURPLE . "Partner",

        self::RANK_VIP => TextFormat::AQUA . "Vip",
        self::RANK_MVP => TextFormat::BLUE . "Mvp",
        self::RANK_MONKEY => TextFormat::MINECOIN_GOLD . "Monkey",

        self::RANK_HELPER => TextFormat::GREEN . "Helper",
        self::RANK_MOD => TextFormat::YELLOW . "Moderator",

        self::RANK_TEAM => TextFormat::BLACK . "Team",
        self::RANK_ADMIN => TextFormat::RED . "Admin",
    ];

    const PERMISSIONS = [
        self::RANK_GUEST => [""],

        self::RANK_BOOSTER => ["cape.command"],
        self::RANK_VIP => ["cape.command"],
        self::RANK_MVP => ["cape.command"],

        self::RANK_MONKEY => ["disguise.command", "cape.command"],
        self::RANK_PARTNER => ["disguise.command", "cape.command"],

        self::RANK_HELPER => ["warn.command", "kick.command", "mute.command", "disguise.command", "cape.command", "bypass.chat"],
        self::RANK_MOD => ["warn.command", "kick.command", "mute.command", "ban.command", "disguise.command", "cape.command", "bypass.chat", "spy.command", "horus.alert", "alert.command"],

        self::RANK_TEAM => ["disguise.command", "cape.command", "kick.command", "mute.command", "warn.command", "bypass.chat", "alert.command"],
        self::RANK_ADMIN => ["rank.command", "user-info.command", "debug.command", "redem.command", "kick.command", "mute.command", "ban.command", "disguise.command", "cape.command", "bypass.chat", "spy.command", "chat.command", "horus.alert", "alert.command"], //OP
    ];

    private ?Scoreboard $scoreboard;

    public function __construct(Server $server, NetworkSession $session, PlayerInfo $playerInfo, bool $authenticated, Location $spawnLocation, ?CompoundTag $namedtag) {
        parent::__construct($server, $session, $playerInfo, $authenticated, $spawnLocation, $namedtag);
        $this->cache = Cache::getInstance();
        $this->scoreboard = null;
    }

    // RANK & PERMS FUNCTIONS //

    public function setRank(int $rank) : void {
        $this->removePermissions();

        $this->cache->gambler[$this->getUuid()]["rank"] = $rank;
        $this->setNameTag(TextFormat::BLUE . "[" . HPlayer::RANK[$this->getRank()] . TextFormat::BLUE ."] " . $this->getRankColor() . "{$this->getName()}" . TextFormat::RESET);

        $this->addPermissions();
    }

    public function getRank() : int {
        return (int)$this->cache->gambler[$this->getUuid()]["rank"] ?? self::RANK_GUEST;
    }

    public function getRankColor() : string {
        return match($this->getRank()) {
            self::RANK_GUEST => TextFormat::DARK_GRAY,

            self::RANK_BOOSTER => TextFormat::LIGHT_PURPLE,
            self::RANK_PARTNER => TextFormat::DARK_PURPLE,

            self::RANK_VIP => TextFormat::AQUA,
            self::RANK_MVP => TextFormat::BLUE,
            self::RANK_MONKEY => TextFormat::MINECOIN_GOLD,

            self::RANK_HELPER => TextFormat::GREEN,
            self::RANK_MOD => TextFormat::YELLOW,

            self::RANK_TEAM => TextFormat::BLACK,
            self::RANK_ADMIN => TextFormat::RED
        };
    }

    public function isStaff() : bool {
        return match ($this->getRank()) {
            self::RANK_HELPER, self::RANK_MOD, self::RANK_TEAM, self::RANK_ADMIN => true,
            default => false,
        };
    }

    public function isVipNoStaff() : bool {
        return match ($this->getRank()) {
            self::RANK_PARTNER, self::RANK_VIP, self::RANK_MVP, self::RANK_MONKEY => true,
            default => false,
        };
    }

    public function isOp() : bool {
        return Server::getInstance()->isOp($this->getName());
    }

    public function addPermissions(array $supplements = []) : void {
        $permissions = self::PERMISSIONS[$this->getRank()];

        if (count($supplements) > 0) {
            $permissions = array_merge($permissions, $supplements);
        }

        foreach ($permissions as $permission) {
            $attachment = $this->addAttachment(Core::getInstance());
            $attachment->setPermission($permission, true);
            $this->addAttachment(Core::getInstance(), $permission);
        }

        //useless
        $this->recalculatePermissions();
    }

    public function removePermissions(array $supplements = []) : void {
        $permissions = self::PERMISSIONS[$this->getRank()];

        if (count($supplements) > 0) {
            $permissions = array_merge($permissions, $supplements);
        }

        foreach ($permissions as $permission) {
            $attachment = $this->addAttachment(Core::getInstance());
            $attachment->unsetPermission($permission);
            $attachment->clearPermissions();
            $this->addAttachment(Core::getInstance(), $permission);
        }

        //useless
        $this->recalculatePermissions();
    }

    // PACKET FUNCTIONS //

    public function sendCustomSound(string $name, float $volume = 0.5) : void {
        $pk = new PlaySoundPacket();
        $pk->soundName = $name;
        $pk->pitch = 1;
        $pk->x = $this->getPosition()->getX();
        $pk->y = $this->getPosition()->getY();
        $pk->z = $this->getPosition()->getZ();
        $pk->volume = $volume;
        $this->getNetworkSession()->sendDataPacket($pk);
    }

    public function sendScreenAnimation(int $animationType) : void {
        $pk = new OnScreenTextureAnimationPacket();
        $pk->effectId = $animationType;
        $this->getNetworkSession()->sendDataPacket($pk);
    }

    public function sendToastPacket(string $title, string $body) : void {
        $pk = ToastRequestPacket::create($title, $body);
        $this->getNetworkSession()->sendDataPacket($pk);
    }

    public function doEmote(string $emote) : void {
        $pk = EmotePacket::create($this->getId(), $emote, 1 << 0);
        Server::getInstance()->broadcastPackets($this->getViewers(), [$pk]);
    }

    public function sendParticularNameTag(Player $target, string $nameTag) : void {
        $pk = new SetActorDataPacket();

        $pk->actorRuntimeId = $target->getId();
        $pk->metadata = [EntityMetadataProperties::NAMETAG => [EntityMetadataTypes::STRING, $nameTag]];

        $this->getNetworkSession()->sendDataPacket($pk);
    }

    // SKIN FUNCTIONS //

    public function equipCape(Cape $cape) : void {
        $skin = $this->getSkin();
        $this->setSkin(new Skin($skin->getSkinId(), $skin->getSkinData(), $cape->create(), $skin->getGeometryName(), $skin->getGeometryData()));
        $this->sendSkin(Core::getInstance()->getServer()->getOnlinePlayers());
        $this->cache->gambler[$this->getUuid()]["cape"] = $cape->getId();
    }

    public function removeCape() : void {
        $skin = $this->getSkin();
        $newSkin = new Skin($skin->getSkinId(), $skin->getSkinData(), "", $skin->getGeometryName(), $skin->getGeometryData());
        $this->setSkin($newSkin);
        $this->sendSkin(Core::getInstance()->getServer()->getOnlinePlayers());
        $this->cache->gambler[$this->getUuid()]["cape"] = ICapes::NONE;
    }

    public function getEquippedCape() : ?int {
        return ($capeId = $this->cache->gambler[$this->getUuid()]["cape"]) != 0 ? (int)$capeId : null;
    }

    /**
     * @return Cape[]
     */
    public function getRankCapes() : array {
        $capes = [];

        foreach (Cape::getCapeIdsBasedOnRank($this->getRank()) as $capeId) {
            $capes[] = new Cape($capeId);
        }

        return $capes;
    }

    /**
     * @return Cape[]
     */
    public function getPaidCapes() : array {
        $capes = [];

        foreach ($this->cache->cosmetics[$this->getUuid()]["capes"] as $capeId) {
            if(in_array($capeId, Cape::PAID_CAPES["exclusive"])) {
                $capes[] = new Cape($capeId);
            } else {
                $capes[] = new Cape($capeId);
            }
        }

        return $capes;
    }

    public function addPaidCape(Cape $cape) : void {
        $capes = $this->cache->cosmetics[$this->getUuid()]["capes"];
        $capes[] = $cape->getId();
        $this->cache->cosmetics[$this->getUuid()]["capes"] = $capes;
        (new Connection())->sendQuery("UPDATE cosmetics SET `capes` = '" . serialize($capes) . "' WHERE `uuid` = '" . $this->getUuid() . "'");
    }

    // MISC FUNCTIONS //
    
    public function getUuid() : string {
        return $this->getUniqueId()->toString();
    }

    public function getRealPing() : float {
        return round(($this->getNetworkSession()->getPing() / 2) + ($this->getNetworkSession()->getPing() / 6) - 5);
    }

    public function sendToDefaultWorld() : void {
        $world = Core::getInstance()->getServer()->getWorldManager()->getDefaultWorld();
        $position = $world->getSafeSpawn();
        $this->teleport(new Position($position->getX(), $position->getY(), $position->getZ(), $world), 0, 0);
    }

    // LANG SYSTEM FUNCTIONS //

    public function setLang(string $lang) : void {
        $this->cache->gambler[$this->getUuid()]["lang"] = $lang;
    }

    public function getLang() : string {
        return $this->cache->gambler[$this->getUuid()]["lang"] ?? "en";
    }

    public function getLangClass() {
        return match ($this->getLang()) {
            "fr" => new French(),
            "en" => new English()
        };
    }

    public function translateMessage(Translatable|string $message, array $args = []) : string {
        if($message instanceof Translatable) {
            $message = $message->getText();
        }

        $lang = $this->getLangClass();

        $message = $lang->translates[$message];
        if(is_array($args)) {
            foreach($args as $arg) {
                $message = preg_replace("/[%]/", $arg, $message, 1);
            }
        }

        return $message;
    }

    // HOSTS & UHC & OTHERS FUNCTIONS //
    public function setHosts(int $hosts) : void {
        $this->cache->gambler[$this->getUuid()]["hosts"] = $hosts;
    }

    public function getHosts() : int {
        return (int)$this->cache->gambler[$this->getUuid()]["hosts"] ?? 0;
    }

    public function getDailyHostsByRank() : int {
        return match($this->getRank()) {
            self::RANK_GUEST => 0,
            self::RANK_BOOSTER => 2,
            self::RANK_PARTNER, self::RANK_VIP => 10,
            self::RANK_MVP => 15,
            self::RANK_MONKEY => 30,
            self::RANK_HELPER, self::RANK_MOD => 20,
            self::RANK_TEAM, self::RANK_ADMIN => 100,
        };
    }

    public function setBananas(int $bananas) : void {
        $this->cache->gambler[$this->getUuid()]["bananas"] = $bananas;
    }

    public function getBananas() : int {
        return (int)$this->cache->gambler[$this->getUuid()]["bananas"] ?? 0;
    }

    // MODERATIONS FUNCTIONS //

    public function addReportCount() : int {
        return $this->reports_count++;
    }

    public function getReportsCount() : int {
        return $this->reports_count;
    }

    public function canReport() : bool {
        if(time() - $this->last_report_time > 60) {
            $this->last_report_time = time();
            return true;
        }

        return false;
    }

    public function isBanExpired() : bool {
        $banInformation = $this->cache->ban[$this->getUuid()] ?? null;

        if($banInformation["expiration"] == "forever") {
            return false;

        } else {
            if(new \DateTime($banInformation["expiration"]) > new \DateTime("now")) return false;
            else return true;
        }
    }

    public function isMuteExpired() : bool {
        $muteInformation = $this->cache->mute[$this->getUuid()] ?? null;

        if($muteInformation["expiration"] == "forever") {
            return false;

        } else {
            if(new \DateTime($muteInformation["expiration"]) > new \DateTime("now")) return false;
            else return true;
        }
    }

    public function hasPermission($permissionName) : bool {
        if($this->isOp()) {
            return true;
        }

        return parent::hasPermission($permissionName);
    }

    public function getScoreboard() : ?Scoreboard {
        return $this->scoreboard;
    }

    public function setScoreboard(?Scoreboard $scoreboard) : ?Scoreboard {
        return $this->scoreboard = $scoreboard;
    }

    public function sendScoreboard() : void {
        if(!is_null($this->scoreboard)) {
            $scoreboard = new SetDisplayObjectivePacket();

            $scoreboard->displayName = $this->scoreboard->getDisplayName();
            $scoreboard->objectiveName = $this->scoreboard->getObjectiveName();
            $scoreboard->displaySlot = $this->scoreboard->getDisplaySlot();
            $scoreboard->sortOrder = $this->scoreboard->getSortOrder();
            $scoreboard->criteriaName = $this->scoreboard->getCriteriaName();

            $this->getNetworkSession()->sendDataPacket($scoreboard);

            $scorePacket = new SetScorePacket();
            $scorePacket->type = SetScorePacket::TYPE_CHANGE;

            foreach ($this->scoreboard->getLines() as $index => $line) {
                $entry = new ScorePacketEntry();
                $entry->objectiveName = $this->scoreboard->getObjectiveName();
                $entry->customName = $line;
                $entry->score = $index + 1;
                $entry->scoreboardId = $index + 1;
                $entry->type = ScorePacketEntry::TYPE_FAKE_PLAYER;

                $scorePacket->entries[] = $entry;
            }

            $this->getNetworkSession()->sendDataPacket($scorePacket);
        }
    }
}