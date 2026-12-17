<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Exceptions\RejectedException;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AccountResource;
use App\Models\User;
use App\Services\FailedLoginCounter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(LoginRequest $request, FailedLoginCounter $failedLogins): JsonResponse
    {
        ['email' => $email, 'password' => $password] = $request->validated();

        $this->rejectWhileLocked($failedLogins->lockedForSeconds($email));

        $user = User::where('email', $email)->first();

        // Der Vergleich in MySQL setzt auch „é“ und „e“ gleich; das wäre eine andere E-Mail-Adresse.
        if ($user?->email !== $email) {
            $user = null;
        }

        // Immer holen, auch mit Konto: Muss der Wert erst entstehen, dauert die Antwort in beiden Fällen gleich lange.
        $dummyHash = $this->dummyHash();

        $passwordIsCorrect = Hash::check($password, $user->password ?? $dummyHash)
            && $this->everyCharacterCounts($password)
            && $user !== null;

        $this->rejectWhileLocked($failedLogins->record($email, $passwordIsCorrect));

        $contact = sprintf(
            'Mitarbeiter wenden sich an die Administration (%s), Entwurfsverfasser an die Bauaufsicht (%s).',
            config('beteiligt.contact.administration'),
            config('beteiligt.contact.bauaufsicht'),
        );

        // BR-013: Wer kein richtiges Passwort angibt, darf nicht erfahren, ob es zu der E-Mail-Adresse ein Konto gibt.
        if (! $passwordIsCorrect) {
            throw new RejectedException(401, 'invalid_credentials', 'E-Mail-Adresse oder Passwort stimmt nicht. Gemeint sind Ihre eigene E-Mail-Adresse und Ihr Passwort für Beteiligt. '.$contact);
        }

        // BR-009: Mit einem gesperrten Konto darf niemand arbeiten.
        if ($user->is_locked) {
            throw new RejectedException(403, 'account_locked', 'Ihr Konto ist gesperrt. '.$contact);
        }

        $this->rejectIncompleteAccount($user, $contact);

        $token = DB::transaction(function () use ($user) {
            $this->deleteEndedLogins($user);

            // BR-014: Jedes Konto darf mehrere Anmeldungen zugleich haben.
            return $user->createToken('login')->plainTextToken;
        });

        return response()->json([
            'data' => ['token' => $token, ...(new AccountResource($user))->resolve($request)],
        ], 201);
    }

    public function user(Request $request): AccountResource
    {
        // BR-008: Für jede Person gelten immer die Rolle und die Fachstelle, die gerade an ihrem Konto stehen.
        return new AccountResource($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        // BR-015: Wenn sich jemand abmeldet, dann endet nur die Anmeldung, mit der er gerade arbeitet.
        // BR-016: Wenn sich jemand abmeldet, dann wird diese Anmeldung sofort gelöscht.
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sie sind abgemeldet. Beendet ist nur diese eine Anmeldung. Andere Anmeldungen Ihres Kontos gelten weiter.',
        ]);
    }

    private function rejectWhileLocked(int $seconds): void
    {
        if ($seconds === 0) {
            return;
        }

        $minutes = (int) ceil($seconds / 60);
        $wait = $minutes === 1 ? 'eine Minute' : "$minutes Minuten";

        throw new RejectedException(429, 'too_many_attempts', "Es waren zu viele falsche Versuche. Bitte warten Sie noch $wait. Bis dahin hilft auch das richtige Passwort nicht.", [
            'retry_after_seconds' => $seconds,
        ]);
    }

    /**
     * Ohne Konto wird gegen diesen Wert geprüft, damit die Antwort gleich lange dauert wie mit Konto.
     */
    private function dummyHash(): string
    {
        $hash = Cache::get('login-dummy-hash');

        if ($hash === null || Hash::needsRehash($hash)) {
            $hash = Hash::make(Str::random(40));
            Cache::forever('login-dummy-hash', $hash);
        }

        return $hash;
    }

    /**
     * Bcrypt übergeht alles nach 72 Bytes und nach einem Nullzeichen; ein solches Passwort kann an keinem Konto stehen.
     */
    private function everyCharacterCounts(string $password): bool
    {
        return strlen($password) <= config('hashing.bcrypt.limit') && ! str_contains($password, "\0");
    }

    private function rejectIncompleteAccount(User $user, string $contact): void
    {
        // BR-003: Jedes Konto hat genau eine Rolle.
        $roleIsMissing = $user->role === null;

        // BR-004: Jedes Konto mit der Rolle Fachstelle gehört zu genau einer Fachstelle.
        $officeIsMissing = $user->role === Role::Fachstelle && $user->specialistOffice === null;

        if ($roleIsMissing || $officeIsMissing) {
            throw new RejectedException(403, 'account_incomplete', 'Ihr Konto ist nicht vollständig eingerichtet. '.$contact);
        }
    }

    private function deleteEndedLogins(User $user): void
    {
        $endedSince = now()->subHours(config('beteiligt.login.idle_hours'));

        // BR-017: Wenn sich jemand anmeldet, dann werden die von selbst beendeten Anmeldungen seines Kontos gelöscht.
        $user->tokens()
            ->where(fn (Builder $query) => $query
                ->where('last_used_at', '<=', $endedSince)
                ->orWhere(fn (Builder $query) => $query
                    ->whereNull('last_used_at')
                    ->where('created_at', '<=', $endedSince)))
            ->delete();
    }
}
