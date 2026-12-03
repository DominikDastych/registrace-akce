@props(['event', 'href' => null])
@php
    $remaining = $event->remainingCapacity();
@endphp
<article {{ $attributes->class(['event-card', 'is-full' => $remaining === 0]) }}>
    <div class="event-card__date">
        <span class="event-card__day">{{ $event->starts_at->format('j.') }}</span>
        <span class="event-card__month">{{ $event->starts_at->translatedFormat('M Y') }}</span>
    </div>
    <div class="event-card__body">
        <h3 class="event-card__title">
            <a href="{{ $href ?? route('catalog.show', $event) }}">{{ $event->title }}</a>
        </h3>
        <p class="event-card__meta">
            <span>📍 {{ $event->location }}</span>
            <span>🕒 {{ $event->starts_at->format('j. n. Y H:i') }}</span>
        </p>
        <p class="event-card__capacity">
            @if ($remaining === 0)
                <span class="badge badge-full">Obsazeno</span>
            @else
                <span class="badge badge-free">Volná místa: {{ $remaining }} / {{ $event->capacity }}</span>
            @endif
        </p>
    </div>
</article>
