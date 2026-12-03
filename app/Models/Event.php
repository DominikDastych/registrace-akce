<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'location', 'starts_at', 'capacity', 'published'])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Publikované akce, které teprve začnou. */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('published', true)->where('starts_at', '>', now());
    }

    /** Filtr podle měsíce ve tvaru RRRR-MM. */
    public function scopeInMonth(Builder $query, ?string $month): Builder
    {
        if (! $month || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return $query;
        }

        $start = \Illuminate\Support\Carbon::createFromFormat('Y-m-d H:i:s', $month.'-01 00:00:00');

        return $query->whereBetween('starts_at', [$start, $start->copy()->endOfMonth()]);
    }

    public function scopeAtLocation(Builder $query, ?string $location): Builder
    {
        return $location ? $query->where('location', $location) : $query;
    }

    public function isPublic(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    public function registeredCount(): int
    {
        return $this->registrations_count ?? $this->registrations()->count();
    }

    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registeredCount());
    }

    public function isFull(): bool
    {
        return $this->remainingCapacity() === 0;
    }
}
