<x-layout :title="$event->title">
    <p><a href="{{ route('events.index') }}">&larr; Zpět na správu akcí</a></p>

    <div class="page-head">
        <h1>{{ $event->title }}</h1>
        <div class="actions">
            @if ($event->isPublic())
                <a href="{{ route('catalog.show', $event) }}" class="btn btn-secondary">Veřejná stránka</a>
            @endif
            <a href="{{ route('events.edit', $event) }}" class="btn">Upravit</a>
            <form method="POST" action="{{ route('events.destroy', $event) }}"
                  onsubmit="return confirm('Opravdu smazat tuto akci včetně registrací?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Smazat</button>
            </form>
        </div>
    </div>

    <dl class="facts">
        <dt>Místo</dt><dd>{{ $event->location }}</dd>
        <dt>Začátek</dt><dd>{{ $event->starts_at->format('j. n. Y H:i') }}</dd>
        <dt>Kapacita</dt><dd>{{ $event->capacity }}</dd>
        <dt>Zbývá míst</dt><dd>{{ $event->remainingCapacity() }}</dd>
        <dt>Publikováno</dt><dd>{{ $event->published ? 'Ano' : 'Ne' }}</dd>
    </dl>

    <h2>Registrace ({{ $event->registrations_count }})</h2>
    @if ($event->registrations->isEmpty())
        <p class="empty">Zatím nikdo není zaregistrován.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Jméno</th><th>E-mail</th><th>Registrováno</th></tr></thead>
                <tbody>
                    @foreach ($event->registrations as $registration)
                        <tr>
                            <td>{{ $registration->name }}</td>
                            <td>{{ $registration->email }}</td>
                            <td>{{ $registration->registered_at->format('j. n. Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layout>
