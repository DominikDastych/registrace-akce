<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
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

    public function unpublished(): static
    {
        return $this->state(fn () => ['published' => false]);
    }

    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => fake()->dateTimeBetween('-3 months', '-1 day')]);
    }

    public function capacity(int $capacity): static
    {
        return $this->state(fn () => ['capacity' => $capacity]);
    }
}
