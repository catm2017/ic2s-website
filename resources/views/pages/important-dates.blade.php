@extends('layouts.app')

@section('title', 'Important Dates')

@section('content')
@include('partials.page-hero', ['title' => 'Important Dates', 'subtitle' => 'Key deadlines for authors and participants.'])
<section class="section">
  <div class="container">
    @include('partials.timeline', ['style' => 'margin-bottom:4rem'])
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Milestone</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          @foreach ($dates as $date)
          <tr><td>{{ $date->title }}</td><td>{{ $date->dateLabel() }}</td><td>@if ($date->status === 'pending')<span class="tba">pending</span>@else{{ $date->statusLabel() }}@endif</td></tr>
          @endforeach
          <tr><td><strong>Conference</strong></td><td><strong>{{ $conference->dateRange(true) }}</strong></td><td>Confirmed</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection
