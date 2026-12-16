<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Zählt die falschen Versuche beim Anmelden je E-Mail-Adresse, ob es dazu ein Konto gibt oder nicht.
 */
class FailedLoginCounter
{
    /**
     * Sekunden, die das Anmelden mit dieser E-Mail-Adresse noch gesperrt ist; 0, wenn es nicht gesperrt ist.
     */
    public function lockedForSeconds(string $email): int
    {
        $key = 'failed-logins:'.hash('sha256', $email);

        // BR-010: Wenn seit dem fünften falschen Versuch hintereinander mit einer E-Mail-Adresse weniger als 15 Minuten vergangen sind, dann ist das Anmelden mit dieser E-Mail-Adresse gesperrt.
        return RateLimiter::tooManyAttempts($key, config('beteiligt.login.max_failed_attempts'))
            ? max(1, RateLimiter::availableIn($key))
            : 0;
    }

    /**
     * Hält das Ergebnis einer Passwortprüfung fest: Ein falscher Versuch zählt, ein richtiges Passwort setzt auf null.
     *
     * Ist die E-Mail-Adresse inzwischen durch gleichzeitige Versuche gesperrt, zählt das Ergebnis nicht,
     * und die restlichen Sekunden kommen zurück; sonst 0.
     */
    public function record(string $email, bool $passwordIsCorrect): int
    {
        $key = 'failed-logins:'.hash('sha256', $email);

        return Cache::lock($key.':lock', 10)->block(5, function () use ($key, $email, $passwordIsCorrect) {
            if ($seconds = $this->lockedForSeconds($email)) {
                return $seconds;
            }

            $count = RateLimiter::attempts($key) + 1;

            // Der RateLimiter misst seine Frist ab dem ersten Versuch; durch das Löschen läuft sie ab dem letzten.
            RateLimiter::clear($key);

            if (! $passwordIsCorrect) {
                // BR-011: Wenn seit dem letzten falschen Versuch mit einer E-Mail-Adresse mindestens 15 Minuten vergangen sind, dann beginnt die Zählung der falschen Versuche neu.
                $minutes = $count >= config('beteiligt.login.max_failed_attempts')
                    ? config('beteiligt.login.lockout_minutes')
                    : config('beteiligt.login.failed_attempts_reset_minutes');

                RateLimiter::increment($key, $minutes * 60, $count);
            }

            return 0;
        });
    }
}
