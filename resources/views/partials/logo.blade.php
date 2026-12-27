{{-- Full IC2S logo (symbol + wordmark), without the country flags. $dark for green/dark backgrounds. --}}
@php($dark = $dark ?? false)
<span class="ic2s-logo {{ $dark ? 'ic2s-logo-dark' : '' }}">
  @include('partials.logo-symbol', ['dark' => $dark, 'bg' => $bg ?? null])
  <span class="ic2s-logo-text">
    <span class="ic2s-logo-word">IC<span class="ic2s-logo-two">2</span>S</span>
    <span class="ic2s-logo-name">International Conference<br>on Smart Systems</span>
  </span>
</span>
