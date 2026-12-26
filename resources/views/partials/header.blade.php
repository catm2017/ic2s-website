<div class="topbar">
  <div class="container">
    <div>
      <span>📅 {{ $conference->dateRange() }}</span>
      <span>📍 {{ $conference->venue }}, {{ $conference->country }}</span>
    </div>
    @if ($conference->topbar_text)<div><a href="{{ route('call-for-papers') }}">{{ $conference->topbar_text }}</a></div>@endif
  </div>
</div>
<header class="site-header">
  <div class="flag-ribbon" aria-hidden="true"></div>
  <div class="container">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $conference->short_name }} home">
      <img src="{{ asset('assets/img/logo-ic2s.svg') }}" alt="">
      <span class="brand-text"><strong>{{ $conference->short_name }}</strong><small>Rabat · Morocco &amp; Senegal</small></span>
    </a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="main-nav"><span></span></button>
    <nav class="main-nav" id="main-nav" aria-label="Main">
      <ul>
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('tracks') }}" class="{{ request()->routeIs('tracks') ? 'active' : '' }}">Research Tracks</a></li>
        <li class="has-sub"><a href="{{ route('call-for-papers') }}" class="{{ request()->routeIs('call-for-papers') ? 'active' : '' }}">Authors</a>
          <ul class="sub-menu">
            <li><a href="{{ route('call-for-papers') }}" class="{{ request()->routeIs('call-for-papers') ? 'active' : '' }}">Call for Papers</a></li>
            <li><a href="{{ route('call-for-papers') }}#guidelines">Author Guidelines</a></li>
            <li><a href="{{ route('important-dates') }}" class="{{ request()->routeIs('important-dates') ? 'active' : '' }}">Important Dates</a></li>
          </ul>
        </li>
        <li class="has-sub"><a href="{{ route('committees') }}" class="{{ request()->routeIs('committees') ? 'active' : '' }}">Committees</a>
          <ul class="sub-menu">
            <li><a href="{{ route('committees') }}#senior">Senior Committee</a></li>
            <li><a href="{{ route('committees') }}#junior">Junior Committee</a></li>
          </ul>
        </li>
        <li><a href="{{ route('program') }}" class="{{ request()->routeIs('program') ? 'active' : '' }}">Program</a></li>
        <li><a href="{{ route('registration') }}" class="{{ request()->routeIs('registration') ? 'active' : '' }}">Registration</a></li>
        <li><a href="{{ route('venue') }}" class="{{ request()->routeIs('venue') ? 'active' : '' }}">Venue</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        <li><a class="btn btn-primary" href="{{ $conference->submission_url ?: route('call-for-papers').'#submit' }}">Submit a Paper</a></li>
      </ul>
    </nav>
  </div>
</header>
