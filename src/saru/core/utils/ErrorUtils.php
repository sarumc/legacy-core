<?php

declare(strict_types=1);

namespace saru\core\utils;

use http\Exception\InvalidArgumentException;

final class ErrorUtils {

    public function __construct(private mixed $callback) {
        if(!is_callable($this->callback)) throw new InvalidArgumentException("Callback must be callable");
    }

    public function getCallback(): mixed {
        return $this->callback;
    }
}