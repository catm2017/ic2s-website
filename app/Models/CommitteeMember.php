<?php

namespace App\Models;

use App\Models\Concerns\CleansUpImages;
use App\Support\UploadedImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CommitteeMember extends Model
{
    public const COMMITTEES = [
        'chair' => 'Conference Chair',
        'senior' => 'Senior Committee',
        'junior' => 'Junior Committee',
        'scientific' => 'Scientific Committee',
    ];

    use CleansUpImages;

    protected array $imageFields = ['photo'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order')->orderBy('name');
    }

    public function photoUrl(): ?string
    {
        return UploadedImage::url($this->photo);
    }

    /** "Prof. Ahmed Zellou" -> "AZ" (titles are skipped). */
    public function initials(): string
    {
        $words = collect(preg_split('/\s+/', trim($this->name)))
            ->reject(fn ($w) => in_array(Str::lower(rtrim($w, '.')), ['prof', 'dr', 'pr', 'mr', 'mrs', 'ms', 'eng']))
            ->values();

        return Str::upper(Str::substr($words->first() ?? '?', 0, 1).Str::substr($words->count() > 1 ? $words->last() : '', 0, 1));
    }
}
