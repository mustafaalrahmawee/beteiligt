<?php

// Texte zu Fehlern, die das Framework selbst auslöst, je Statuscode. Eingesetzt werden sie in bootstrap/app.php.
return [

    '400' => 'Der Aufruf ist fehlerhaft und wurde nicht ausgeführt.',
    '401' => 'Sie sind nicht angemeldet. Der Aufruf wurde nicht ausgeführt. Bitte melden Sie sich neu an.',
    '403' => 'Diese Aufgabe dürfen Sie mit Ihrer Rolle nicht ausführen. Es wurde nichts geändert.',
    '404' => 'Unter dieser Adresse gibt es nichts. Bitte prüfen Sie den Pfad des Aufrufs.',
    '405' => 'Diese Methode ist unter dieser Adresse nicht erlaubt. Bitte prüfen Sie die Methode des Aufrufs, z. B. GET oder POST.',
    '413' => 'Der Aufruf enthält zu viele Daten und wurde nicht ausgeführt.',
    '500' => 'Im System ist ein Fehler aufgetreten. Es ist nicht sicher, ob der Aufruf ausgeführt wurde. Bitte versuchen Sie es später noch einmal.',
    '503' => 'Das System ist gerade nicht verfügbar. Bitte versuchen Sie es später noch einmal.',

];
