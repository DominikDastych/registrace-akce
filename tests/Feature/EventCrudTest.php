<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy správy akcí (CRUD) a validace formuláře. */
class EventCrudTest extends TestCase
{
    use RefreshDatabase; // každý test běží nad čistou databází (v paměti)

    public function test_event_pages_render(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('events.index'))->assertOk()->assertSee($event->title);
        $this->get(route('events.create'))->assertOk();
        $this->get(route('events.show', $event))->assertOk();
        $this->get(route('events.edit', $event))->assertOk();
    }

    public function test_event_can_be_created(): void
    {
        $this->post(route('events.store'), [
            'title' => 'Konference',
            'location' => 'Praha',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => 30,
            'published' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Konference', 'published' => true, 'capacity' => 30]);
    }

    public function test_title_location_and_capacity_are_validated(): void
    {
        $this->post(route('events.store'), [
            'title' => '',
            'location' => '',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => 0,
        ])->assertSessionHasErrors(['title', 'location', 'capacity']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_event_can_be_updated_and_deleted(): void
    {
        $event = Event::factory()->create();

        $this->put(route('events.update', $event), [
            'title' => 'Nový název',
            'location' => 'Brno',
            'starts_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'capacity' => 12,
        ])->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Nový název', 'published' => false]);

        $this->delete(route('events.destroy', $event))->assertRedirect(route('events.index'));
        $this->assertModelMissing($event);
    }
}
