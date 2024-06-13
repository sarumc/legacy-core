<?php

namespace saru\core\lang;

class Language {

    public array $translates;

    public final function addTranslatable(array $translates) : self {
        $this->translates += $translates;

        return $this;
    }

    public final function setTranslatable(string $key, string $value) : self {
        $this->translates[$key] = $value;

        return $this;
    }

    public final function removeTranslatable(string $key) : void {
        unset($this->translates[$key]);
    }

    public final function getTranslatable(string $key) : string {
        return $this->translates[$key];
    }

    public final function getTranslatables() : array {
        return $this->translates;
    }
}