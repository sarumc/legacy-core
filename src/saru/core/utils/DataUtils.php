<?php

declare(strict_types=1);

namespace saru\core\utils;

/**
 * Utility class for handling data-related operations.
 * This class contains static methods for working with data processing and transformation.
 */
final class DataUtils {
    public const TIME_EXPIRE_CACHE = 5;

    /**
     * Replaces placeholders in the given query with corresponding parameter values.
     *
     * @param string $query The SQL query containing placeholders in the format `:key`.
     * @param array $parameters An associative array where keys correspond to placeholder names (without `:`)
     *                          and values are the replacements.
     *
     * @return string The SQL query with placeholders replaced by their respective parameter values.
     */
    public static function buildQueryByParameters(string $query, array $parameters): string {
        $placeholders = array_map(static fn ($key) => ':' . $key, array_keys($parameters));
        return str_replace($placeholders, array_values($parameters), $query);
    }
}