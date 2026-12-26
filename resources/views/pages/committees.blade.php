@extends('layouts.app')

@section('title', 'Committees')

@section('content')
@include('partials.page-hero', ['title' => 'Committees', 'subtitle' => 'The people organizing '.$conference->short_name.'.'])
<section class="section">
  <div class="container">
    @if ($conference->committees_notice)
    <div class="notice reveal" style="margin-bottom:2.5rem">ℹ️ {{ $conference->committees_notice }}</div>
    @endif

    @if ($chairs->isNotEmpty())
    <div class="section-head reveal"><span class="kicker">General chair</span><h2>Conference Chair</h2></div>
    @foreach ($chairs as $person)
    <div class="card chair-card person reveal" style="margin-bottom:{{ $loop->last ? '4rem' : '1.5rem' }}">
      @include('partials.avatar')
      <div><h4>{{ $person->name }}</h4>@if ($person->role)<div class="role">{{ $person->role }}</div>@endif @if ($person->affiliation)<div class="affil">{{ $person->affiliation }}</div>@endif @if ($person->country)<span class="country">{{ $person->country }}</span>@endif</div>
    </div>
    @endforeach
    @endif

    @foreach ([['senior', 'Steering', 'Senior Committee', 'grid-3'], ['junior', 'Organizing', 'Junior Committee', 'grid-4'], ['scientific', 'Review', 'Scientific Committee', 'grid-4']] as [$key, $kicker, $heading, $grid])
    <div class="section-head reveal" id="{{ $key }}" style="scroll-margin-top:calc(var(--header-h) + 1rem)"><span class="kicker">{{ $kicker }}</span><h2>{{ $heading }}</h2>
      @if (($members[$key] ?? collect())->isEmpty())<p class="lead">The list of {{ strtolower($heading) }} members will be published soon.</p>@endif
    </div>
    @if (($members[$key] ?? collect())->isNotEmpty())
    <div class="grid {{ $grid }}" style="margin-bottom:4rem">
      @foreach ($members[$key] as $person)
      <div class="card person reveal">@include('partials.avatar')<h4>{{ $person->name }}</h4>@if ($person->role)<div class="role">{{ $person->role }}</div>@endif @if ($person->affiliation)<div class="affil">{{ $person->affiliation }}</div>@endif @if ($person->country)<span class="country">{{ $person->country }}</span>@endif</div>
      @endforeach
    </div>
    @endif
    @endforeach
  </div>
</section>
@endsection
