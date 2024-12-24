<?php

declare(strict_types=1);

namespace saru\core\utils;

/**
 * A utility class that provides methods for internet-related operations.
 */
final class Internet {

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
    public static function isOnline(string $url): bool {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if ($response !== false) {
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return $httpCode >= 200 && $httpCode < 400;
        } else {
            curl_close($ch);
            return false;
        }
    }
}