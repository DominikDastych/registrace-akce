<?php

namespace App\Models;

use Database\Factories\RegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Registrace návštěvníka na konkrétní akci.
 *
 * Sloupce: event_id (na jakou akci), name, email, registered_at (kdy se registroval).
 */
#[Fillable(['event_id', 'name', 'email', 'registered_at'])]
class Registration extends Model
{
    /** @use HasFactory<RegistrationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime', // Carbon objekt, aby šel formátovat
        ];
    }

    /** Registrace patří k jedné akci (N:1). */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
