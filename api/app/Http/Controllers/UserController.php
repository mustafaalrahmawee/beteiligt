<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\InvitationResource;
use App\Models\User;
use App\Notifications\InvitationNotification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Legt ein Benutzerkonto an und schickt dem neuen Benutzer die Einladung, mit der er sein erstes Passwort setzt.
     */
    public function store(StoreUserRequest $request): InvitationResource
    {
        $user = (new User)->forceFill([
            ...$request->validated(),
            // Bis der neue Benutzer sein eigenes Passwort setzt, steht hier ein zufälliger Wert, den niemand kennt.
            'password' => Str::random(40),
            'created_by' => $request->user()->id,
            'last_invited_at' => now(),
            'last_invited_by' => $request->user()->id,
        ]);

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            // Zwei Aufrufe zugleich bestehen beide die Eingabeprüfung; das zweite Konto lehnt erst die Datenbank ab.
            throw ValidationException::withMessages(['email' => __('invitation.email_taken')]);
        }

        $token = Password::broker('invitations')->createToken($user);

        $expiresAt = $user->last_invited_at->addMinutes(config('auth.passwords.invitations.expire'));

        $user->notify(new InvitationNotification($token, $expiresAt));

        $message = __('invitation.created', [
            'name' => $user->name,
            'role' => $user->role->value,
            'email' => $user->email,
            'end' => $expiresAt->copy()->timezone('Europe/Berlin')->isoFormat('DD.MM.YYYY [um] HH:mm [Uhr]'),
            'min' => config('auth.password_min_length'),
        ]);

        if ($user->role === Role::Fachstelle) {
            $message .= ' '.__('invitation.office_missing');
        }

        return (new InvitationResource($user))->additional(['message' => $message]);
    }
}
