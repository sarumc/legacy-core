<?php

declare(strict_types=1);

namespace saru\core\network;

final class Internet {

    public static function isOnline(string $hostname): bool {
        $result = shell_exec("ping -c 1 $hostname");
        return str_contains($result, '1 packets transmitted, 1 received');
    }

    public static function getCountry(string $ip): string {
        $defaultLanguage = "en";

        $host = "http://ip-api.com/php";
        if(!self::isOnline($host)) return $defaultLanguage;

        try {
            $response = file_get_contents($host . $ip);
            if ($response === false) {
                throw new \RuntimeException("Failed to retrieve data from IP API.");
            }

            $query = unserialize($response);
            if ($query === false || !isset($query["status"])) {
                throw new \RuntimeException("Invalid response from IP API.");
            }

            if ($query["status"] === "success") {
                $countryCode = strtolower($query["countryCode"]);

                $englishSpeakingCountries = ["en", "us"];
                $frenchSpeakingCountries = ["fr", "be", "lu", "ca"];

                if (in_array($countryCode, $englishSpeakingCountries, true)) {
                    return "en";
                }

                if (in_array($countryCode, $frenchSpeakingCountries, true)) {
                    return "fr";
                }
            }
        } catch (\Exception $e) {
            return $defaultLanguage;
        }

        return $defaultLanguage;
    }
}