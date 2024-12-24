<?php

declare(strict_types=1);

namespace saru\core\utils;

final class DataUtils {
    public const TIME_EXPIRE_CACHE = 5;

    public static function buildQueryByParameters(string $query, array $parameters): string {
        $placeholders = array_map(static fn ($key) => ':' . $key, array_keys($parameters));
        return str_replace($placeholders, array_values($parameters), $query);
    }
}