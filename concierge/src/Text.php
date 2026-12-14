<?php
declare(strict_types=1);

namespace Grotta\Concierge;

/** UTF-8 helpers that do not depend on mbstring (its availability on the host is unconfirmed). */
final class Text
{
    public static function isUtf8(string $s): bool
    {
        return preg_match('//u', $s) === 1;
    }

    public static function len(string $s): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($s, 'UTF-8');
        }
        $n = preg_match_all('/./us', $s);
        return $n === false ? strlen($s) : $n;
    }

    public static function cut(string $s, int $max): string
    {
        if (self::len($s) <= $max) {
            return $s;
        }
        return preg_match('/^.{0,' . $max . '}/us', $s, $m) === 1 ? $m[0] : substr($s, 0, $max);
    }

    /** Guest or client text: no control or invisible characters, single spaces, bounded length. */
    public static function clean(string $s, int $max): string
    {
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $s) ?? '';
        $s = preg_replace('/[\x{200B}-\x{200F}\x{202A}-\x{202E}\x{2060}-\x{2064}\x{FEFF}]/u', '', $s) ?? '';
        $s = preg_replace('/\s+/u', ' ', $s) ?? '';
        return self::cut(trim($s), $max);
    }

    /** Lowercase, '&' to 'and', collapse punctuation: for name matching. */
    public static function norm(string $s): string
    {
        $s = function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s);
        $s = str_replace(['&', "\u{2019}", "'"], ['and', '', ''], $s);
        $s = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $s) ?? '';
        return trim($s);
    }
}
