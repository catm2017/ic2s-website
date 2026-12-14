<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramItem extends Model
{
    public const TYPES = [
        'session' => 'Paper session',
        'keynote' => 'Keynote',
        'ceremony' => 'Ceremony',
        'break' => 'Break / meal',
        'other' => 'Other',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'day' => 'date',
            'is_tba' => 'boolean',
        ];
    }

    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function timeLabel(): string
    {
        $start = substr((string) $this->starts_at, 0, 5);

        return $this->ends_at ? $start.' – '.substr((string) $this->ends_at, 0, 5) : $start;
    }
}
