<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Bcrypt
    |--------------------------------------------------------------------------
    |
    | Bcrypt wertet nur die ersten 72 Bytes eines Passworts aus. Mit "limit"
    | wird ein längeres Passwort beim Speichern abgelehnt, statt unbemerkt
    | gekürzt zu werden; beim Anmelden gilt es als falsch.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => env('HASH_VERIFY', true),
        'limit' => 72,
    ],

];
