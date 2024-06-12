<?php

namespace saru\core\lang;

class Language {

    public array $translates;

    public function addTranslatable(array $translates) : self {
        $this->translates += $translates;

        return $this;
    }
}