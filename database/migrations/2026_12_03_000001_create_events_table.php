<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migrace tabulky akcí. Spuštění: php artisan migrate
 */
return new class extends Migration
{
    /** Vytvoření tabulky. */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();                                      // primární klíč
            $table->string('title');                           // název akce
            $table->string('location');                        // místo konání
            $table->dateTime('starts_at')->index();            // začátek (index kvůli řazení a filtru)
            $table->unsignedInteger('capacity');               // max. počet účastníků
            $table->boolean('published')->default(false)->index(); // zveřejněno? (výchozí ne)
            $table->timestamps();                              // created_at, updated_at
        });
    }

    /** Vrácení migrace (php artisan migrate:rollback). */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
