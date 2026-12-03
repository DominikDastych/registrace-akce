<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $request, Event $event)
    {
        $registered = DB::transaction(function () use ($request, $event) {
            // Zamkneme akci, aby souběžné registrace nepřekročily kapacitu.
            $locked = Event::whereKey($event->id)->lockForUpdate()->first();

            if ($locked->registrations()->count() >= $locked->capacity) {
                return false;
            }

            $locked->registrations()->create($request->validated() + ['registered_at' => now()]);

            return true;
        });

        if (! $registered) {
            return back()->withInput()->withErrors(['capacity' => 'Kapacita akce je již naplněna, registrace je uzavřena.']);
        }

        return redirect()->route('catalog.show', $event)->with('status', 'Registrace proběhla úspěšně.');
    }
}
