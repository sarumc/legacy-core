<?php

declare(strict_types=1);

namespace saru\core\utils;

final class Internet {

    public static function isOnline(string $hostname): bool {
        $result = shell_exec("ping -c 1 $hostname");
        return str_contains($result, '1 packets transmitted, 1 received');
    }
}