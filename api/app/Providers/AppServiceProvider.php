<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::authenticateAccessTokensUsing(
            fn (PersonalAccessToken $login, bool $isValid) => $isValid && $this->loginIsUsable($login),
        );
    }

    /**
     * Gilt bei jedem Aufruf mit einem Nachweis, zusätzlich zu dem, was Sanctum selbst prüft.
     */
    private function loginIsUsable(PersonalAccessToken $login): bool
    {
        $lastUsedAt = $login->last_used_at ?? $login->created_at;

        // BR-012: Wenn eine Anmeldung seit mindestens 12 Stunden nicht benutzt wurde, dann gilt sie als beendet.
        if ($lastUsedAt->lessThanOrEqualTo(now()->subHours(config('beteiligt.login.idle_hours')))) {
            return false;
        }

        // BR-009: Mit einem gesperrten Konto darf niemand arbeiten.
        return $login->tokenable !== null && ! $login->tokenable->is_locked;
    }
}
