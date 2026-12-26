@foreach (\App\Models\Partner::query()->published()->get() as $partner)
      <div class="partner">
        @if ($partner->logoUrl())<img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }} logo">@else<span class="partner-mark" aria-hidden="true">{{ \Illuminate\Support\Str::before($partner->name, ' ') }}</span>@endif
        <div>
          <strong>@if ($partner->url)<a href="{{ $partner->url }}" rel="noopener">{{ $partner->name }}</a>@else{{ $partner->name }}@endif</strong>
          @if ($partner->subtitle)<small>{{ $partner->subtitle }}</small>@endif
        </div>
      </div>
@endforeach
