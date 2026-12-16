<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            // BR-007: Groß- und Kleinschreibung und Leerzeichen am Rand machen bei einer E-Mail-Adresse keinen Unterschied.
            $this->merge(['email' => Str::lower(Str::trim($this->input('email')))]);
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['bail', 'required', 'string', 'email'],
            // „required“ lehnt auch ein Passwort nur aus Leerzeichen ab; hier zählt aber jedes Zeichen.
            'password' => $this->input('password') === null ? ['required'] : ['string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Die E-Mail-Adresse fehlt.',
            'email.string' => 'Die E-Mail-Adresse muss ein Text sein.',
            'email.email' => 'Die E-Mail-Adresse hat keine gültige Form.',
            'password.required' => 'Das Passwort fehlt.',
            'password.string' => 'Das Passwort muss ein Text sein.',
        ];
    }
}
