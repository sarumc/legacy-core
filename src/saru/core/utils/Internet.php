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
use function file_get_contents;
use function in_array;
use function strtolower;
use function unserialize;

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
    public static function isOnline(string $url): bool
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

    public static function getGeolocation(string $ip): string
    {
        $query = @unserialize(file_get_contents("http://ip-api.com/php/" . $ip));
        if ($query["status"] === "success") {
            $cc = strtolower($query["countryCode"]);
            if (in_array($cc, ["en", "us"], true)) {
                return "en";

            } elseif (in_array($cc, ["fr", "be", "lu", "ca"], true)) {
                return "fr";
            }
        }

        return "fr";
    }
}
