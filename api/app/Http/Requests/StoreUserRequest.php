<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // BR-003: Nur ein Konto mit der Rolle Administration darf Konten verwalten.
        return $this->user()?->role === Role::Administration;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // BR-004: Ein Konto hat immer eine eindeutige E-Mail-Adresse.
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string'],
            'role' => ['required', 'string', Rule::enum(Role::class)],
        ];
    }

    /**
     * Nur die JSON-Felder des Request-Bodys prüfen, keine Query-Parameter.
     *
     * @return array<string, mixed>
     */
    public function validationData(): array
    {
        return $this->json()->all();
    }
}
