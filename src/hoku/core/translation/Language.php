<?php

namespace hoku\core\translation;

class Language {

    public array $translates;

    public function addTranslatable(array $translates) : self {
        $this->translates += $translates;

        return $this;
    }
}