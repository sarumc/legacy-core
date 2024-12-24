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

namespace saru\core\database;

use saru\core\utils\DataUtils;
use function json_encode;
use function microtime;

/**
 * Represents the result of a query with additional contextual information,
 * such as the execution status, potential errors, and elapsed time.
 */
final class ResultQuery {

	public const SUCCESS = "SUCCESS";
	public const ERROR = "ERROR";

	private string $status;
	private string $reason;

	private array $errors = [];
	private array $rejects = [];

	private mixed $result;
	private float $timeResponse;

	/**
	 * Constructor method to initialize the object properties.
	 *
	 * @param string $status  The status of the operation.
	 * @param string $reason  The reason for the operation status.
	 * @param array  $errors  An array of errors encountered during the operation.
	 * @param array  $rejects An array of rejected items or data.
	 * @param mixed  $result  The result of the operation which may vary in type.
	 *
	 * @return void
	 */
	public function __construct(string $status, string $reason, array $errors, array $rejects, mixed $result) {
		$this->status = $status;
		$this->reason = $reason;
		$this->errors = $errors;
		$this->rejects = $rejects;
		$this->result = $result;
		$this->timeResponse = microtime(true);
	}

	public function getStatus() : string {
		return $this->status;
	}

	public function getReason() : string {
		return $this->reason;
	}

	public function getErrors() : array {
		return $this->errors;
	}

	public function getRejects() : array {
		return $this->rejects;
	}

	public function getResult() : mixed {
		return $this->result;
	}

	public function getTimeResponse() : float {
		return $this->timeResponse;
	}

	public function getTimeRemaining() : float {
		return microtime(true) - $this->timeResponse;
	}

	public function isExpired() : bool {
		return $this->getTimeRemaining() > DataUtils::TIME_EXPIRE_CACHE;
	}

	public function toJson() : string
	{
		return json_encode([
			"status" => $this->status,
			"reason" => $this->reason,
			"errors" => $this->errors,
			"rejects" => $this->rejects,
			"result" => $this->result,

			"timeResponse" => $this->timeResponse
		]);
	}
}
