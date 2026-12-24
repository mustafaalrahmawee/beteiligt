<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\InviteUserRequest;
use App\Http\Requests\SetPasswordRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\InvitationResource;
use App\Models\User;
use App\Notifications\InvitationNotification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SensitiveParameter;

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

        return $this->sendInvitation($user, 'invitation.created');
    }

    /**
     * Setzt mit der Einladung das erste Passwort des neuen Benutzers. Angemeldet ist er danach noch nicht.
     */
    public function setPassword(SetPasswordRequest $request): JsonResponse
    {
        $status = Password::broker('invitations')->reset(
            $request->validated(),
            fn (User $user, #[SensitiveParameter] string $password) => $user->forceFill([
                'password' => Hash::make($password),
                'first_password_set_at' => now(),
            ])->save(),
        );

        // Ob das Konto fehlt oder der Schlüssel nicht stimmt, verrät weder der Text noch die Dauer:
        // reset() antwortet bei beidem frühestens nach auth.timebox_duration.
        if ($status !== Password::PasswordReset) {
            return response()->json(['message' => __('invitation.invalid', [
                'email' => config('auth.admin_email'),
            ])], 422);
        }

        return response()->json(['message' => __('invitation.password_set', [
            'email' => $request->validated('email'),
        ])]);
    }

    /**
     * Stellt für ein Benutzerkonto ohne eigenes Passwort eine neue Einladung aus. Eine frühere gilt danach nicht mehr.
     */
    public function invite(InviteUserRequest $request): InvitationResource|JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->firstOrFail();

        // Wer eine Einladung für ein Konto mit eigenem Passwort in der Hand hätte, könnte es übernehmen.
        if ($user->first_password_set_at) {
            throw ValidationException::withMessages(['email' => __('invitation.password_exists')]);
        }

        if (Password::broker('invitations')->getRepository()->recentlyCreatedToken($user)) {
            return response()->json(['message' => __('invitation.too_soon', [
                'seconds' => config('auth.passwords.invitations.throttle'),
            ])], 429);
        }

        $user->forceFill([
            'last_invited_at' => now(),
            'last_invited_by' => $request->user()->id,
        ])->save();

        return $this->sendInvitation($user, 'invitation.renewed');
    }

    /**
     * Erzeugt die Einladung, verschickt sie an den neuen Benutzer und bestätigt es der Administration.
     */
    private function sendInvitation(User $user, string $textKey): InvitationResource
    {
        // createToken() löscht dabei eine frühere Einladung.
        $token = Password::broker('invitations')->createToken($user);

        $expiresAt = $user->last_invited_at->addMinutes(config('auth.passwords.invitations.expire'));

        $user->notify(new InvitationNotification($token, $expiresAt));

        $message = __($textKey, [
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
