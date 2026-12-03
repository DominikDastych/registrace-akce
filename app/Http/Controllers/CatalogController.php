<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

/** Veřejný katalog: pouze publikované budoucí akce. */
class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month');
        $location = $request->query('location');

        $events = Event::public()
            ->inMonth($month)
            ->atLocation($location)
            ->withCount('registrations')
            ->orderBy('starts_at')
            ->paginate(12)
            ->withQueryString();

        $locations = Event::public()->distinct()->orderBy('location')->pluck('location');

        return view('catalog.index', compact('events', 'locations', 'month', 'location'));
    }

    public function show(Event $event)
    {
        abort_unless($event->isPublic(), 404);

        $event->loadCount('registrations');

        return view('catalog.show', compact('event'));
    }
}
