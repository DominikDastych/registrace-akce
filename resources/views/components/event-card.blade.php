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
    // Kam vede kliknutí na kartu – výchozí je veřejný detail akce.
    $url = $href ?? route('catalog.show', $event);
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
            {{-- Třída card-link roztáhne odkaz přes celou kartu (klikací je celá karta) --}}
            <a href="{{ $url }}" class="card-link">{{ $event->title }}</a>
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
        {{-- Tlačítko vede rovnou na formulář (#registrace) v detailu akce --}}
        @if ($remaining > 0)
            <a href="{{ $url }}#registrace" class="btn btn-small event-card__cta">Registrovat se</a>
        @endif
    </div>
</article>
