<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validace registračního formuláře na detailu akce. */
class RegistrationRequest extends FormRequest
{
    /** Registrovat se lze jen na publikovanou budoucí akci. */
    public function authorize(): bool
    {
        return $this->route('event')->isPublic();
    }

    /** Místo výchozí chyby 403 vrátíme 404 – neveřejná akce navenek „neexistuje“. */
    protected function failedAuthorization(): never
    {
        abort(404);
    }

    /**
     * E-mail sjednotíme (malá písmena, bez mezer), aby "Jan@Example.com"
     * a "jan@example.com" byly považovány za stejnou adresu.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',     // e-mail musí být platný
                'max:255',
                // Stejný e-mail se nesmí na JEDNU akci registrovat dvakrát
                // (na jinou akci už ano – proto podmínka where event_id).
                Rule::unique('registrations', 'email')->where('event_id', $this->route('event')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Jméno je povinné.',
            'email.required' => 'E-mail je povinný.',
            'email.email' => 'Zadejte platný e-mail.',
            'email.unique' => 'Tento e-mail je na akci už zaregistrovaný.',
        ];
    }
}
