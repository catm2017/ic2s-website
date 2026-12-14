@extends('layouts.app')

@section('title', 'Program')

@section('content')
@include('partials.page-hero', ['title' => 'Program', 'subtitle' => $conference->dayCount() === 2 ? 'Two days of sessions, keynotes and exchanges.' : 'Sessions, keynotes and exchanges.'])
<section class="section">
  <div class="container">
    @if ($conference->program_notice)
    <div class="notice reveal" style="margin-bottom:2.5rem">⏳ {{ $conference->program_notice }}</div>
    @endif
    @if ($days->isEmpty())
    <p class="lead">The program will be published soon.</p>
    @else
    <div class="grid grid-2">
      @foreach ($days as $day => $items)
      <div class="card reveal">
        <span class="kicker">Day {{ $loop->iteration }}</span><h3>{{ \Illuminate\Support\Carbon::parse($day)->format('l j F Y') }}</h3>
        <div class="table-wrap" style="margin-top:1rem"><table><tbody>
          @foreach ($items as $item)
          <tr><td>{{ $item->timeLabel() }}</td><td>{{ $item->title }}@if ($item->speaker) — {{ $item->speaker }}@endif @if ($item->room)<small> · {{ $item->room }}</small>@endif @if ($item->is_tba)<span class="tba">TBA</span>@endif</td></tr>
          @endforeach
        </tbody></table></div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>
<section class="section section-soft">
  <div class="container">
    <div class="section-head center reveal"><span class="kicker">Keynote speakers</span><h2>{{ $speakers->isEmpty() ? 'To be announced' : 'Invited speakers' }}</h2>@if ($speakers->isEmpty())<p class="lead">Keynote speakers will be announced soon.</p>@endif</div>
    <div class="grid grid-3">
      @forelse ($speakers as $person)
      <div class="card person reveal">@include('partials.avatar')<h4>{{ $person->name }}</h4>@if ($person->affiliation)<div class="affil">{{ $person->affiliation }}</div>@endif @if ($person->talk_title)<div class="role">“{{ $person->talk_title }}”</div>@endif</div>
      @empty
      @for ($i = 0; $i < 3; $i++)
      <div class="card person reveal"><div class="avatar">?</div><h4>Keynote speaker</h4><div class="affil">To be announced</div></div>
      @endfor
      @endforelse
    </div>
  </div>
</section>
@endsection
