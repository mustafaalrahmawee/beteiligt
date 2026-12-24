<?php

// Texte zum Anlegen und Einladen eines Benutzers und zum Setzen seines ersten Passworts. Der Text der E-Mail steht in resources/views/mail/invitation.blade.php.
return [

    'subject' => 'Ihr Benutzerkonto bei Beteiligt: Bitte setzen Sie Ihr Passwort',
    'created' => 'Das Benutzerkonto für :name mit der Rolle :role ist angelegt. Die Einladung wurde an :email verschickt und gilt bis zum :end (deutsche Zeit). Der neue Benutzer kann sich erst anmelden, wenn er damit sein Passwort gesetzt hat; es braucht mindestens :min Zeichen.',
    'office_missing' => 'Die Fachstelle fehlt noch: Solange sie nicht eingetragen ist, sieht der neue Benutzer keine Verfahren.',
    'email_taken' => 'Zu dieser E-Mail-Adresse gibt es schon ein Benutzerkonto. Es wurde kein zweites angelegt. Hat der Benutzer noch kein eigenes Passwort, können Sie ihm eine neue Einladung ausstellen.',

    'renewed' => 'Die neue Einladung für :name mit der Rolle :role wurde an :email verschickt und gilt bis zum :end (deutsche Zeit). Eine frühere Einladung gilt nicht mehr. Der neue Benutzer kann sich erst anmelden, wenn er mit der neuen sein Passwort gesetzt hat; es braucht mindestens :min Zeichen.',
    'email_unknown' => 'Zu dieser E-Mail-Adresse gibt es kein Benutzerkonto. Es wurde keine Einladung verschickt.',
    'password_exists' => 'Es wurde keine Einladung verschickt, weil der Benutzer schon ein eigenes Passwort gesetzt hat. Er meldet sich mit dieser E-Mail-Adresse und seinem Passwort an.',
    'too_soon' => 'Es wurde gerade keine neue Einladung verschickt, weil die vorige noch keine :seconds Sekunden alt ist. Nach :seconds Sekunden können Sie noch einmal eine ausstellen.',

    'password_set' => 'Ihr Passwort ist gesetzt und gilt ab sofort. Sie sind noch nicht angemeldet. Bitte melden Sie sich jetzt mit der E-Mail-Adresse :email und Ihrem Passwort an.',
    'password_missing' => 'Das Passwort fehlt oder besteht nur aus Leerzeichen. Es braucht mindestens :min Zeichen. Ihre Einladung ist dadurch nicht verbraucht.',
    'password_not_string' => 'Das Passwort muss eine Zeichenkette sein. Es braucht mindestens :min Zeichen. Ihre Einladung ist dadurch nicht verbraucht.',
    'password_too_short' => 'Das Passwort ist zu kurz. Es braucht mindestens :min Zeichen. Ihre Einladung ist dadurch nicht verbraucht.',
    'invalid' => 'Mit dieser Einladung können Sie kein Passwort setzen. Sie kann abgelaufen, durch eine neuere ersetzt, schon benutzt oder nicht vollständig sein, oder die E-Mail-Adresse passt nicht dazu. Haben Sie Ihr Passwort schon gesetzt, melden Sie sich bitte damit an. Sonst lassen Sie sich bitte von der Administration (:email) eine neue Einladung geben. Hat jemand anderes das Passwort gesetzt, melden Sie es ihr bitte sofort.',

];
