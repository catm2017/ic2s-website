<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@hasSection('title')@yield('title') | {{ $conference->short_name }} @else {{ $conference->short_name }} | International Conference · {{ $conference->city }}, {{ $conference->dateRange() }} @endif</title>
  <meta name="description" content="@yield('description', config('ic2s.description'))">
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ \App\Support\VersionedAsset::url('assets/css/style.css') }}">
</head>
<body data-page="{{ Route::currentRouteName() }}">
<a class="skip-link" href="#main">Skip to content</a>
@include('partials.header')
<main id="main">
@yield('content')
</main>
@include('partials.footer')
</body>
</html>
