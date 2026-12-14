<div class="timeline reveal"@isset($style) style="{{ $style }}"@endisset>
  @foreach ($timelineDates as $date)
  <div class="timeline-item"><div class="timeline-dot">{{ $loop->iteration }}</div><h4>{{ $date->short_title ?: $date->title }}</h4><div class="date">@if ($date->isTba())<span class="tba">To be announced</span>@else{{ $date->dateLabel() }}@endif</div></div>
  @endforeach
  <div class="timeline-item"><div class="timeline-dot">★</div><h4>Conference</h4><div class="date">{{ $conference->dateRange() }}</div></div>
</div>
