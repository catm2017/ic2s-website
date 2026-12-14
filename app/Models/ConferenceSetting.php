<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ConferenceSetting extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    /** The single settings row (created with defaults if the table is empty). */
    public static function current(): self
    {
        return once(fn () => static::query()->first() ?? static::create(static::defaults()));
    }

    public static function defaults(): array
    {
        return [
            'short_name' => 'IC2S 2027',
            'full_name' => 'International Conference on Cybersecurity, Artificial Intelligence and Web Technologies',
            'edition_label' => '1st International Conference · Morocco & Senegal',
            'tagline' => 'International Conference on Cybersecurity, Artificial Intelligence and Web Technologies — a forum for researchers and doctoral students to present and discuss their work.',
            'starts_on' => '2027-05-03',
            'ends_on' => '2027-05-04',
            'opening_time' => '09:00',
            'timezone' => 'Africa/Casablanca',
            'venue' => 'SUPMTI Rabat',
            'city' => 'Rabat',
            'country' => 'Morocco',
            'contact_email' => 'contact@ic2s-conf.org',
            'topbar_text' => 'Call for Papers — coming soon',
            'program_notice' => 'The detailed program will be published after paper acceptance. The outline below is indicative.',
            'committees_notice' => 'Member names are published once each member has approved. This list is provisional.',
            'tracks_notice' => 'Track names and scope are pending approval by the organising committee. Topic lists below are indicative.',
        ];
    }

    /** "3 – 4 May 2027", "30 April – 2 May 2027", "3 May 2027". */
    public function dateRange(bool $withWeekdays = false): string
    {
        return static::formatRange($this->starts_on, $this->ends_on, $withWeekdays);
    }

    public static function formatRange(?Carbon $start, ?Carbon $end, bool $withWeekdays = false): string
    {
        if (! $start) {
            return 'To be announced';
        }

        $day = fn (Carbon $d, string $rest) => ($withWeekdays ? $d->format('l').' ' : '').$d->format('j'.$rest);

        if (! $end || $end->isSameDay($start)) {
            return $day($start, ' F Y');
        }

        if ($start->isSameMonth($end)) {
            return $day($start, '').' – '.$day($end, ' F Y');
        }

        if ($start->isSameYear($end)) {
            return $day($start, ' F').' – '.$day($end, ' F Y');
        }

        return $day($start, ' F Y').' – '.$day($end, ' F Y');
    }

    /** ISO date-time of the opening, for the countdown. */
    public function opensAtIso(): string
    {
        return Carbon::parse($this->starts_on->format('Y-m-d').' '.$this->opening_time, $this->timezone)->toIso8601String();
    }

    /** Number of conference days. */
    public function dayCount(): int
    {
        return (int) $this->starts_on->diffInDays($this->ends_on) + 1;
    }
}
