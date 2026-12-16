<?php

namespace App\Http\Resources;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Was der Akteur darüber erfährt, als wer er angemeldet ist.
 *
 * @mixin User
 */
class AccountResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            // BR-005: Nur ein Konto mit der Rolle Fachstelle darf zu einer Fachstelle gehören.
            'specialist_office' => $this->role === Role::Fachstelle ? $this->specialistOffice?->name : null,
            'valid_hours_without_use' => config('beteiligt.login.idle_hours'),
        ];
    }
}
