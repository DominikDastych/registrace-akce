<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

/** Registrace návštěvníka na akci z veřejného detailu. */
class RegistrationController extends Controller
{
    /**
     * POST /akce/{event}/registrace
     * RegistrationRequest už ověřil: akce je veřejná, jméno vyplněné,
     * e-mail platný a na tuto akci ještě neregistrovaný.
     */
    public function store(RegistrationRequest $request, Event $event)
    {
        $registered = DB::transaction(function () use ($request, $event) {
            // Zamkneme řádek akce (SELECT ... FOR UPDATE), aby dvě současné
            // registrace nemohly zabrat stejné poslední místo.
            $locked = Event::whereKey($event->id)->lockForUpdate()->first();

            // Kontrola kapacity – je-li plno, registraci nevytvoříme.
            if ($locked->registrations()->count() >= $locked->capacity) {
                return false;
            }

            $locked->registrations()->create($request->validated() + ['registered_at' => now()]);

            return true;
        });

        if (! $registered) {
            // Vrátíme uživatele na formulář s chybou pod klíčem "capacity".
            return back()->withInput()->withErrors(['capacity' => 'Kapacita akce je již naplněna, registrace je uzavřena.']);
        }

        return redirect()->route('catalog.show', $event)->with('status', 'Registrace proběhla úspěšně.');
    }
}
