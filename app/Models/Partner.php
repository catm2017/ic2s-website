<?php

namespace App\Models;

use App\Models\Concerns\CleansUpImages;
use App\Support\UploadedImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use CleansUpImages;

    protected array $imageFields = ['logo'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order');
    }

    public function logoUrl(): ?string
    {
        return UploadedImage::url($this->logo);
    }
}
