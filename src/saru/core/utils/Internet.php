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

use function curl_exec;
use function curl_getinfo;
use function curl_init;
use function curl_setopt;
use function in_array;
use function is_array;
use function json_decode;

use function strtolower;
use const CURLINFO_HTTP_CODE;
use const CURLOPT_FOLLOWLOCATION;
use const CURLOPT_NOBODY;
use const CURLOPT_RETURNTRANSFER;
use const CURLOPT_TIMEOUT;

/**
 * A utility class that provides methods for internet-related operations.
 */
final class Internet
{
	/**
	 * Checks if a given URL is reachable and online.
	 *
	 * This method uses a cURL request to determine if the specified URL is accessible.
	 * It performs a HEAD request (no body content) and checks the HTTP response code
	 * to determine if the URL is online. HTTP response codes in the range of 200-399
	 * indicate that the URL is reachable.
	 *
	 * @param string $url The URL to check for online status.
	 *
	 * @return bool Returns `true` if the URL is online (i.e., response code is 200-399),
	 *              or `false` if the URL cannot be reached or an error occurs during the request.
	 */
	public static function isOnline(string $url) : bool
	{
		$ch = curl_init($url);

		curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$response = curl_exec($ch);

		if ($response !== false) {
			$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

			return $httpCode >= 200 && $httpCode < 400;
		} else {
			return false;
		}
	}

	public static function getGeolocation(string $ip) : string
	{
		$ch = curl_init("http://ip-api.com/json/" . $ip);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 5);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$raw = curl_exec($ch);
		if ($raw === false) {
			return "en";
		}

		$query = json_decode($raw, true);
		if (!is_array($query) || ($query["status"] ?? null) !== "success") {
			return "en";
		}

		$cc = strtolower((string) ($query["countryCode"] ?? ""));
		if (in_array($cc, ["us", "gb", "au", "nz", "ca", "ie"], true)) {
			return "en";
		}

		if (in_array($cc, ["fr", "be", "lu", "ch", "mc"], true)) {
			return "fr";
		}

		if (in_array($cc, ["es", "mx", "ar", "co", "cl", "pe"], true)) {
			return "es";
		}

		return "en";
	}
}
