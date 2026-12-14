<?php

namespace App\Models\Concerns;

use App\Support\UploadedImage;
use Illuminate\Support\Facades\Storage;

/**
 * Deletes an uploaded image from the public disk (storage/app/public) when it is replaced or
 * when its record is deleted. The model lists its image columns in
 * `protected array $imageFields`.
 */
trait CleansUpImages
{
    public static function bootCleansUpImages(): void
    {
        static::updated(function ($model) {
            foreach ($model->imageFields as $field) {
                if ($model->wasChanged($field)) {
                    static::deleteImage($model->getOriginal($field));
                }
            }
        });

        static::deleted(function ($model) {
            foreach ($model->imageFields as $field) {
                static::deleteImage($model->getAttribute($field));
            }
        });
    }

    protected static function deleteImage(?string $path): void
    {
        if (filled($path) && ! str_contains($path, '://')) {
            Storage::disk(UploadedImage::DISK)->delete($path);
        }
    }
}
