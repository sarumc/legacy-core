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

namespace saru\core\translation;

use function basename;
use function file_exists;
use function file_get_contents;
use function glob;
use function is_array;
use function json_decode;
use function preg_replace;
use function vsprintf;

use const JSON_ERROR_NONE;

/**
 * Central translation store.
 *
 * Loads JSON files from a directory at init time and serves
 * localised messages for any registered language.
 *
 * Fallback chain: requested lang → {@link DEFAULT_LANG} → raw key.
 */
final class TranslationManager
{
    public const DEFAULT_LANG = 'en';

    /** @var array<string, array<string, string>> lang → [key → message] */
    private static array $messages = [];

    private static bool $loaded = false;

    //  Init

    /**
     * Walk a directory of .json files and load them all.
     *
     * Each file must be named {@code <lang>.json} (e.g. "en.json").
     */
    public static function load(string $directoryPath): void
    {
        if (self::$loaded) {
            return;
        }

        if (!file_exists($directoryPath)) {
            return;
        }

        $files = glob($directoryPath . '*.json');
        if ($files === false || $files === []) {
            return;
        }

        foreach ($files as $file) {
            $lang = basename($file, '.json');

            $content = file_get_contents($file);
            if ($content === false) {
                self::$messages[$lang] = [];
                continue;
            }

            $parsed = json_decode($content, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
                self::$messages[$lang] = [];
                continue;
            }

            /** @var array<string, string> $parsed */
            self::$messages[$lang] = $parsed;
        }

        self::$loaded = true;
    }

    //  Public API

    /**
     * Translate a key into the given language.
     *
     * Falls back to {@link DEFAULT_LANG}, then returns the raw
     * key surrounded by brackets if no translation exists at all.
     *
     * @param string                $key    Translation key
     * @param string                $lang   Language code (en/fr/es)
     * @param array<string, string> $params Placeholder replacements (bare % → %s)
     */
    public static function translate(string $key, string $lang, array $params = []): string
    {
        $raw = self::getRaw($key, $lang);

        if ($params === []) {
            return $raw;
        }

        // Convert bare "%" placeholders to "%s" for vsprintf,
        // but leave existing printf specifiers (%s, %d, %f) alone.
        $format = preg_replace('/%(?![sdf])/', '%s', $raw);

        return vsprintf($format, $params);
    }

    /**
     * Get all available language codes.
     *
     * @return string[]
     */
    public static function availableLanguages(): array
    {
        return array_keys(self::$messages);
    }

    /**
     * Check whether a language has translations loaded.
     */
    public static function hasLanguage(string $lang): bool
    {
        return isset(self::$messages[$lang]);
    }

    /**
     * Get raw messages array for a language.
     *
     * @return array<string, string>
     */
    public static function all(string $lang): array
    {
        return self::$messages[$lang] ?? [];
    }

    //  Internal

    /**
     * Resolve a key → raw string (no placeholder substitution).
     */
    private static function getRaw(string $key, string $lang): string
    {
        // 1) Requested language
        if (isset(self::$messages[$lang][$key])) {
            return self::$messages[$lang][$key];
        }

        // 2) Default language fallback
        if ($lang !== self::DEFAULT_LANG && isset(self::$messages[self::DEFAULT_LANG][$key])) {
            return self::$messages[self::DEFAULT_LANG][$key];
        }

        // 3) Any language (last resort)
        foreach (self::$messages as $messages) {
            if (isset($messages[$key])) {
                return $messages[$key];
            }
        }

        // 4) Raw key — not translated
        return '[' . $key . ']';
    }
}
