<x-layout title="Nová akce">
    <h1>Nová akce</h1>
    <form method="POST" action="{{ route('events.store') }}" class="panel form" novalidate>
        @csrf
        @include('events._form')
        <button type="submit" class="btn">Uložit</button>
        <a href="{{ route('events.index') }}" class="btn btn-secondary">Zrušit</a>
    </form>
</x-layout>
