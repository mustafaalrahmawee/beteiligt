<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Laravel\Sanctum\NewAccessToken;

/**
 * Antwort auf eine gelungene Anmeldung.
 *
 * @mixin NewAccessToken
 */
class LoginResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->accessToken->tokenable->name,
            'role' => $this->accessToken->tokenable->role,
            'token' => $this->plainTextToken,
            'expires_at' => $this->accessToken->expires_at,
        ];
    }
}
