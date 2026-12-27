<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    public const COLORS = ['green' => 'Green', 'gold' => 'Gold', 'red' => 'Red', 'navy' => 'Dark green'];

    public const ICONS = [
        'shield' => 'Shield (security)',
        'chip' => 'Chip (AI / hardware)',
        'globe' => 'Globe (web)',
        'network' => 'Network',
        'data' => 'Database',
        'book' => 'Book',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'topics' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order');
    }

    public function programItems()
    {
        return $this->hasMany(ProgramItem::class);
    }

    /** Extra class on the card: the CSS has .gold and .red variants, green is the default. */
    public function cardClass(): string
    {
        return in_array($this->color, ['gold', 'red'], true) ? $this->color : '';
    }
}
