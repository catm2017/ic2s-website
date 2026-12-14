@extends('layouts.app')

@section('title', 'Research Tracks')

@section('content')
@include('partials.page-hero', ['title' => 'Research Tracks', 'subtitle' => $tracks->pluck('title')->join(', ', ' and ').'.'])
<section class="section">
  <div class="container">
    @if ($conference->tracks_notice)
    <div class="notice reveal" style="margin-bottom:2.5rem">ℹ️ {{ $conference->tracks_notice }}</div>
    @endif
    <div class="grid grid-3">
      @foreach ($tracks as $track)
      <article class="card track-card {{ $track->cardClass() }} reveal" id="{{ $track->slug }}">
        <div class="card-icon icon-{{ $track->color }}">@include('partials.track-icon', ['icon' => $track->icon])</div>
        <h3>Track {{ $loop->iteration }} · {{ $track->title }}</h3>
        @if (! empty($track->topics))
        <ul>
          @foreach ($track->topics as $topic)
          <li>{{ $topic }}</li>
          @endforeach
        </ul>
        @endif
        @if ($track->example)<div class="example">Example contribution: {{ $track->example }}</div>@endif
      </article>
      @endforeach
    </div>
  </div>
</section>
<section class="section section-soft">
  <div class="container"><div class="cta-band reveal"><div><h2>Ready to contribute?</h2><p>Read the Call for Papers for formats and submission details.</p></div><a class="btn btn-gold" href="{{ route('call-for-papers') }}">Call for Papers</a></div></div>
</section>
@endsection
