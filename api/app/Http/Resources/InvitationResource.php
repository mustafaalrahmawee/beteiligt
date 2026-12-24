<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ein eingeladenes Benutzerkonto mit dem Ende seiner Einladung, ohne ihren Schlüssel.
 *
 * @mixin User
 */
class InvitationResource extends JsonResource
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
            'invitation_expires_at' => $this->last_invited_at->addMinutes(config('auth.passwords.invitations.expire')),
        ];
    }
}
