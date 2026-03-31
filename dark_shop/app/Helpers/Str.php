<?php
/** Str — string utility helpers */
class Str {
    public static function slug(string $text): string {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }

    public static function e(mixed $val): string {
        return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
    }

    public static function excerpt(string $text, int $length = 120): string {
        $text = strip_tags($text);
        return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
    }

    public static function randomToken(int $length = 64): string {
        return bin2hex(random_bytes($length / 2));
    }

    public static function formatMoney(float $amount): string {
        return CURRENCY_SYMBOL . number_format($amount, 2);
    }

    public static function timeAgo(string $datetime): string {
        $time = strtotime($datetime);
        $diff = time() - $time;
        if ($diff < 60) return 'just now';
        if ($diff < 3600) return floor($diff/60) . ' min ago';
        if ($diff < 86400) return floor($diff/3600) . ' hr ago';
        if ($diff < 604800) return floor($diff/86400) . ' days ago';
        return date('M j, Y', $time);
    }
}
