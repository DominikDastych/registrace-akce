<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validace formuláře akce (pro vytvoření i úpravu).
 * Když validace selže, Laravel automaticky přesměruje zpět s chybami
 * (ve view dostupné přes @error('pole')) a se starými hodnotami (old('pole')).
 */
class EventRequest extends FormRequest
{
    /** Kdo smí požadavek odeslat – správa akcí nemá přihlašování, tedy kdokoli. */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Nezaškrtnutý checkbox se ve formuláři vůbec neodešle,
     * proto hodnotu "published" vždy doplníme jako true/false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['published' => $this->boolean('published')]);
    }

    /** Validační pravidla dle zadání. */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],      // název je povinný
            'location' => ['required', 'string', 'max:255'],   // místo je povinné
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1'],    // kapacita nejméně 1
            'published' => ['boolean'],
        ];
    }

    /** České chybové hlášky. */
    public function messages(): array
    {
        return [
            'title.required' => 'Název akce je povinný.',
            'location.required' => 'Místo konání je povinné.',
            'starts_at.required' => 'Datum a čas začátku je povinný.',
            'starts_at.date' => 'Datum začátku není platné.',
            'capacity.required' => 'Kapacita je povinná.',
            'capacity.integer' => 'Kapacita musí být celé číslo.',
            'capacity.min' => 'Kapacita musí být alespoň 1.',
        ];
    }
}
