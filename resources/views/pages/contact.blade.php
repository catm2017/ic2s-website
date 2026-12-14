@extends('layouts.app')

@section('title', 'Contact')

@section('content')
@include('partials.page-hero', ['title' => 'Contact', 'subtitle' => 'Reach the organizing committee.'])
<section class="section">
  <div class="container split" style="align-items:start">
    <div class="reveal">
      <span class="kicker">Get in touch</span>
      <h2>Contact the organizers</h2>
      <p class="lead">Questions about submissions, registration or travel? Write to us.</p>
      <ul class="check-list">
        <li>Email: @if ($conference->contact_email)<a href="mailto:{{ $conference->contact_email }}">{{ $conference->contact_email }}</a>@else<span class="tba">To be announced</span>@endif</li>
        <li>Venue: {{ $conference->venue }}, {{ $conference->city }}, {{ $conference->country }}</li>
        <li>Partner: École Polytechnique de Thiès, Senegal</li>
      </ul>
    </div>
    <form class="card reveal" action="{{ route('contact.send') }}" method="post">
      @csrf
      @if (session('status'))<p class="form-status">{{ session('status') }}</p>@endif
      @if ($errors->any())<ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
      <div class="form-grid">
        <div><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
        <div><label for="email">Email</label><input id="email" name="email" value="{{ old('email') }}" type="email" required></div>
        <div class="full"><label for="subject">Subject</label>
          <select id="subject" name="subject"><option>Paper submission</option><option>Registration</option><option>Travel &amp; visa</option><option>Other</option></select></div>
        <div class="full"><label for="message">Message</label><textarea id="message" name="message" required>{{ old('message') }}</textarea></div>
        <div class="full"><button class="btn btn-primary" type="submit">Send message</button></div>
      </div>
    </form>
  </div>
</section>
@endsection
