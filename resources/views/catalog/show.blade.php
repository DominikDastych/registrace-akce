{{-- Veřejný detail akce s registračním formulářem (CatalogController@show) --}}
<x-layout :title="$event->title">
    <p><a href="{{ route('catalog.index') }}">&larr; Zpět na katalog</a></p>

    <div class="detail">
        <section>
            <h1>{{ $event->title }}</h1>
            <dl class="facts">
                <dt>Místo</dt><dd>{{ $event->location }}</dd>
                <dt>Začátek</dt><dd>{{ $event->starts_at->format('j. n. Y H:i') }}</dd>
                <dt>Kapacita</dt><dd>{{ $event->capacity }}</dd>
                <dt>Zbývá míst</dt><dd><strong>{{ $event->remainingCapacity() }}</strong></dd>
            </dl>
        </section>

        {{-- id="registrace" – sem vede tlačítko „Registrovat se“ z karty v katalogu --}}
        <section class="panel" id="registrace">
            <h2>Registrace</h2>

            {{-- Plná kapacita → formulář se nezobrazí, registrace je uzavřena --}}
            @if ($event->isFull())
                <div class="alert alert-error">Kapacita akce je naplněna, registrace je uzavřena.</div>
            @else
                {{-- Chyba, když se místa zaplnila mezi načtením stránky a odesláním --}}
                @error('capacity')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('registrations.store', $event) }}" novalidate>
                    @csrf {{-- ochranný token proti CSRF útokům, Laravel ho vyžaduje u POST --}}
                    <div class="field">
                        <label for="name">Jméno</label>
                        {{-- autofocus = kurzor je hned v poli Jméno, lze rovnou psát --}}
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn">Zaregistrovat se</button>
                </form>
            @endif
        </section>
    </div>
</x-layout>
