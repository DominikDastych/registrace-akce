{{--
    Responzivní karta akce (anonymní Blade komponenta).
    Použití:  <x-event-card :event="$event" />
              <x-event-card :event="$event" href="/vlastni/odkaz" class="dalsi-trida" />

    Na širší obrazovce: datum vlevo, informace vpravo.
    Na mobilu (< 480 px) se karta zalomí pod sebe – viz public/css/app.css.
--}}
@props(['event', 'href' => null])
@php
    // Spočítáme jednou a použijeme níže (třída is-full + badge).
    $remaining = $event->remainingCapacity();
@endphp
{{-- $attributes->class() spojí naše třídy s třídami předanými zvenku --}}
<article {{ $attributes->class(['event-card', 'is-full' => $remaining === 0]) }}>
    {{-- Blok s datem: den + zkratka měsíce česky (translatedFormat) --}}
    <div class="event-card__date">
        <span class="event-card__day">{{ $event->starts_at->format('j.') }}</span>
        <span class="event-card__month">{{ $event->starts_at->translatedFormat('M Y') }}</span>
    </div>
    <div class="event-card__body">
        <h3 class="event-card__title">
            {{-- Výchozí odkaz vede na veřejný detail akce --}}
            <a href="{{ $href ?? route('catalog.show', $event) }}">{{ $event->title }}</a>
        </h3>
        <p class="event-card__meta">
            <span>📍 {{ $event->location }}</span>
            <span>🕒 {{ $event->starts_at->format('j. n. Y H:i') }}</span>
        </p>
        {{-- Zbývající kapacita, případně „Obsazeno“ --}}
        <p class="event-card__capacity">
            @if ($remaining === 0)
                <span class="badge badge-full">Obsazeno</span>
            @else
                <span class="badge badge-free">Volná místa: {{ $remaining }} / {{ $event->capacity }}</span>
            @endif
        </p>
    </div>
</article>
