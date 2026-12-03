<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Akce (událost), na kterou se mohou návštěvníci registrovat.
 *
 * Sloupce: title (název), location (místo), starts_at (začátek),
 * capacity (max. počet účastníků), published (zda je akce zveřejněná).
 */
// Fillable = sloupce, které smíme hromadně vyplnit přes Event::create([...]) / $event->update([...]).
#[Fillable(['title', 'location', 'starts_at', 'capacity', 'published'])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory; // umožní Event::factory() v testech a seederech

    /**
     * Přetypování sloupců – z DB přijdou řetězce, my chceme správné typy.
     * starts_at bude objekt Carbon (umí ->format(), ->isFuture() apod.).
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'published' => 'boolean',
        ];
    }

    /** Jedna akce má mnoho registrací (1:N). */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Scope pro veřejný seznam: jen publikované akce, které ještě nezačaly.
     * Použití: Event::public()->get()
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('published', true)->where('starts_at', '>', now());
    }

    /**
     * Filtr podle měsíce. Očekává hodnotu z <input type="month">, tj. "RRRR-MM".
     * Neplatnou nebo prázdnou hodnotu ignoruje (vrátí dotaz beze změny).
     */
    public function scopeInMonth(Builder $query, ?string $month): Builder
    {
        if (! $month || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return $query;
        }

        // První den měsíce 00:00 až poslední den měsíce 23:59:59.
        $start = Carbon::createFromFormat('Y-m-d H:i:s', $month.'-01 00:00:00');

        return $query->whereBetween('starts_at', [$start, $start->copy()->endOfMonth()]);
    }

    /** Filtr podle místa konání (přesná shoda); prázdná hodnota = bez filtru. */
    public function scopeAtLocation(Builder $query, ?string $location): Builder
    {
        return $location ? $query->where('location', $location) : $query;
    }

    /** Je akce vidět veřejně? (publikovaná a v budoucnu) */
    public function isPublic(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    /**
     * Počet registrací. Pokud byl načten přes withCount('registrations'),
     * použije se hotové číslo (bez dalšího SQL dotazu), jinak se dopočítá.
     */
    public function registeredCount(): int
    {
        return $this->registrations_count ?? $this->registrations()->count();
    }

    /** Kolik míst ještě zbývá (nikdy méně než 0). */
    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registeredCount());
    }

    /** Je akce plně obsazená? Pak je registrace uzavřena. */
    public function isFull(): bool
    {
        return $this->remainingCapacity() === 0;
    }
}
