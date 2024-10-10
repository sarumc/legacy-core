<?php

declare(strict_types = 1);

namespace saru\core\utils;

final class SecUtils {

    public static function xor($data, $key): string {
        $out = [];
        $key_length = strlen($key);
        for ($i = 0; $i < strlen($data); $i++) {
            $out[] = chr(ord($data[$i]) ^ ord($key[$i % $key_length]));  // XOR with repeating key
        }
        return implode('', $out);
    }

    public static function deobfuscateSecrets($data, $key): string {
        return self::xor(base64_decode($data), $key);
    }
}