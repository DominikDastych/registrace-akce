<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy registrací: úspěch, platný e-mail, duplicita a kapacita. */
class RegistrationTest extends TestCase
{
    use RefreshDatabase; // každý test běží nad čistou databází (v paměti)

    public function test_visitor_can_register_from_event_detail(): void
    {
        $event = Event::factory()->capacity(5)->create();

        $this->get(route('catalog.show', $event))->assertOk()->assertSee("Zbývá míst")->assertSee("id=\"registrace\"", false);

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertRedirect(route('catalog.show', $event))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('registrations', ['event_id' => $event->id, 'email' => 'jan@example.com']);
        $this->assertSame(4, $event->fresh()->remainingCapacity());
    }

    public function test_email_must_be_valid(): void
    {
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event), ['name' => 'Jan', 'email' => 'neplatny-email'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 0);
    }

    /** Povinný test: duplicitní e-mail (i s jinou velikostí písmen) je odmítnut. */
    public function test_same_email_cannot_register_twice_for_one_event(): void
    {
        $event = Event::factory()->create();
        Registration::factory()->for($event)->create(['email' => 'jan@example.com']);

        $this->post(route('registrations.store', $event), ['name' => 'Jan', 'email' => 'JAN@example.com'])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_same_email_can_register_for_different_events(): void
    {
        $first = Event::factory()->create();
        $second = Event::factory()->create();
        Registration::factory()->for($first)->create(['email' => 'jan@example.com']);

        $this->post(route('registrations.store', $second), ['name' => 'Jan', 'email' => 'jan@example.com'])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, $second->registrations()->count());
    }

    /** Povinný test: při plné kapacitě se formulář nezobrazí a registrace se nevytvoří. */
    public function test_registration_is_closed_when_capacity_is_full(): void
    {
        $event = Event::factory()->capacity(2)->create();
        Registration::factory()->count(2)->for($event)->create();

        $this->get(route('catalog.show', $event))
            ->assertOk()
            ->assertSee('registrace je uzavřena')
            ->assertDontSee('Zaregistrovat se');

        $this->post(route('registrations.store', $event), ['name' => 'Pozdní', 'email' => 'pozde@example.com'])
            ->assertSessionHasErrors('capacity');

        $this->assertSame(2, $event->registrations()->count());
    }
}
