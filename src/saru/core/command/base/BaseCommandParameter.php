<?php

declare(strict_types=1);

namespace saru\core\command\base;

use pocketmine\lang\Translatable;
use pocketmine\network\mcpe\protocol\types\command\CommandEnum;
use pocketmine\network\mcpe\protocol\types\command\CommandParameter;
use saru\core\player\SPlayer;

final class BaseCommandParameter {

    public const int FLAG_FORCE_COLLAPSE_ENUM = 0x0;
    public const int FLAG_HAS_ENUM_CONSTRAINT = 0x1;

    /** @param string[]|Translatable[] $enumValues */
    public static function create(
        string|Translatable $name,
        string|BaseCommandOptionType $enumType,
        ?array $enumValues = null,
        int $flag = self::FLAG_FORCE_COLLAPSE_ENUM,
        bool $optional = false
    ) : self {
        return new self($name, $enumType, $enumValues, $flag, $optional);
    }

    /** @var string[]|Translatable[] */
    public ?array $enumValues = null;

    /** @param string[]|Translatable[] $enumValues */
    public function __construct(
        public string|Translatable $name,
        public string|BaseCommandOptionType $enumType,
        ?array $enumValues = null,
        public int $flag = self::FLAG_FORCE_COLLAPSE_ENUM,
        public bool $optional = false
    ){
        $this->enumValues = $enumValues ? array_values($enumValues) : null;
    }

    public function encode(SPlayer $player): CommandParameter {
        $name = $this->name instanceof Translatable ? $player->getLanguage()->translate($this->name) : $this->name;
        $enumValues = $this->enumValues;

        if ($this->enumType instanceof BaseCommandOptionType) {
            if ($enumValues === null) {
                return CommandParameter::standard($name, $this->enumType->getValue(), $this->flag, $this->optional);
            }
            $enumType = $this->enumType->name();
        } else {
            $enumType = $this->enumType;
        }

        if ($enumValues !== null) {
            foreach ($enumValues as $key => $value) {
                if ($value instanceof Translatable) {
                    $enumValues[$key] = $player->getLanguage()->translate($value);
                }
            }
        }

        return CommandParameter::enum($name, new CommandEnum($enumType, $enumValues), $this->flag, $this->optional);
    }
}