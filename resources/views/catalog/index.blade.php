<x-layout title="Katalog akcí">
    <h1>Nadcházející akce</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="filters">
        <div class="field">
            <label for="month">Měsíc</label>
            <input type="month" id="month" name="month" value="{{ $month }}">
        </div>
        <div class="field">
            <label for="location">Místo</label>
            <select id="location" name="location">
                <option value="">Všechna místa</option>
                @foreach ($locations as $loc)
                    <option value="{{ $loc }}" @selected($loc === $location)>{{ $loc }}</option>
                @endforeach
            </select>
        </div>
        <div class="filters__actions">
            <button type="submit" class="btn">Filtrovat</button>
            @if ($month || $location)
                <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Zrušit filtr</a>
            @endif
        </div>
    </form>

    @if ($events->isEmpty())
        <p class="empty">Žádné akce neodpovídají zadání.</p>
    @else
        <div class="card-grid">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
        {{ $events->links('pagination') }}
    @endif
</x-layout>
