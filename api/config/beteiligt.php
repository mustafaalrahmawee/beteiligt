<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Anmelden
    |--------------------------------------------------------------------------
    |
    | Nach "max_failed_attempts" falschen Versuchen hintereinander mit einer
    | E-Mail-Adresse ist das Anmelden damit "lockout_minutes" lang gesperrt
    | (BR-010). Ohne falschen Versuch in "failed_attempts_reset_minutes"
    | beginnt die Zählung neu (BR-011). Eine Anmeldung, die "idle_hours"
    | lang nicht benutzt wurde, gilt als beendet (BR-012).
    |
    */

    'login' => [
        'max_failed_attempts' => (int) env('LOGIN_MAX_FAILED_ATTEMPTS', 5),
        'lockout_minutes' => (int) env('LOGIN_LOCKOUT_MINUTES', 15),
        'failed_attempts_reset_minutes' => (int) env('LOGIN_FAILED_ATTEMPTS_RESET_MINUTES', 15),
        'idle_hours' => (int) env('LOGIN_IDLE_HOURS', 12),
    ],

    /*
    |--------------------------------------------------------------------------
    | Anlaufstelle
    |--------------------------------------------------------------------------
    |
    | Diese Adressen nennt die API, wenn jemand beim Anmelden Hilfe braucht:
    | Mitarbeiter wenden sich an die Administration, Entwurfsverfasser an
    | die Bauaufsicht. Die Vorgaben hier sind nur Beispielwerte.
    |
    */

    'contact' => [
        'administration' => env('CONTACT_ADMINISTRATION', 'administration@landratsamt.example'),
        'bauaufsicht' => env('CONTACT_BAUAUFSICHT', 'bauaufsicht@landratsamt.example'),
    ],

];
