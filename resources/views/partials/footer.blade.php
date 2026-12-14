<footer class="site-footer">
  <div class="flag-ribbon" aria-hidden="true"></div>
  <div class="container">
    <div class="footer-grid" style="padding-top:3rem">
      <div class="footer-brand">
        <img src="{{ asset('assets/img/logo-ic2s-white.svg') }}" alt="IC2S">
        <p>IC2S 2027 brings together researchers and doctoral students from Morocco, Senegal and beyond to share research in cybersecurity, artificial intelligence and web technologies.</p>
      </div>
      <div>
        <h4>Conference</h4>
        <ul>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('tracks') }}">Research Tracks</a></li>
          <li><a href="{{ route('committees') }}">Committees</a></li>
          <li><a href="{{ route('program') }}">Program</a></li>
          <li><a href="{{ route('past-events') }}">Past Events</a></li>
        </ul>
      </div>
      <div>
        <h4>Authors</h4>
        <ul>
          <li><a href="{{ route('call-for-papers') }}">Call for Papers</a></li>
          <li><a href="{{ route('call-for-papers') }}#guidelines">Author Guidelines</a></li>
          <li><a href="{{ route('important-dates') }}">Important Dates</a></li>
          <li><a href="{{ route('registration') }}">Registration</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li>{{ $conference->venue }}, {{ $conference->city }}, {{ $conference->country }}</li>
          <li>@if ($conference->contact_email)<a href="mailto:{{ $conference->contact_email }}">{{ $conference->contact_email }}</a>@else<span class="tba">To be announced</span>@endif</li>
          <li><a href="{{ route('venue') }}">Venue &amp; travel</a></li>
          <li><a href="{{ route('contact') }}">Contact form</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <span data-year>{{ $conference->starts_on->year }}</span> IC2S · Organized by SUPMTI Rabat (Morocco) and EPT (Senegal)</span>
    <span><a href="{{ route('credits') }}">Image credits</a></span>
  </div>
</footer>
<a class="back-to-top" href="#main" aria-label="Back to top">↑</a>
<script src="{{ asset('assets/js/main.js') }}"></script>
@stack('scripts')
