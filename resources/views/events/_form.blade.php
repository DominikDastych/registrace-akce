{{-- Sdílená pole formuláře akce – vkládá se do create i edit přes @include.
     old('pole', výchozí) = po chybě validace zachová, co uživatel napsal. --}}
<div class="field">
    <label for="title">Název *</label>
    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required>
    @error('title') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="location">Místo *</label>
    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" required>
    @error('location') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="starts_at">Začátek *</label>
    <input type="datetime-local" id="starts_at" name="starts_at"
           value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required>
    @error('starts_at') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field">
    <label for="capacity">Kapacita *</label>
    <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $event->capacity) }}" required>
    @error('capacity') <p class="error">{{ $message }}</p> @enderror
</div>
<div class="field field-check">
    <input type="checkbox" id="published" name="published" value="1" @checked(old('published', $event->published))>
    <label for="published">Publikovat</label>
</div>
