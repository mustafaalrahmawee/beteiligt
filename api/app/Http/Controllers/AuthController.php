<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * UC-01 · Anmelden
 */
class AuthController extends Controller
{
    /**
     * S1 · POST /api/login: meldet ein Konto an und ersetzt alle bisherigen Token durch ein neues.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = User::where('email', $credentials['email'])->first();

        // BR-001: Nur wer die zum Konto gehörende E-Mail-Adresse und das passende Passwort angibt, darf ein Zugangstoken erhalten.
        // BR-002: Nur ein aktives Konto darf ein neues Zugangstoken erhalten.
        $loginFailed = $user === null || ! Hash::check($credentials['password'], $user->password) || ! $user->is_active;

        if ($loginFailed) {
            return response()->json(['message' => 'Anmeldung fehlgeschlagen.'], 401);
        }

        $token = DB::transaction(function () use ($user): string {
            $user->tokens()->delete();

            return $user->createToken('login')->plainTextToken;
        });

        return response()->json(['token' => $token]);
    }
}
