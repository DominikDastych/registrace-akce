<x-layout title="Správa akcí">
    <div class="page-head">
        <h1>Správa akcí</h1>
        <a href="{{ route('events.create') }}" class="btn">+ Nová akce</a>
    </div>

    @if ($events->isEmpty())
        <p class="empty">Zatím žádné akce.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Název</th>
                        <th>Místo</th>
                        <th>Začátek</th>
                        <th>Obsazenost</th>
                        <th>Stav</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></td>
                            <td>{{ $event->location }}</td>
                            <td>{{ $event->starts_at->format('j. n. Y H:i') }}</td>
                            <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                            <td>
                                @if (! $event->published)
                                    <span class="badge">Nepublikováno</span>
                                @elseif ($event->starts_at->isPast())
                                    <span class="badge">Proběhlo</span>
                                @else
                                    <span class="badge badge-free">Veřejné</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('events.edit', $event) }}">Upravit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $events->links('pagination') }}
    @endif
</x-layout>
