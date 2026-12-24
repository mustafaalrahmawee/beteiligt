<?php

// Nur die Regeln, die schon benutzt werden. Wer eine weitere benutzt, ergänzt hier ihren Text, sonst ist er englisch.
return [

    'email' => 'Die Angabe „:attribute“ hat nicht die Form einer E-Mail-Adresse.',
    'enum' => 'Die Angabe „:attribute“ hat keinen der erlaubten Werte.',
    'max' => [
        'string' => 'Die Angabe „:attribute“ darf höchstens :max Zeichen lang sein.',
    ],
    'required' => 'Die Angabe „:attribute“ fehlt.',
    'string' => 'Die Angabe „:attribute“ muss eine Zeichenkette sein.',

    'attributes' => [
        'email' => 'E-Mail-Adresse',
        'name' => 'Name',
        'password' => 'Passwort',
        'role' => 'Rolle',
    ],

];
