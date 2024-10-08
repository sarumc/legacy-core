<?php

declare(strict_types = 1);

namespace saru\core\network\docker\mapping;

class LabelMapping
{
    private string $name;
    private string $value;

    public function __construct(string $name, string $value)
    {
        $this->name = $name;
        $this->value = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return "-l {$this->name}={$this->value}";
    }
}