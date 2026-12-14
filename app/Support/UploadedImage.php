<?php

namespace App\Support;

/**
 * Public URL of an image uploaded from the back-office (uploads disk).
 */
class UploadedImage
{
    public const DISK = 'uploads';

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('uploads/'.ltrim($path, '/'));
    }
}
