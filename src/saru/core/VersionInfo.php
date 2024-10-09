<?php

declare(strict_types=1);

namespace saru\core;

final class VersionInfo {
    public const MAJOR = "1";
    public const MINOR = "0";
    public const PATCH = "0";

    public const NAME = 'Saru-Core';
    public const AUTHORS = ["aldauge"];

    private static ?string $gitHash = null;

    public static function getGitHash(): string {
        if(!is_null(self::$gitHash)) {
            return self::$gitHash;
        }

        self::$gitHash = trim(shell_exec('git rev-parse --short HEAD'));
        return self::$gitHash;
    }

    public function getVersion(): string {
        return self::MAJOR . '-' . self::MINOR . '-' . self::PATCH;
    }

    public function getAuthors(): array {
        return self::AUTHORS;
    }

    public function __toString(): string {
        return self::NAME . ' v' . $this->getVersion() . ' (' . self::getGitHash() . ')';
    }
}