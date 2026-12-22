<?php

namespace App\Support;

/**
 * The real maximum size of a book upload: the smaller of the site's own limit
 * (config athariyah.books.max_kb) and the server's PHP limits (upload_max_filesize,
 * post_max_size), with Arabic messages for when a file is too big.
 */
class UploadLimit
{
    /** Effective limit in bytes. */
    public static function bytes(): int
    {
        $limits = [(int) config('athariyah.books.max_kb') * 1024];
        foreach (['upload_max_filesize', 'post_max_size'] as $key) {
            $bytes = self::iniBytes((string) ini_get($key));
            if ($bytes > 0) {
                $limits[] = $bytes;
            }
        }

        return min($limits);
    }

    /** True when the server's PHP settings, not the site, set the limit. */
    public static function setByServer(): bool
    {
        return self::bytes() < (int) config('athariyah.books.max_kb') * 1024;
    }

    /** e.g. "8", "2.5", "100" (megabytes, for Arabic text). */
    public static function megabytes(?int $bytes = null): string
    {
        $mb = ($bytes ?? self::bytes()) / 1048576;
        $text = number_format($mb, $mb < 10 ? 1 : 0, '.', '');

        // drop a trailing ".0" only (never the zeros of a whole number like 100)
        return str_contains($text, '.') ? rtrim(rtrim($text, '0'), '.') : $text;
    }

    public static function tooLargeMessage(): string
    {
        $message = 'حجم الملف أكبر من الحد المسموح للرفع ('.self::megabytes().' ميغابايت). اختر ملفًا أصغر';

        return self::setByServer()
            ? $message.'، أو ارفع حدّ الرفع في إعدادات PHP على الاستضافة (upload_max_filesize و post_max_size).'
            : $message.'.';
    }

    /** "8M" / "512K" / "1G" / "1048576" -> bytes; 0 means no limit. */
    public static function iniBytes(string $value): int
    {
        $value = trim($value);
        if ($value === '' || $value === '-1') {
            return 0;
        }
        $number = (float) $value;

        return (int) match (strtolower(substr($value, -1))) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
