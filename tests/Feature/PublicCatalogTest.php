<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy veřejného katalogu – zejména že neveřejné akce nejsou vidět. */
class PublicCatalogTest extends TestCase
{
    use RefreshDatabase; // každý test běží nad čistou databází (v paměti)

    public function test_catalog_shows_only_published_future_events(): void
    {
        $visible = Event::factory()->create(['title' => 'Viditelná akce']);
        Event::factory()->unpublished()->create(['title' => 'Neveřejná akce']);
        Event::factory()->past()->create(['title' => 'Minulá akce']);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee($visible->title)
            ->assertDontSee('Neveřejná akce')
            ->assertDontSee('Minulá akce');
    }

    /** Povinný test: neveřejná akce nemá veřejný detail. */
    public function test_unpublished_event_detail_is_not_accessible(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('catalog.show', $event))->assertNotFound();
    }

    public function test_past_event_detail_is_not_accessible(): void
    {
        $event = Event::factory()->past()->create();

        $this->get(route('catalog.show', $event))->assertNotFound();
    }

    public function test_cannot_register_to_unpublished_event(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novák',
            'email' => 'jan@example.com',
        ])->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_catalog_can_be_filtered_by_month_and_location(): void
    {
        // Zafixujeme „dnešek“, aby test nezávisel na skutečném datu.
        $this->travelTo('2026-12-01 10:00:00');

        Event::factory()->create(['title' => 'Brno leden', 'location' => 'Brno', 'starts_at' => '2027-01-15 18:00']);
        Event::factory()->create(['title' => 'Praha leden', 'location' => 'Praha', 'starts_at' => '2027-01-20 18:00']);
        Event::factory()->create(['title' => 'Brno únor', 'location' => 'Brno', 'starts_at' => '2027-02-10 18:00']);

        $this->get(route('catalog.index', ['month' => '2027-01']))
            ->assertSee('Brno leden')->assertSee('Praha leden')->assertDontSee('Brno únor');

        $this->get(route('catalog.index', ['location' => 'Brno']))
            ->assertSee('Brno leden')->assertSee('Brno únor')->assertDontSee('Praha leden');

        $this->get(route('catalog.index', ['month' => '2027-01', 'location' => 'Brno']))
            ->assertSee('Brno leden')->assertDontSee('Praha leden')->assertDontSee('Brno únor');
    }

    /** Karta akce v katalogu vede rovnou na registrační formulář. */
    public function test_event_card_links_to_registration_form(): void
    {
        $event = Event::factory()->create();

        $this->get(route('catalog.index'))
            ->assertSee(route('catalog.show', $event).'#registrace', false)
            ->assertSee('Registrovat se');
    }
}
