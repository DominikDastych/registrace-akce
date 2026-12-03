<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

/** Veřejný katalog: zobrazuje pouze publikované budoucí akce. */
class CatalogController extends Controller
{
    /** GET / – seznam akcí s filtrem podle měsíce (?month=2027-01) a místa (?location=Brno). */
    public function index(Request $request)
    {
        $month = $request->query('month');
        $location = $request->query('location');

        $events = Event::public()          // jen publikované a budoucí
            ->inMonth($month)              // filtr měsíce (pokud je zadán)
            ->atLocation($location)        // filtr místa (pokud je zadán)
            ->withCount('registrations')   // počet registrací kvůli zbývající kapacitě
            ->orderBy('starts_at')         // nejbližší akce první
            ->paginate(12)
            ->withQueryString();           // stránkování zachová parametry filtru v URL

        // Seznam míst pro <select> ve filtru – jen z veřejných akcí, bez duplicit.
        $locations = Event::public()->distinct()->orderBy('location')->pluck('location');

        return view('catalog.index', compact('events', 'locations', 'month', 'location'));
    }

    /** GET /akce/{event} – detail akce s registračním formulářem. */
    public function show(Event $event)
    {
        // Nepublikovaná nebo proběhlá akce se veřejně „neexistuje“ → 404.
        abort_unless($event->isPublic(), 404);

        $event->loadCount('registrations');

        return view('catalog.show', compact('event'));
    }
}
