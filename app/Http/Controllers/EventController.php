<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;

/** Správa akcí (CRUD). */
class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('registrations')->orderBy('starts_at', 'desc')->paginate(15);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create', ['event' => new Event(['capacity' => 10])]);
    }

    public function store(EventRequest $request)
    {
        $event = Event::create($request->validated());

        return redirect()->route('events.show', $event)->with('status', 'Akce byla vytvořena.');
    }

    public function show(Event $event)
    {
        $event->load(['registrations' => fn ($q) => $q->orderBy('registered_at')])->loadCount('registrations');

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('events.show', $event)->with('status', 'Akce byla upravena.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('status', 'Akce byla smazána.');
    }
}
