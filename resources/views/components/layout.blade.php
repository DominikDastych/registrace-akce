@props(['title' => null])
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' – ' : '' }}{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('catalog.index') }}" class="brand">{{ config('app.name') }}</a>
            <nav class="nav">
                <a href="{{ route('catalog.index') }}" @class(['active' => request()->routeIs('catalog.*')])>Katalog akcí</a>
                <a href="{{ route('events.index') }}" @class(['active' => request()->routeIs('events.*')])>Správa akcí</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
