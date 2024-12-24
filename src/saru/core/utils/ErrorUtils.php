<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\utils;

use http\Exception\InvalidArgumentException;
use function is_callable;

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

	public function getCallback() : mixed {
		return $this->callback;
	}
}
