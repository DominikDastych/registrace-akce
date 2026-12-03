<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Továrna na testovací registrace.
 * Registration::factory()->for($event)->create() – registrace na konkrétní akci.
 *
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),           // když akci nezadáme, vytvoří se nová
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(), // unique() = bez duplicit
            'registered_at' => now(),
        ];
    }
}
