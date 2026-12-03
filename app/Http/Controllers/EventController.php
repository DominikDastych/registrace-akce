<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;

/**
 * Správa akcí (CRUD) – resource controller.
 * Routy vytváří Route::resource('events', ...) v routes/web.php:
 * index, create, store, show, edit, update, destroy.
 */
class EventController extends Controller
{
    /** GET /events – seznam všech akcí (i nepublikovaných a proběhlých). */
    public function index()
    {
        // withCount přidá ke každé akci sloupec registrations_count (počet registrací).
        $events = Event::withCount('registrations')->orderBy('starts_at', 'desc')->paginate(15);

        return view('events.index', compact('events'));
    }

    /** GET /events/create – prázdný formulář; výchozí kapacita 10. */
    public function create()
    {
        return view('events.create', ['event' => new Event(['capacity' => 10])]);
    }

    /**
     * POST /events – uložení nové akce.
     * EventRequest data zvaliduje ještě před spuštěním této metody;
     * při chybě uživatele vrátí zpět na formulář s chybovými hláškami.
     */
    public function store(EventRequest $request)
    {
        $event = Event::create($request->validated());

        return redirect()->route('events.show', $event)->with('status', 'Akce byla vytvořena.');
    }

    /** GET /events/{event} – detail akce včetně seznamu registrovaných. */
    public function show(Event $event) // route model binding: Laravel sám najde akci podle ID (jinak 404)
    {
        $event->load(['registrations' => fn ($q) => $q->orderBy('registered_at')])->loadCount('registrations');

        return view('events.show', compact('event'));
    }

    /** GET /events/{event}/edit – formulář pro úpravu. */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /** PUT /events/{event} – uložení změn. */
    public function update(EventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('events.show', $event)->with('status', 'Akce byla upravena.');
    }

    /** DELETE /events/{event} – smazání akce (registrace se smažou kaskádou v DB). */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('status', 'Akce byla smazána.');
    }
}
