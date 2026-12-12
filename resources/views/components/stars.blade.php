@props(['average', 'count' => null])
{{-- An average as stars, with the number beside it for everyone. --}}
@if ($average)
    <span {{ $attributes->class('stars') }}>
        <span class="stars__row" aria-hidden="true" style="--fill: {{ $average / 5 * 100 }}%">★★★★★</span>
        <strong>{{ number_format($average, 1) }}</strong><span class="visually-hidden"> out of 5</span>
        @if ($count !== null)
            <span class="muted">{{ $count }} {{ Str::plural('rating', $count) }}</span>
        @endif
    </span>
@else
    <span {{ $attributes->class('muted') }}>Not rated yet</span>
@endif
