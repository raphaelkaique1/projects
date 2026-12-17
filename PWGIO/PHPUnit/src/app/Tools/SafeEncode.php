<?php

declare(strict_types=1);

namespace App\Tools;

final readonly class SafeEncode
{
    public static function html(string $text): string
    {
        return htmlspecialchars(
            string: $text,
            flags: ENT_QUOTES | ENT_SUBSTITUTE | ENT_DISALLOWED | ENT_HTML5,
            encoding: 'UTF-8',
            double_encode: true
        );
    }
}