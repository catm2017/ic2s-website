<?php

namespace App\Models;

use App\Models\Concerns\CleansUpImages;
use App\Support\UploadedImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use CleansUpImages;

    protected array $imageFields = ['image'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order');
    }

    /** CSS background value: uploaded image first, online fallback second. */
    public function background(): string
    {
        return collect([UploadedImage::url($this->image), $this->fallback_url])
            ->filter()
            ->map(fn ($url) => "url('".e($url)."')")
            ->implode(', ');
    }
}
