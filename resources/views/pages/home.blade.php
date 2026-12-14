@extends('layouts.app')

@section('content')
<!-- ===== Hero slider (soft crossfade). Local photo first, online fallback second. ===== -->
<section class="hero" aria-label="IC2S 2027 in Rabat">
  <div class="hero-slides" data-slider data-interval="7000">
    @foreach ($slides as $slide)
    <div class="hero-slide" data-caption="{{ $slide->caption }}" style="background-image:{!! $slide->background() !!}"></div>
    @endforeach
  </div>
  <div class="container hero-content">
    @if ($conference->edition_label)<span class="hero-eyebrow">{{ $conference->edition_label }}</span>@endif
    <h1>{{ \Illuminate\Support\Str::beforeLast($conference->short_name, ' ') }} <span class="accent">{{ \Illuminate\Support\Str::afterLast($conference->short_name, ' ') }}</span></h1>
    <p class="hero-sub">{{ $conference->tagline }}</p>
    <div class="hero-meta">
      <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>{{ $conference->dateRange() }}</span>
      <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>{{ $conference->venue }}, {{ $conference->country }}</span>
    </div>
    <div class="hero-actions">
      <a class="btn btn-gold" href="{{ route('call-for-papers') }}">Call for Papers</a>
      <a class="btn btn-outline" href="{{ route('important-dates') }}">Important Dates</a>
    </div>
  </div>
  <div class="hero-dots" aria-label="Slides"></div>
  <div class="hero-caption" aria-live="polite"></div>
</section>

<!-- ===== Countdown ===== -->
<div class="container countdown-wrap">
  <div class="countdown" data-countdown="{{ $conference->opensAtIso() }}">
    <div class="countdown-label"><strong>Conference opens in</strong><small>{{ $conference->starts_on->format('l j F Y') }} · {{ $conference->city }}</small></div>
    <div class="countdown-item"><b data-cd="days">0</b><span>Days</span></div>
    <div class="countdown-item"><b data-cd="hours">00</b><span>Hours</span></div>
    <div class="countdown-item"><b data-cd="minutes">00</b><span>Minutes</span></div>
    <div class="countdown-item"><b data-cd="seconds">00</b><span>Seconds</span></div>
  </div>
</div>

<!-- ===== About ===== -->
<section class="section" id="about">
  <div class="container split">
    <div class="reveal">
      <span class="kicker">About the conference</span>
      <h2>Where Moroccan and Senegalese research meet</h2>
      <p class="lead">IC2S gives researchers and doctoral students a forum to present their work, discuss research methods and findings with peers, and receive feedback on ongoing research.</p>
      <ul class="check-list">
        <li><strong>Scientific exchange</strong> — discuss methods and results with peers and get feedback on ongoing work.</li>
        <li><strong>Academic audience</strong> — researchers, faculty members and doctoral students working in computing.</li>
        <li><strong>Morocco and Senegal</strong> — bringing the two academic communities together and opening opportunities for joint research.</li>
      </ul>
      <a class="btn btn-outline-dark" href="{{ route('about') }}">Learn more</a>
    </div>
    <div class="about-visual reveal" style="background-image:url('{{ asset('assets/img/slider/rabat-02.jpg') }}'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Kasbah_des_Oudaias_P1060356.JPG?width=1200')">
      <div class="badge"><b>{{ $conference->dayCount() }} {{ \Illuminate\Support\Str::plural('day', $conference->dayCount()) }}</b><small>of talks &amp; exchanges in {{ $conference->city }}</small></div>
    </div>
  </div>
</section>

<!-- ===== Research tracks ===== -->
<section class="section section-soft" id="tracks">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Research tracks</span>
      <h2>{{ ['No', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten'][$tracks->count()] ?? $tracks->count() }} {{ \Illuminate\Support\Str::plural('track', $tracks->count()) }}, one community</h2>
      <p class="lead">Original contributions are welcome in the following research tracks.</p>
    </div>
    <div class="grid grid-3">
      @foreach ($tracks as $track)
      <article class="card track-card {{ $track->cardClass() }} reveal">
        <div class="card-icon icon-{{ $track->color }}">@include('partials.track-icon', ['icon' => $track->icon])</div>
        <h3><a href="{{ route('tracks') }}#{{ $track->slug }}" style="color:inherit">{{ $track->title }}</a></h3>
        @if ($track->summary)<p>{{ $track->summary }}</p>@endif
        @if ($track->example)<div class="example">Example: {{ $track->example }}</div>@endif
      </article>
      @endforeach
    </div>
    <p style="text-align:center;margin-top:2.5rem"><a class="btn btn-outline-dark" href="{{ route('tracks') }}">See all track details</a></p>
  </div>
</section>

<!-- ===== Important dates ===== -->
<section class="section section-dark" id="dates">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Important dates</span>
      <h2>Mark your calendar</h2>
      <p class="lead">Submission deadlines will be announced with the Call for Papers.</p>
    </div>
    @include('partials.timeline')
  </div>
</section>

<!-- ===== Format ===== -->
<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Conference format</span>
      <h2>An in-person conference in Rabat</h2>
    </div>
    <div class="grid grid-3">
      <div class="feature reveal"><div class="card-icon icon-navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/></svg></div><div><h3>On-site presentations</h3><p>Presentations are planned in person at SUPMTI Rabat.</p></div></div>
      <div class="feature reveal"><div class="card-icon icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div><h3>Remote participation</h3><p>The committee may allow a remote presentation in documented exceptional circumstances.</p></div></div>
      <div class="feature reveal"><div class="card-icon icon-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></div><div><h3>Sessions by track</h3><p>Papers are grouped by research track, with time for questions after each talk.</p></div></div>
    </div>
  </div>
</section>

<!-- ===== Organizers ===== -->
<section class="section section-sand" id="organizers">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Organizers</span>
      <h2>Co-organized by</h2>
    </div>
    <div class="partners reveal">
      @include('partials.partners')
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2>Share your research at IC2S 2027</h2>
        <p>The Call for Papers and the submission platform will open soon.</p>
      </div>
      <a class="btn btn-gold" href="{{ route('call-for-papers') }}">Read the Call for Papers</a>
    </div>
  </div>
</section>
@endsection
