<?php

namespace App\Support;

/**
 * URL of a file in public/ with its modification time appended (?v=...),
 * so browsers download the new CSS/JS as soon as the file changes instead
 * of mixing a cached old stylesheet with new HTML.
 */
class VersionedAsset
{
    public static function url(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}
