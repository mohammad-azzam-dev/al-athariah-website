<?php

namespace App\Support;

/**
 * URL of a file in public/ with a version tag that changes whenever the file
 * changes, so browsers and CDNs (e.g. Cloudflare) never keep serving an old copy.
 */
class Asset
{
    public static function v(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}
