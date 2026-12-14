<?php

namespace App\Support;

/**
 * Public URL of an image uploaded from the back-office.
 * Files live in storage/app/public and are served from /storage
 * (run `php artisan storage:link` once per server).
 */
class UploadedImage
{
    public const DISK = 'public';

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
