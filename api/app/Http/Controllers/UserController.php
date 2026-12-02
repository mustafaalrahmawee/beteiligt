<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * UC-02 · Konten und Rollen verwalten
 */
class UserController extends Controller
{
    /**
     * S1 · POST /api/users: legt ein aktives Konto mit Namen, E-Mail-Adresse, Passwort und Rolle an.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $user = User::create([
                ...$data,
                // Der gesendete Text wird immer gehasht, auch wenn er selbst wie ein Hash aussieht.
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);
        } catch (UniqueConstraintViolationException) {
            // BR-004: Ein Konto hat immer eine eindeutige E-Mail-Adresse.
            throw ValidationException::withMessages([
                'email' => trans('validation.unique', ['attribute' => 'email']),
            ]);
        }

        return response()->json($user->only(['id', 'name', 'email', 'role', 'is_active']), 201);
    }
}
