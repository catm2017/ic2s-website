<?php

namespace App\Http\Controllers;

use App\Models\CommitteeMember;
use App\Models\ImportantDate;
use App\Models\ProgramItem;
use App\Models\Slide;
use App\Models\Speaker;
use App\Models\Track;
use Illuminate\Contracts\View\View;

/**
 * Public pages whose content comes from the database (edited in /admin).
 * The other pages are plain views (see routes/web.php).
 */
class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'slides' => Slide::query()->published()->get(),
            'tracks' => Track::query()->published()->get(),
            'timelineDates' => ImportantDate::query()->ordered()->where('in_timeline', true)->get(),
        ]);
    }

    public function tracks(): View
    {
        return view('pages.tracks', ['tracks' => Track::query()->published()->get()]);
    }

    public function importantDates(): View
    {
        $dates = ImportantDate::query()->ordered()->get();

        return view('pages.important-dates', [
            'dates' => $dates,
            'timelineDates' => $dates->where('in_timeline', true)->values(),
        ]);
    }

    public function committees(): View
    {
        $members = CommitteeMember::query()->published()->get()->groupBy('committee');

        return view('pages.committees', [
            'chairs' => $members->get('chair', collect()),
            'members' => $members,
        ]);
    }

    public function program(): View
    {
        return view('pages.program', [
            'days' => ProgramItem::query()->orderBy('day')->orderBy('starts_at')->get()
                ->groupBy(fn (ProgramItem $item) => $item->day->format('Y-m-d')),
            'speakers' => Speaker::query()->published()->get(),
        ]);
    }
}
