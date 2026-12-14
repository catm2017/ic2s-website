<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ImportantDate extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'extended' => 'Extended',
        'passed' => 'Passed',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'end_date' => 'date',
            'in_timeline' => 'boolean',
        ];
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('date');
    }

    public function isTba(): bool
    {
        return $this->date === null;
    }

    public function dateLabel(): string
    {
        return ConferenceSetting::formatRange($this->date, $this->end_date);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
