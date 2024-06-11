<?php

declare(strict_types=1);

namespace saru\core\command\base;

use pocketmine\network\mcpe\protocol\AvailableCommandsPacket as Type;
use pocketmine\utils\EnumTrait;

/**
 * Class BaseCommandOptionType
 * @package saru\core\command
 */
final class BaseCommandOptionType {

    use EnumTrait { // deprecated
        __construct as private __enumConstruct;
    }

    public function __construct(private readonly string $name, private readonly int $value){
        $this->__enumConstruct($name);
    }

    public function getValue() : int{
        return $this->value;
    }

    public function getName() : string{
        return $this->name;
    }

    public function equals(BaseCommandOptionType $other) : bool {
        return $this->value === $other->value;
    }

    private static function setup(): void {
        self::registerAll(
            new self('int', Type::ARG_TYPE_INT),
            new self('float', Type::ARG_TYPE_FLOAT),
            new self('value', Type::ARG_TYPE_VALUE),
            new self('wildcard_int', Type::ARG_TYPE_WILDCARD_INT),
            new self('operator', Type::ARG_TYPE_OPERATOR),
            new self('target', Type::ARG_TYPE_TARGET),
            new self('wildcard_target', Type::ARG_TYPE_WILDCARD_TARGET),
            new self('file', Type::ARG_TYPE_FILEPATH),
            new self('slot', Type::ARG_TYPE_EQUIPMENT_SLOT),
            new self('string', Type::ARG_TYPE_STRING),
            new self('int_position', Type::ARG_TYPE_INT_POSITION),
            new self('float_position', Type::ARG_TYPE_POSITION),
            new self('message', Type::ARG_TYPE_MESSAGE),
            new self('text', Type::ARG_TYPE_RAWTEXT),
            new self('json', Type::ARG_TYPE_JSON),
            new self('command', Type::ARG_TYPE_COMMAND)
        );
    }

    public function __toString() : string {
        return $this->name;
    }
}