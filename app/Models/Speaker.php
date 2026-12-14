<?php

namespace App\Models;

use App\Models\Concerns\CleansUpImages;
use App\Support\UploadedImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    use CleansUpImages;

    protected array $imageFields = ['photo'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order');
    }

    public function photoUrl(): ?string
    {
        return UploadedImage::url($this->photo);
    }

    public function initials(): string
    {
        return (new CommitteeMember(['name' => $this->name]))->initials();
    }
}
