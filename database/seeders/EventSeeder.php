<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

/** Naplní databázi ukázkovými akcemi a registracemi. */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Publikované budoucí akce s několika registracemi.
        Event::factory()->count(8)->create()->each(function (Event $event) {
            Registration::factory()
                ->count(fake()->numberBetween(0, min(4, $event->capacity)))
                ->for($event)
                ->create();
        });

        // Plně obsazená akce.
        $full = Event::factory()->capacity(3)->create(['title' => 'Vyprodaný workshop']);
        Registration::factory()->count(3)->for($full)->create();

        // Akce, které se ve veřejném seznamu nezobrazí.
        Event::factory()->count(2)->unpublished()->create();
        Event::factory()->count(2)->past()->create();
    }
}
