<?php

declare(strict_types=1);

namespace saru\core\utils;

use http\Exception\InvalidArgumentException;

/**
 * Utility class for error handling that utilizes a callable callback.
 *
 * This class encapsulates a callable callback, validated during instantiation.
 */
final class ErrorUtils {

    /**
     * Constructor method for initializing the object with a callback.
     *
     * @param mixed $callback A callable to be used within the class. Must meet PHP's callable requirement.
     *
     * @return void
     * @throws InvalidArgumentException If the provided callback is not callable.
     */
    public function __construct(private mixed $callback) {
        if(!is_callable($this->callback)) throw new InvalidArgumentException("Callback must be callable");
    }

    public function getCallback(): mixed {
        return $this->callback;
    }
}