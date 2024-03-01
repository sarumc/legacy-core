<?php

declare(strict_types=1);

namespace hoku\core\commands\types\selectors;

use hoku\core\SPlayer;
use pocketmine\command\CommandSender;
use pocketmine\entity\Entity;
use pocketmine\math\Vector3;

abstract class Selector {

    const DEFAULT_PARAMS = [
        // Coordinates of the center, will be modified if player in command
        "x" => 0,
        "y" => 0,
        "z" => 0,
        "lvl" => "", // The world to search in. Defaults to the current world in case of console, current world in the case of a player

        // Search by coordinates
        "dx" => 0, // Distance from the center in x (0 = no limit)
        "dy" => 0, // Distance from the center in y (0 = no limit)
        "dz" => 0, // Distance from the center in z (0 = no limit)
        "r" => 0, // Radius max (0 = no limit)
        "rm" => 0, // Radius min

        // Search by pitch and yaw
        "rx" => 180, // Pitch max
        "rxm" => 0, // Pitch min
        "ry" => 360, // Yaw max
        "rym" => 0, // Yaw min

        // Count searching
        "c" => 0,

        // Player parameters searching
        "m" => -1, // Gamemode
        "l" => PHP_INT_MAX, // Maximum xp level
        "lm" => 0, // Min xp level
        "name" => "", // Displayed name of the entity (display name for the player, name tag rename for entity)
        "type" => "all", // Type of the entity (only for entity selector). "all" means all entities
        "tag" => "Health", // Check if the tag exists in the entity/player.
    ];

    protected string $name;
    public static $selectors;
    protected string $selectorChar;
    protected bool $acceptModifiers;

    /**
     * Defines base for a selector
     *
     * @param string $name  The name of the selector. E.g: "All players", "Entities", ...
     * @param string $selectorChar  What should be after the "@" to use this selector
     * @param bool $acceptModifiers Should the selector accept modifiers? If false, arguments used in commands will be ignored. Can save alot of performances.
     */
    public function __construct(string $name, string $selectorChar, bool $acceptModifiers){
        $this->name = $name;
        $this->selectorChar = $selectorChar;
        $this->acceptModifiers = $acceptModifiers;
    }

    /**
     * Returns the name of the selector. E.g: "All players", "Entities", ...
     *
     * @return string
     */
    public function getName(): string{
        return $this->name;
    }

    /**
     * Returns the character of the selector. What should be after the "@" to use this selector
     *
     * @return string
     */
    public function getSelectorChar(): string{
        return $this->selectorChar;
    }

    /**
     * Should the selector accept modifiers? If false, arguments used in commands will be ignored. Can save alot of performances.
     *
     * @return bool
     */
    public function acceptsModifiers(): bool{
        return $this->acceptModifiers;
    }

    /**
     * Gets all the possible values for a selector depending on the sender and the parameters.
     * Return should be an array of all the possible strings that match up to this selector.
     *
     * @param CommandSender $sender
     * @param String[] $parameters
     * @return String[]
     */
    abstract public function applySelector(CommandSender $sender, array $parameters = []): array;

    /**
     * Check if an entity $entity matches default params provided in $params.
     *
     * @param Entity $entity
     * @param array $params
     * @return bool
     */
    public function checkDefaultParams(Entity $entity, array $params): bool{
        $dist = sqrt($entity->getLocation()->distanceSquared(new Vector3($params["x"], $params["y"], $params["z"])));
        if(($params["r"] !== 0 && $dist > $params["r"]) || $dist < $params["rm"]) return false; // Not in range
        if($params["dx"] !== 0 && abs($entity->getLocation()->x - $params["x"]) > $params["dx"]); // Not in x range
        if($params["dy"] !== 0 && abs($entity->getLocation()->y - $params["y"]) > $params["dy"]); // Not in y range
        if($params["dz"] !== 0 && abs($entity->getLocation()->z - $params["z"]) > $params["dz"]); // Not in z range
        if($params["m"] !== -1 && $entity instanceof SPlayer && $entity->getGamemode() !== $params["m"]) return false; // Not in the right mode.
        if($params["rx"] < $entity->getLocation()->getPitch() || $entity->getLocation()->getPitch() < $params["rxm"]) return false; // Not in range pitch
        if($params["ry"] < $entity->getLocation()->getYaw() || $entity->getLocation()->getYaw() < $params["rym"]) return false; // Not in range yaw
        if($entity instanceof SPlayer && ($entity->getXpManager()->getXpLevel() > $params["l"] || $entity->getXpManager()->getXpLevel() < $params["lm"])) return false; // Not in range XP
        if($params["name"] !== "" && (($entity instanceof SPlayer && $entity->getDisplayName() !== $params["name"]) ||
                (!($entity instanceof SPlayer) && $entity->getNameTag() !== $params["name"]))) return false; // Not selected name
        $entityClassName = explode("\\", get_class($entity))[count(explode("\\", get_class($entity))) - 1];
        if(substr($params["type"], 0, 1) == "!" && $entityClassName == substr($params["type"], 1)) return false; // Should not be this kind of entity
        if($params["type"] !== "all" && $entityClassName !== $params["type"]) return false; // Not the required kind of entity
        return true;
    }

    public static function checkArgParams(array $match, int $index): array{
        $params = [];
        if (strlen($match[2][$index]) !== 0) {
            if (strpos($match[3][$index], ",") !== -1) {
                foreach (explode(",", $match[3][$index]) as $param) {
                    $parts = explode("=", $param);
                    $params[$parts[0]] = $parts[1];
                }
            } else {
                $parts = explode("=", $match[3][$index]);
                $params[$parts[0]] = $parts[1];
            }
        } return $params;
    }

    public static function buildRegExr() : string {
        $regexr = "/ @(";
        $regexr .= preg_replace("/(\\$|\\(|\\)|\\^|\\[|\\])/", "\\\\$1",
            implode("|", array_keys(self::$selectors))
        );

        $regexr .= ")(\\[(((\w+)?=(.)+(,)?){1,})\\])?";
        $regexr .= "( |$)/";
        return $regexr;
    }

    public static function registerSelector(self $sel): void{
        self::$selectors[$sel->getSelectorChar()] = $sel;
    }

    public static function unregisterSelector(string $selChar): void{
        unset(self::$selectors[$selChar]);
    }

    public static function getSelector(string $selChar) : self {
        return self::$selectors[$selChar];
    }
}