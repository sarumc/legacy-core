<?php

declare(strict_types=1);

namespace saru\core\utils;

/**
 * Utility class containing helpful methods for various operations.
 * Provides static methods for commonly-used functionalities.
 */
final class Utils {

    /**
     * Checks whether the given word is listed as a banned word.
     *
     * @param string $word The word to check against the list of banned words.
     * @return bool Returns true if the word is a banned word; false otherwise.
     */
    public static function isBanword(string $word): bool {
        // ToDo : instead of retrieving content of the website for each call
        // Create a task that update maybe every hour/day and use the retrieved content here
        $banWordsUrl = "https://saru.fr/cgu/banwords";
        if (!Internet::isOnline($banWordsUrl)) return false;

        try {
            $banWordsContent = file_get_contents($banWordsUrl);
            if ($banWordsContent === false) {
                throw new \Exception("Failed to retrieve the banwords file.");
            }

            $banWords = array_map('trim', explode("\n", $banWordsContent));
            return in_array(strtolower($word), array_map('strtolower', $banWords), true);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}