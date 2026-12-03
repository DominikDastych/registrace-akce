<x-layout title="Upravit akci">
    <h1>Upravit akci</h1>
    <form method="POST" action="{{ route('events.update', $event) }}" class="panel form" novalidate>
        @csrf
        @method('PUT')
        @include('events._form')
        <button type="submit" class="btn">Uložit změny</button>
        <a href="{{ route('events.show', $event) }}" class="btn btn-secondary">Zrušit</a>
    </form>
</x-layout>
