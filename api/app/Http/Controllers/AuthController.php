<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\LoginResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Normalizer;

class AuthController extends Controller
{
    /**
     * Meldet den Akteur an und gibt ihm den Zugangsschlüssel für die nächsten Aufrufe.
     */
    public function login(LoginRequest $request): LoginResource|JsonResponse
    {
        $credentials = $request->validated();

        // Gezählt wird je E-Mail-Adresse und Netzadresse; Groß- und Kleinschreibung und Akzente zählen nicht.
        // NFD trennt jeden Akzent von seinem Buchstaben, \p{M} sind die Akzente. sha1 hält den Schlüssel kurz genug für den Cache.
        $email = preg_replace('/\p{M}/u', '', Normalizer::normalize($credentials['email'], Normalizer::NFD));
        $throttleKey = sha1(Str::transliterate(Str::lower($email).'|'.$request->ip()));

        if (RateLimiter::tooManyAttempts($throttleKey, config('auth.login.max_attempts'))) {
            return response()->json(['message' => __('auth.throttle', [
                'seconds' => RateLimiter::availableIn($throttleKey),
                'email' => config('auth.admin_email'),
            ])], 429);
        }

        // Ob das Konto fehlt oder nur das Passwort falsch ist, verrät weder der Text noch die Dauer:
        // validate() antwortet bei beidem frühestens nach auth.timebox_duration.
        if (! Auth::validate($credentials)) {
            RateLimiter::increment($throttleKey, config('auth.login.decay_seconds'));

            return response()->json(['message' => __('auth.failed', [
                'email' => config('auth.admin_email'),
            ])], 401);
        }

        RateLimiter::clear($throttleKey);

        return new LoginResource(Auth::getLastAttempted()->createToken(
            'login',
            expiresAt: now()->addMinutes(config('auth.login.lifetime')),
        ));
    }

    /**
     * Zeigt dem Akteur sein eigenes Benutzerkonto.
     */
    public function user(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * Beendet die Anmeldung, zu der der mitgeschickte Zugangsschlüssel gehört. Andere Anmeldungen laufen weiter.
     */
    public function logout(Request $request): JsonResponse
    {
        // Im Produkt wird nichts gelöscht: Die Anmeldung bleibt gespeichert, nur ihr Ende wird vorgezogen.
        $saved = $request->user()->currentAccessToken()->update(['expires_at' => now()]);

        // Bestätigt wird erst, wenn das neue Ende gespeichert ist. Den Text zu 500 setzt bootstrap/app.php ein.
        abort_unless($saved, 500);

        return response()->json(['message' => __('auth.logout')]);
    }
}
