@extends('layouts.app')

@section('title', 'Important Dates')

@section('content')
@include('partials.page-hero', ['title' => 'Important Dates', 'subtitle' => 'Key deadlines for authors and participants.'])
<section class="section">
  <div class="container">
    <div class="timeline reveal" style="margin-bottom:4rem">
      <div class="timeline-item"><div class="timeline-dot">1</div><h4>Paper submission</h4><div class="date"><span class="tba">To be announced</span></div></div>
      <div class="timeline-item"><div class="timeline-dot">2</div><h4>Notification to authors</h4><div class="date"><span class="tba">To be announced</span></div></div>
      <div class="timeline-item"><div class="timeline-dot">3</div><h4>Final paper</h4><div class="date"><span class="tba">To be announced</span></div></div>
      <div class="timeline-item"><div class="timeline-dot">★</div><h4>Conference</h4><div class="date">3 – 4 May 2027</div></div>
    </div>
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Milestone</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <tr><td>Call for Papers release</td><td>To be announced</td><td><span class="tba">pending</span></td></tr>
          <tr><td>Paper submission deadline</td><td>To be announced</td><td><span class="tba">pending</span></td></tr>
          <tr><td>Notification of acceptance</td><td>To be announced</td><td><span class="tba">pending</span></td></tr>
          <tr><td>Final (camera-ready) paper</td><td>To be announced</td><td><span class="tba">pending</span></td></tr>
          <tr><td>Registration deadline</td><td>To be announced</td><td><span class="tba">pending</span></td></tr>
          <tr><td><strong>Conference</strong></td><td><strong>Monday 3 – Tuesday 4 May 2027</strong></td><td>Confirmed</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection
