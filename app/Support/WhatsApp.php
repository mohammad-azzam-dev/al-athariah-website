<?php

namespace App\Support;

/**
 * The site's WhatsApp contact. Reads config/athariyah.php, and falls back to the
 * default number in code too, so an empty value or a stale cached config can
 * never turn the WhatsApp links off.
 */
class WhatsApp
{
    public const DEFAULT_NUMBER = '96171121871'; // +961 71 121 871

    public const DEFAULT_MESSAGE = 'السلام عليكم، أودّ الاستفسار عن الدراسة والتسجيل في مجمع دار العلوم الأثرية.';

    /** International number, digits only. */
    public static function number(): string
    {
        $number = preg_replace('/\D+/', '', (string) config('athariyah.whatsapp.number'));

        return $number !== '' ? $number : self::DEFAULT_NUMBER;
    }

    public static function message(): string
    {
        return (string) (config('athariyah.whatsapp.message') ?: self::DEFAULT_MESSAGE);
    }

    /** wa.me link with a ready message (the general greeting by default). */
    public static function url(?string $text = null): string
    {
        return 'https://wa.me/'.self::number().'?text='.rawurlencode($text ?? self::message());
    }
}
