<?php

declare(strict_types=1);

namespace saru\core\database\handler;

use saru\core\database\ResultQuery;

final class CachingQueryHandler {
    private static array $cache = [];

    public static function get(string $query) : ?ResultQuery {
        return self::$cache[$query] ?? null;
    }

    public static function set(string $query, ResultQuery $result) : void {
        self::$cache[$query] = $result;
    }

    public static function clear() : void {
        self::$cache = [];
    }

    public static function clearQuery(string $query) : void {
        unset(self::$cache[$query]);
    }

    public static function getResultFromCache(string $query): ?ResultQuery {
        $cached = self::get($query);
        if ($cached !== null) {
            if (!$cached->isExpired()) {
                return $cached;
            }
            self::clearQuery($query);
        }
        return null;
    }
}