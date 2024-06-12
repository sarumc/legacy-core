<?php

declare(strict_types=1);

namespace saru\core\command\base;

use pocketmine\command\Command;
use pocketmine\lang\Translatable;
use pocketmine\permission\PermissionManager;
use saru\core\command\CommandManager;
use SaruMc\Core\saru\core\player\SPlayer;

/**
 * Class BaseCommand
 * @package saru\core\command
 */
abstract class BaseCommand extends Command {
    /** @var string[][] */
    private array $overPermission = [];

    /** @var BaseCommandParameter[][] */
    private array $overloads = [];

    public function __construct(string $name, Translatable|string $description = "", Translatable|string|null $usageMessage = null, array $aliases = []){
        if(!CommandManager::isRegistered()){
            throw new \LogicException('Tried creating menu before calling ' . CommandManager::class . ' register');
        }
        parent::__construct($name, $description, $usageMessage, $aliases);
    }

    final public function addParameter(BaseCommandParameter $parameter, int $overloadIndex) : void{
        $this->overloads[$overloadIndex][] = $parameter;
    }

    final public function setParameter(BaseCommandParameter $parameter, int $parameterIndex, int $overloadIndex) : void{
        $this->overloads[$overloadIndex][$parameterIndex] = $parameter;
    }

    final public function getParameter(int $parameterIndex, int $overloadIndex) : ?BaseCommandParameter {
        return $this->overloads[$overloadIndex][$parameterIndex] ?? null;
    }

    /** @param BaseCommandParameter[] $parameters */
    final public function addOverload(array $parameters) : void{
        $this->overloads[] = array_values($parameters);
    }

    /** @param BaseCommandOptionType[] $parameters */
    final public function setOverload(array $parameters, int $overloadIndex) : void{
        $this->overloads[$overloadIndex] = array_values($parameters);
    }

    /**
     * @param int $overloadIndex
     * @return array|null
     */
    final public function getOverload(int $overloadIndex) : ?array {
        return $this->overloads[$overloadIndex] ?? null;
    }

    /**
     * @param array $overloads
     */
    final public function setOverloads(array $overloads) : void {
        $this->overloads = $overloads;
    }

    final public function setOverloadPermission(int $overloadIndex, string $permission) : void{
        foreach(explode(';', $permission) as $perm){
            if(PermissionManager::getInstance()->getPermission($perm) === null){
                throw new \InvalidArgumentException("Cannot use non-existing permission \"$perm\"");
            }
        }
        $this->overPermission[$overloadIndex] = $permission;
    }

    final public function getOverloadPermission(int $overloadIndex) : ?array {
        return $this->overPermission[$overloadIndex] ?? null;
    }

    final public function hasOverloads() : bool{
        return $this->overloads !== [];
    }

    final public function encode(SPlayer $player) : array{
        $encode = [];
        $overPermission = $this->overPermission;
        foreach ($this->overloads as $overKey => $overload) {
            if (isset($overPermission[$overKey]) && !$player->hasPermission($overPermission[$overKey])) {
                continue;
            }

            foreach ($overload as $paramKey => $parameter){
                $encode[$overKey][$paramKey] = $parameter->encode($player);
            }
        }
        return $encode;
    }
}