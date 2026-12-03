<?php

namespace Tests\Unit;

use App\Models\Event;
use PHPUnit\Framework\TestCase;

/** Unit test výpočtu zbývající kapacity (bez databáze). */
class EventCapacityTest extends TestCase
{
    public function test_remaining_capacity_and_full_state(): void
    {
        $event = new Event(['capacity' => 3]);

        // registrations_count simuluje výsledek withCount('registrations').
        $event->setAttribute('registrations_count', 1);
        $this->assertSame(2, $event->remainingCapacity());
        $this->assertFalse($event->isFull());

        $event->setAttribute('registrations_count', 3);
        $this->assertSame(0, $event->remainingCapacity());
        $this->assertTrue($event->isFull());

        // Ani při přeplnění nevrátí záporné číslo.
        $event->setAttribute('registrations_count', 5);
        $this->assertSame(0, $event->remainingCapacity());
    }
}
