<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrace tabulky registrací návštěvníků.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            // Cizí klíč na events.id; při smazání akce se smažou i její registrace.
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->timestamp('registered_at')->useCurrent(); // čas registrace (výchozí = teď)
            $table->timestamps();

            // Stejný e-mail se nesmí na jednu akci registrovat dvakrát (pojistka i na úrovni DB).
            $table->unique(['event_id', 'email']);
        });
    }

    /** Vrácení migrace. */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
