<?php

declare(strict_types=1);

namespace hoku\core\events\listener;

use hoku\core\api\API;
use hoku\core\commands\types\selectors\Selector;
use hoku\core\database\base\Cache;
use hoku\core\database\Connection;
use hoku\core\events\custom\SPlayerDeathEvent;
use hoku\core\SPlayer;
use hoku\core\utils\Chat;
use hoku\core\api\cosmetics\Cape;
use hoku\core\utils\interfaces\ICapes;
use hoku\core\utils\Utils;
use hoku\lobby\LPlayer;
use hoku\core\utils\interfaces\Constants;
use pocketmine\command\CommandSender;
use pocketmine\entity\projectile\EnderPearl;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\entity\ProjectileHitEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerChatEvent;
use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\event\server\CommandEvent;
use pocketmine\player\Player;
use pocketmine\Server;
use pocketmine\utils\TextFormat;

class PlayerListener extends Utils implements Listener, Constants {

    public static array $skin = [];
    public static array $target = [];

    protected Cache $cache;

    public function __construct() {
        $this->cache = Cache::getInstance();
    }

    /**
     * Prevent reconnection from banned players
     *
     * @param PlayerLoginEvent $event
     * @return void
     */
    public function onLogin(PlayerLoginEvent $event) : void {
        $player = $event->getPlayer();
        if(!$player instanceof SPlayer) return;

        $bInfo = $this->cache->ban[$player->getUuid()] ?? null;
        if(isset($bInfo)) {
            if(!$player->isBanExpired()) {
                $player->kick($player->translateMessage("BAN_LOGIN", [$bInfo["reason"], ($bInfo["expiration"] == "-1" ? "Forever" : Utils::diffString(new \DateTime("now"), new \DateTime($bInfo["expiration"])))]));

            } else {
                (new Connection())->sendQuery("DELETE FROM `ban` WHERE `uuid` = '" . $player->getUuid() . "'");
                unset($this->cache->ban[$player->getUuid()]);
            }
        }
    }

    /**
     * Create new account for the player, set permissions and nametag
     *
     * @param PlayerJoinEvent $event
     * @return void
     */
    public function onJoin(PlayerJoinEvent $event) : void {
        $player = $event->getPlayer();
        $playerSkin = $player->getSkin();
        $name = $player instanceof SPlayer ? $player->getDisplayName() : $player->getName();

        if($player instanceof SPlayer) {
            self::$skin[$player->getUuid()] = $playerSkin;
            self::$target[$player->getUuid()] = $name;

            if(!isset($this->cache->gambler[$player->getUuid()])) {
                $this->cache->gambler[$player->getUuid()] = ["name" => $player->getName(), "rank" => SPlayer::RANK_GUEST, "bananas" => 0, "hosts" => 0, "lang" => API::getCountry($player->getNetworkSession()->getIp()), "cape" => ICapes::NONE];
                (new Connection)->sendQuery("INSERT INTO `gambler` (`uuid`, `name`, `rank`, `bananas`, `hosts`, `lang`, `cape`) VALUES ('" . $player->getUuid() . "', '" . $player->getName() . "', '" . SPlayer::RANK_GUEST . "', '" . 0 . "', '" . 0  . "', '" . API::getCountry($player->getNetworkSession()->getIp()) . "', '" . ICapes::NONE . "')");
            }

            if(!isset($this->cache->cosmetics[$player->getUuid()])) {
                $this->cache->cosmetics[$player->getUuid()] = ["capes" => [], "emotes" => [], "trails" => []];
                (new Connection)->sendQuery("INSERT INTO `cosmetics` (`uuid`, `capes`, `emotes`, `trails`) VALUES ('" . $player->getUuid() . "', '" . serialize([]) . "', '" . serialize([]) . "', '" . serialize([]) . "')");
            }

            if($player->getEquippedCape() !== null) {
                $player->equipCape(new Cape($player->getEquippedCape()));
            }

            $player->addPermissions();
            $player->setNameTag(TextFormat::BLUE . "[" . SPlayer::RANK[$player->getRank()] . TextFormat::BLUE ."] " . $player->getRankColor() . TextFormat::BOLD . "{$name}" . TextFormat::RESET);
        }
    }

