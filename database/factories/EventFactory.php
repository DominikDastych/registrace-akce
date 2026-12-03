<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Továrna na testovací akce. Použití:
 *   Event::factory()->create();                  // publikovaná budoucí akce
 *   Event::factory()->unpublished()->create();   // nepublikovaná
 *   Event::factory()->past()->create();          // už proběhlá
 *   Event::factory()->capacity(2)->create();     // s danou kapacitou
 *
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /** Výchozí hodnoty – náhodná publikovaná akce v příštích 3 měsících. */
    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(3, true)),
            'location' => fake()->randomElement(['Praha', 'Brno', 'Ostrava', 'Olomouc', 'Plzeň']),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+3 months'),
            'capacity' => fake()->numberBetween(5, 50),
            'published' => true,
        ];
    }

    /** Stav: akce není zveřejněná. */
    public function unpublished(): static
    {
        return $this->state(fn () => ['published' => false]);
    }

    /** Stav: akce už proběhla (datum v minulosti). */
    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => fake()->dateTimeBetween('-3 months', '-1 day')]);
    }

    /** Stav: konkrétní kapacita (hodí se pro test plné akce). */
    public function capacity(int $capacity): static
    {
        return $this->state(fn () => ['capacity' => $capacity]);
    }
}
