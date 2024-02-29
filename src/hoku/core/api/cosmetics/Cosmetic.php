<?php

namespace hoku\core\api\cosmetics;

abstract class Cosmetic {

    const CAPE_COSMETIC = 0;
    const EMOTE_COSMETIC = 1;
    const TRAIL_COSMETIC = 2;

    protected int $type;
    protected int $id;

    public function __construct(int $type, int $id) {
        $this->type = $type;
        $this->id = $id;
    }

    public function getType() : int {
        return $this->type;
    }

    public function getId() : int {
        return $this->id;
    }

    public function getPrice() : int {
        return $this->isExclusive() ? 500 : 1000;
    }

    abstract public function getName() : string;

    abstract public function isExclusive() : bool;
}