    /**
     * Update the connect status of the player and unset from player reply private msg
     *
     * @param PlayerQuitEvent $event
     * @return void
     */
    public function onQuit(PlayerQuitEvent $event) : void {
        $player = $event->getPlayer();
        if(!$player instanceof SPlayer) return;

        unset(Chat::$lastPlayer[$player->getName()]);

        (new Connection())->sendQuery("
            UPDATE `gambler` SET
            `name` = '" . $player->getName() . "',
            `rank` = '" . $player->getRank() . "',
            `bananas` = '" . $player->getBananas() . "',
            `hosts` = '" . $player->getHosts() . "',
            `lang` = '" . $player->getLang() . "',
            `cape` = '" . $player->getEquippedCape() . "'
            WHERE `uuid` = '" . $player->getUuid() . "'
        ");
    }

    /**
     * Set custom player class system
     *
     * @param PlayerCreationEvent $event
     * @return void
     */
    public function onPlayerCreation(PlayerCreationEvent $event) : void {
        $event->setPlayerClass(SPlayer::class);

        switch (true) {
            case class_exists("hoku\lobbu\LPlayer"):
                $event->setPlayerClass(LPlayer::class);
                break;
        }
    }

    /**
     * Format the chat
     *
     * @param PlayerChatEvent $event
     * @return void
     */
    public function onPlayerChat(PlayerChatEvent $event): void {
        $player = $event->getPlayer();
        $message = $event->getMessage();
        $name = $player instanceof SPlayer ? $player->getDisplayName() : $player->getName();

        if($player instanceof SPlayer) {
            if(!(new Chat)->checkMessage($player, $message)) {
                $event->cancel();
            }

            if($player->getDisplayName() != $player->getName()) {
                $event->setFormat(TextFormat::DARK_GRAY . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}");
            }

            if(str_starts_with($message, "@")) {
                $event->cancel();
                $message = str_replace("@", "", $message);

                foreach(Server::getInstance()->getOnlinePlayers() as $p) {
                    if(!$p instanceof SPlayer) return;
                    if($p->isStaff()) $p->sendMessage("§9[§cStaffChat§9] §b: " . TextFormat::BLUE . "[" . SPlayer::RANK[$player->getRank()] . TextFormat::BLUE ."] " . $player->getRankColor() . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}");
                }
            }

            $player->getRank() === SPlayer::RANK_GUEST ? $event->setFormat($player->getRankColor() . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}") : $event->setFormat(TextFormat::BLUE . "[" . SPlayer::RANK[$player->getRank()] . TextFormat::BLUE ."] " . $player->getRankColor() . "$name " . TextFormat::RESET . TextFormat::AQUA . "» §f{$message}");
        }
    }

    /**
     * Smooth EnderPearl
     *
     * @param ProjectileHitEvent $event
     * @return void
     */
    public function onProjectileHit(ProjectileHitEvent $event) : void {
        $projectile = $event->getEntity();
        $entity = $projectile->getOwningEntity();

        if($projectile instanceof EnderPearl && $entity instanceof Player) {
            $vector = $event->getRayTraceResult()->getHitVector();
            if($entity->getWorld()->getDisplayName() !== self::LOBBY_NAME) {
                (function() use($vector, $entity) : void {
                    $this->setPosition($vector);

                    //$setPosition = new \ReflectionMethod($entity, 'setPosition');
                    //$setPosition->invoke($entity, $vector);
                })->call($entity);

                $location = $entity->getLocation();
                if($entity instanceof SPlayer) {
                    $entity->getNetworkSession()->syncMovement($location, $location->yaw, $location->pitch);
                    $projectile->setOwningEntity(null);
                }
            }
        }
    }

    /**
     *
     * @param CommandEvent $event
     * @priority HIGHEST
     * @return void
     *
     */
    public function onServerCommand(CommandEvent $event): void{
        /*if(!$event->getSender() instanceof ConsoleCommandSender) return;
        $m = $event->getCommand();
        if($this->execSelectors($m, $event->getSender())) $event->cancel();*/
    }

    /**
     *
     * @param string $m
     * @param CommandSender $sender
     * @return bool
     *
     */
    public function execSelectors(string $m, CommandSender $sender): bool{
        preg_match_all(Selector::buildRegExr(), $m, $matches);
        $commandsToExecute = [$m];

        foreach($matches[0] as $index => $match){
            if(isset(Selector::$selectors[$matches[1][$index]])){
                $params = Selector::$selectors[$matches[1][$index]]->acceptsModifiers() ? Selector::checkArgParams($matches, $index): [];
                $newCommandsToExecute = [];
                foreach($commandsToExecute as $indexB => $cmd){
                    foreach(Selector::$selectors[$matches[1][$indexB]]->applySelector($sender, $params) as $selectorStr){
                        if(strpos($selectorStr, " ") !== -1) $selectorStr = explode(" ", $selectorStr)[count(explode(" ", $selectorStr)) - 1]; // Name w/ spaces. Match the nearest name in the player. Not perfect :/
                        $newCommandsToExecute[] = substr_replace($cmd, " " . $selectorStr . " ", strpos($cmd, $match), strlen($match));
                    }

                    if(count($newCommandsToExecute) == 0) {
                        $sender->sendMessage("§cYour selector $match (" . Selector::$selectors[$matches[1][$indexB]]->getName() . ") did not match any player/entity.");
                        return true;
                    }
                } $commandsToExecute = $newCommandsToExecute;
            }
        }

        if(!isset($matches[0][0]))return false;

        foreach($commandsToExecute as $cmd){
            $this->getServer()->dispatchCommand($sender, $cmd);
        } return true;
    }

    public function onDamage(EntityDamageEvent $event) : void {
        $player = $event->getEntity();

        if($player instanceof SPlayer) {
            if($event->getFinalDamage() > $player->getHealth()) {
                $event->cancel();

                if($event instanceof EntityDamageByEntityEvent && ($killer = $event->getDamager()) instanceof SPlayer) {
                    $ev = new SPlayerDeathEvent($player, $killer);
                } else {
                    $ev = new SPlayerDeathEvent($player);
                }

                $ev->call();
            }
        }
    }
}