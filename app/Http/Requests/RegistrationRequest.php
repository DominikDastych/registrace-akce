<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    /** Registrovat se lze jen na publikovanou budoucí akci. */
    public function authorize(): bool
    {
        return $this->route('event')->isPublic();
    }

    protected function failedAuthorization(): never
    {
        abort(404);
    }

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
                'email',
                'max:255',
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
