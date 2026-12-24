<?php

use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option defines the default authentication "guard" and password
    | reset "broker" for your application. You may change these values
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | which utilizes session storage plus the Eloquent user provider.
    |
    | All authentication guards have a user provider, which defines how the
    | users are actually retrieved out of your database or other storage
    | system used by the application. Typically, Eloquent is utilized.
    |
    | Supported: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | All authentication guards have a user provider, which defines how the
    | users are actually retrieved out of your database or other storage
    | system used by the application. Typically, Eloquent is utilized.
    |
    | If you have multiple user tables or models you may configure multiple
    | providers to represent the model / table. These providers may then
    | be assigned to any extra authentication guards you have defined.
    |
    | Supported: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | These configuration options specify the behavior of Laravel's password
    | reset functionality, including the table utilized for token storage
    | and the user provider that is invoked to actually retrieve users.
    |
    | The expiry time is the number of minutes that each reset token will be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    | The throttle setting is the number of seconds a user must wait before
    | generating more password reset tokens. This prevents the user from
    | quickly generating a very large amount of password reset tokens.
    |
    | invitations: Einladungen, mit denen ein neuer Benutzer sein erstes Passwort
    | setzt, mit eigener Dauer (in Minuten, 10080 = 7 Tage) und eigener Wartezeit
    | (in Sekunden) bis zur nächsten Einladung. Eine geänderte Dauer gilt auch
    | für Einladungen, die schon verschickt sind.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        'invitations' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => (int) env('AUTH_INVITATION_EXPIRE', 10080),
            'throttle' => (int) env('AUTH_INVITATION_THROTTLE', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Mindestlänge eines Passworts
    |--------------------------------------------------------------------------
    |
    | So viele Zeichen braucht ein Passwort, das ein Benutzer selbst setzt.
    |
    */

    'password_min_length' => (int) env('AUTH_PASSWORD_MIN_LENGTH', 12),

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Here you may define the number of seconds before a password confirmation
    | window expires and users are asked to re-enter their password via the
    | confirmation screen. By default, the timeout lasts for three hours.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

    /*
    |--------------------------------------------------------------------------
    | Anmelden
    |--------------------------------------------------------------------------
    |
    | lifetime: Dauer einer Anmeldung in Minuten. Das Ende wird beim Anmelden
    | gespeichert, eine Änderung hier gilt deshalb nur für neue Anmeldungen.
    | "expiration" in config/sanctum.php bleibt leer, weil es auch laufende
    | Anmeldungen ändern würde.
    |
    | max_attempts, decay_seconds: So viele Fehlversuche sind je E-Mail-Adresse
    | und Netzadresse erlaubt, gezählt in Sekunden ab dem ersten Fehlversuch.
    |
    */

    'login' => [
        'lifetime' => (int) env('AUTH_LOGIN_LIFETIME', 600),
        'max_attempts' => (int) env('AUTH_LOGIN_MAX_ATTEMPTS', 5),
        'decay_seconds' => (int) env('AUTH_LOGIN_DECAY_SECONDS', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | Mindestdauer einer Ablehnung
    |--------------------------------------------------------------------------
    |
    | In Mikrosekunden. Sie muss länger sein als ein Passwortvergleich, sonst
    | verrät die Dauer, ob es zu einer E-Mail-Adresse ein Benutzerkonto gibt.
    |
    */

    'timebox_duration' => (int) env('AUTH_TIMEBOX_DURATION', 500000),

    /*
    |--------------------------------------------------------------------------
    | E-Mail-Adresse der Administration
    |--------------------------------------------------------------------------
    |
    | An sie verweisen die Meldungen, wenn das Anmelden nicht gelingt.
    |
    */

    'admin_email' => env('AUTH_ADMIN_EMAIL', 'administration@example.com'),

];
