{{--
  Error pages shown to the public (404, 500, 503...). Standalone on purpose:
  no database query and no shared partial, so the page still renders when
  the error comes from the database itself. Technical details are never
  shown here; they go to storage/logs/laravel.log (APP_DEBUG=false in prod).
--}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>@yield('title') | IC2S</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <style>
    .error-page { min-height: 100vh; display: flex; flex-direction: column; background: var(--sand, #f6efe3); }
    .error-top { background: #fff; border-bottom: 1px solid var(--line, #e5e7eb); }
    .error-top .container { display: flex; align-items: center; height: 76px; }
    .error-main { flex: 1; display: grid; place-items: center; padding: 4rem 1.25rem; }
    .error-card { max-width: 620px; text-align: center; }
    .error-code { font-family: var(--font-head, Georgia, serif); font-size: clamp(4.5rem, 14vw, 8rem); line-height: 1; font-weight: 700; color: var(--navy-900, #0a1f3c); margin: 0; }
    .error-code span { color: var(--green, #00853f); }
    .error-card h1 { font-size: 1.6rem; margin: 1rem 0 .75rem; color: var(--navy-900, #0a1f3c); }
    .error-card p { color: var(--muted, #5b6472); margin: 0 auto 2rem; }
    .error-actions { display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
    .error-foot { text-align: center; padding: 1.25rem; font-size: .85rem; color: var(--muted, #5b6472); }
  </style>
</head>
<body class="error-page">
  <div class="error-top">
    <div class="flag-ribbon" aria-hidden="true"></div>
    <div class="container">
      <a class="brand" href="{{ url('/') }}" aria-label="IC2S home" style="flex-direction:row;align-items:center;gap:.75rem">
        <img src="{{ asset('assets/img/logo-ic2s.svg') }}" alt="">
        <span class="brand-text"><strong>IC2S</strong><small>Rabat · Morocco &amp; Senegal</small></span>
      </a>
    </div>
  </div>
  <main class="error-main">
    <div class="error-card">
      <p class="error-code">@yield('code')</p>
      <h1>@yield('heading')</h1>
      <p>@yield('message')</p>
      <div class="error-actions">
        @section('actions')
        <a class="btn btn-primary" href="{{ url('/') }}">Back to the home page</a>
        <a class="btn btn-outline-dark" href="{{ url('/contact') }}">Contact the organizers</a>
        @show
      </div>
    </div>
  </main>
  <div class="error-foot">© IC2S · Organized by SUPMTI Rabat (Morocco) and EPT (Senegal)</div>
</body>
</html>
