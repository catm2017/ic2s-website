{{--
  IC2S "nœuds" symbol (graphic charter): six circles in 2 columns x 3 rows.
  Linked: top right, middle left, bottom right. Free: top left and bottom
  left (red), middle right (yellow). $dark = version for a green/dark
  background; $bg = background colour, used for the thin gap around the
  free circles.
--}}
@php($dark = $dark ?? false)
@php($bg = $bg ?? ($dark ? '#006233' : '#ffffff'))
@php($link = $dark ? '#f7f5ef' : '#006233')
<svg class="logo-symbol" width="{{ $size ?? 39 }}" height="{{ round(($size ?? 39) * 208 / 140) }}" viewBox="0 0 140 208" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
  <g fill="{{ $link }}" stroke="{{ $link }}">
    <path d="M106 34 L34 104 L106 174" fill="none" stroke-width="50" stroke-linecap="round" stroke-linejoin="round"/>
    <circle cx="106" cy="34" r="32" stroke="none"/><circle cx="34" cy="104" r="32" stroke="none"/><circle cx="106" cy="174" r="32" stroke="none"/>
  </g>
  <g fill="{{ $bg }}"><circle cx="34" cy="34" r="37.5"/><circle cx="106" cy="104" r="37.5"/><circle cx="34" cy="174" r="37.5"/></g>
  <circle cx="34" cy="34" r="32" fill="#c1272d" @if ($dark) stroke="#f7f5ef" stroke-width="3" @endif/>
  <circle cx="34" cy="174" r="32" fill="#c1272d" @if ($dark) stroke="#f7f5ef" stroke-width="3" @endif/>
  <circle cx="106" cy="104" r="{{ $dark ? 32 : 30.5 }}" fill="#fdef42" @unless ($dark) stroke="#006233" stroke-width="3.5" @endunless/>
</svg>
