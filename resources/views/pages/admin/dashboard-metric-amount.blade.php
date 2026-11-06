@php
    $absolute = abs($value);
    $short = ($value < 0 ? '−' : '').($absolute >= 1000000000
        ? number_format($absolute / 1000000000, 1, ',', '.').' M'
        : ($absolute >= 1000000
            ? number_format($absolute / 1000000, 1, ',', '.').' jt'
            : ($absolute >= 1000
                ? number_format($absolute / 1000, 1, ',', '.').' rb'
                : number_format($absolute, 0, ',', '.'))));
@endphp
<p class="ov-metric-value" aria-label="{{ $money($value) }}" title="{{ $money($value) }}">
    <span class="ov-metric-full">{{ $money($value) }}</span>
    <span class="ov-metric-short" aria-hidden="true">Rp {{ $short }}</span>
</p>
