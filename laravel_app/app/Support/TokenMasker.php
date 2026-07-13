<?php

namespace App\Support;

class TokenMasker
{
    public static function mask(?string $token): string
    {
        $token = trim((string) $token, " \t\n\r\0\x0B\"'");

        if (strlen($token) <= 8) {
            return '********';
        }

        return substr($token, 0, 4)
            .str_repeat('*', max(8, strlen($token) - 8))
            .substr($token, -4);
    }

    public static function sanitize(?string $text): string
    {
        $text = (string) $text;

        $text = preg_replace_callback(
            '/(access_token=)([^&\s]+)/i',
            fn (array $match) => $match[1].self::mask(rawurldecode($match[2])),
            $text
        ) ?? $text;

        return preg_replace_callback(
            '/\bEA[A-Za-z0-9_-]{8,}\b/',
            fn (array $match) => self::mask($match[0]),
            $text
        ) ?? $text;
    }
}
