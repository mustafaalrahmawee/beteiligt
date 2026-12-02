<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * UC-02 · E5: Einrichtung der ersten Administration für S1.
 */
Artisan::command('konten:erste-administration {email}', function (string $email) {
    $error = DB::transaction(function () use ($email): ?string {
        // E5: Der Befehl ist nur nutzbar, solange es keine aktive Administration gibt.
        $hasActiveAdministration = User::where('role', Role::Administration)
            ->where('is_active', true)
            ->lockForUpdate()
            ->exists();

        if ($hasActiveAdministration) {
            return 'Es gibt bereits eine aktive Administration.';
        }

        $user = User::where('email', $email)->lockForUpdate()->first();

        if ($user === null || ! $user->is_active) {
            return 'Zu dieser E-Mail-Adresse gibt es kein aktives Konto.';
        }

        $user->update(['role' => Role::Administration]);

        return null;
    });

    if ($error !== null) {
        $this->error($error);

        return 1;
    }

    $this->info("Das Konto {$email} hat jetzt die Rolle Administration.");

    return 0;
})->purpose('Vergibt die erste Administrationsrolle an ein bestehendes aktives Konto.');
