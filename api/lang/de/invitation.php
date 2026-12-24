<?php

// Texte zum Anlegen und Einladen eines Benutzers. Der Text der E-Mail steht in resources/views/mail/invitation.blade.php.
return [

    'subject' => 'Ihr Benutzerkonto bei Beteiligt: Bitte setzen Sie Ihr Passwort',
    'created' => 'Das Benutzerkonto für :name mit der Rolle :role ist angelegt. Die Einladung wurde an :email verschickt und gilt bis zum :end (deutsche Zeit). Der neue Benutzer kann sich erst anmelden, wenn er damit sein Passwort gesetzt hat; es braucht mindestens :min Zeichen.',
    'office_missing' => 'Die Fachstelle fehlt noch: Solange sie nicht eingetragen ist, sieht der neue Benutzer keine Verfahren.',
    'email_taken' => 'Zu dieser E-Mail-Adresse gibt es schon ein Benutzerkonto. Es wurde kein zweites angelegt. Hat der Benutzer noch kein eigenes Passwort, können Sie ihm eine neue Einladung ausstellen.',

];
