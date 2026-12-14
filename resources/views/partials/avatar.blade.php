@if ($person->photoUrl())
<div class="avatar avatar-photo"><img src="{{ $person->photoUrl() }}" alt="{{ $person->name }}" loading="lazy"></div>
@else
<div class="avatar">{{ $person->initials() }}</div>
@endif
