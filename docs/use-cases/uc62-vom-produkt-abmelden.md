# UC-62 — Vom Produkt abmelden

- **Wer:** Sachbearbeiter, Teamleiter, Abteilungsleiter, Fachstellen, Entwurfsverfasser, Administration
- **Ziel:** Niemand kann mit seiner Anmeldung weiterarbeiten, wenn er fertig ist.
- **Vorher:** Der Akteur ist angemeldet, und diese Anmeldung gilt noch.
- **Nachher:** Das Ende genau dieser Anmeldung ist der Zeitpunkt des Abmeldens; die Anmeldung bleibt gespeichert. Sonst ändert sich nichts: nicht am Benutzerkonto, nicht an seinen anderen Anmeldungen und nicht an dem, was er gespeichert hat. Im Test bleibt auch das Ende jeder Anmeldung dauerhaft gespeichert. Ob das im echten Betrieb erlaubt ist, klärt die Stadt vor dem echten Start mit dem Datenschutzbeauftragten und dem Personalrat.
- **Daten:** Anmeldung, geändert: Das Ende wird beim Abmelden vorgezogen.
- **Bei Fehler:** An keiner Anmeldung ändert sich etwas; eine Anmeldung, die noch gilt, gilt weiter.
- **Nutzt:**
  - `api/app/Http/Controllers/AuthController.php` · `AuthController` mit `login` und `user`; hier kommt das Abmelden dazu
  - `api/app/Models/User.php` · `User.currentAccessToken` (kommt aus `HasApiTokens`) · nennt die Anmeldung, zu der der mitgeschickte Zugangsschlüssel gehört
  - `api/database/migrations/2026_12_22_174957_create_personal_access_tokens_table.php` · speichert Benutzerkonto, Beginn und Ende jeder Anmeldung; hier ist nichts zu ändern
  - `api/routes/api.php` · Endpunkte; `GET /api/user` zeigt bei Test und Abnahme, ob ein Zugangsschlüssel noch gilt
  - `api/bootstrap/app.php` · verlangt bei jedem Endpunkt unter `/api` eine gültige Anmeldung, setzt die deutschen Texte bei Fehlern ein
  - `api/config/sanctum.php` · legt fest, ob außer dem Zugangsschlüssel noch eine andere Anmeldung gilt (2g)
  - `api/lang/de/auth.php` · Texte zum Anmelden; hier kommt die Bestätigung dazu
  - `api/lang/de/http.php` · die vorhandenen Texte bei 401 und 500
- **Wissen:** Entwurf, bis ein echter Benutzer es bestätigt: Sachbearbeiter (ausgedacht), Teamleiter (ausgedacht), Abteilungsleiter (ausgedacht), Fachstellen (ausgedacht), Entwurfsverfasser (ausgedacht), Administration (ausgedacht)
- **Status:** fertig
- **Durchsicht:** erledigt

<!--
Kopf = Kontext.
- Wer: Stehen dort mehrere Gruppen, kann jede den ganzen Ablauf allein ausführen; im Ablauf und in den Fällen heißen sie dann „Der Akteur“.
- Daten: nur die Änderung. Woraus ein Ding besteht und was dafür gilt, steht in docs/use-cases/use-cases.md unter „Daten“.
- Nutzt: nur Klassen und Methoden, die der Analyst im Code gelesen hat.
  Der Bauer liest und benutzt genau diese, statt sie neu zu bauen.
- Wissen: ein Satz, woher das Wissen der Gruppen unter „Wer“ kommt, nach dem Whiteboard. Es ändert nichts daran, was gebaut und geprüft wird.
- Status: Blatt → Entschieden (Person) → In Arbeit (k/n) → Abnahme → fertig (Person).
- Durchsicht: „–“, bis der Prüfer das Blatt vor dem Bauen gelesen hat; dann „erledigt“. Will die Person keine: „entfällt“.
-->

## Ablauf

1. Der Akteur meldet sich ab. Er gibt nichts weiter an, weder Passwort noch Grund, und das System fragt nicht zurück.
2. Das System erkennt am mitgeschickten Zugangsschlüssel, mit welcher Anmeldung der Akteur gerade arbeitet, und beendet sofort genau diese: Ihr Ende wird auf diesen Zeitpunkt vorgezogen, und sie bleibt gespeichert. Seine anderen Anmeldungen laufen weiter. · mehr, weil: üblich ist, den Zugangsschlüssel zu löschen, im Produkt wird aber nichts gelöscht
3. Das System sagt dem Akteur, dass er hier abgemeldet ist und sich zum Weiterarbeiten neu anmeldet. Erst wenn das neue Ende gespeichert ist, bestätigt das System die Abmeldung. · mehr, weil: ohne Bestätigung weiß er nicht, ob er weggehen kann, und der Standard antwortet ohne Text

<!-- Das Ziel ist nach Schritt 2 erreicht. Schritt 3 bleibt, weil der Akteur ohne Bestätigung nicht weiß, ob er weggehen kann, und sich der Use Case sonst nicht abnehmen lässt. -->

## Andere Wege

Keine.

<!-- Wege, die das Ziel auch erreichen. Wird das Ziel nicht erreicht, steht es unter „Fälle“.
Die Buchstaben laufen mit „Fälle“ gemeinsam; jede Nummer kommt im Blatt nur einmal vor. Gibt es keine: „Keine.“ -->

## Fälle

- 2a · Falls die Anmeldung schon nicht mehr gilt, weil sie abgelaufen ist oder der Akteur sich schon abgemeldet hat, dann antwortet das System mit 401; der Akteur erfährt dasselbe wie bei jedem Aufruf ohne gültige Anmeldung: Er ist nicht angemeldet, der Aufruf wurde nicht ausgeführt, und er meldet sich neu an. Das schon gesetzte Ende bleibt, wie es ist.
- 2b · Falls das System das neue Ende nicht speichern kann, z. B. weil die Datenbank ausgefallen ist, dann antwortet das System mit 500; der Akteur erfährt, dass im System ein Fehler aufgetreten ist, dass es nicht sicher ist, ob der Aufruf ausgeführt wurde, und dass er es später noch einmal versuchen kann. Der Akteur erhält keine Abmeldebestätigung. Das Ende bleibt unverändert, und seine Anmeldung gilt weiter.
- 2c · Falls der Akteur mehrere Anmeldungen zugleich hat oder auch andere Benutzer angemeldet sind, dann antwortet das System mit 200 und beendet nur die Anmeldung, zu der der mitgeschickte Zugangsschlüssel gehört; der Akteur erfährt dasselbe wie bei 3b. An seinen anderen Anmeldungen und an denen anderer Benutzer ändert sich nichts. Mehrere Fenster mit demselben Zugangsschlüssel sind eine einzige Anmeldung; danach ist in allen Schluss.
- 2g · Falls ein Aufruf ohne gültigen Zugangsschlüssel kommt, aber mit einem „Angemeldet bleiben“-Cookie, dann antwortet das System mit 401; der Akteur erfährt dasselbe wie bei 2a. Das gilt bei jedem Endpunkt, der eine gültige Anmeldung verlangt. Kommt beim Abmelden zum Cookie ein gültiger Zugangsschlüssel dazu, zählt nur der Zugangsschlüssel: Das System antwortet mit 200 und beendet dessen Anmeldung. · mehr, weil: im Standard gilt auch das Cookie; das Abmelden scheitert dann, und mit dem Zugangsschlüssel kann jemand weiterarbeiten
- 3a · Falls die Bestätigung nicht beim Akteur ankommt und er sich mit demselben Zugangsschlüssel noch einmal abmeldet, dann antwortet das System mit 401; der Akteur erfährt dasselbe wie bei 2a. Es ändert sich nichts.
- 3b · Falls der Akteur an einem anderen Gerät noch angemeldet ist und glauben könnte, er sei überall abgemeldet, dann antwortet das System mit 200; der Akteur erfährt, dass er hier abgemeldet ist und sich zum Weiterarbeiten neu anmeldet, z. B. „Sie sind hier abgemeldet. Zum Weiterarbeiten melden Sie sich bitte neu an.“ Der Text klingt nicht so, als wären alle seine Anmeldungen beendet. In der Antwort steht nichts über seine Arbeit und kein Zugangsschlüssel. · mehr, weil: sonst lässt er das andere Gerät offen, und dort kann jemand in seinem Namen weiterarbeiten

<!-- Der Satz nennt den Bedarf, nicht die genaue Lösung. Verlangt er mehr als den Standard des Frameworks, steht der Grund dabei: „· mehr, weil: <Grund>“. „einstellbar“ steht immer zuletzt.
Was nur eine Oberfläche erfüllen kann (z. B. wo etwas steht oder wie es aussieht), gehört nicht ins Blatt. -->

## Bewusst nicht behandelt

- 1a · Der Akteur vergisst das Abmelden oder schließt nur das Programm · gar nicht · Das System kann nicht erkennen, dass er geht; das Ende nach 10 Stunden (UC-01) begrenzt den Schaden nur. Dass Schließen kein Abmelden ist, muss die Stadt allen Benutzern sagen.
- 1b · Eine Eingabe war noch nicht gespeichert und ist weg · gar nicht · Das System kennt sie nicht; warnen kann nur das Programm, das er bedient.
- 1c · Das Abmelden kommt nicht an, z. B. weil die Verbindung weg ist · gar nicht · Das System sieht den Aufruf nicht; die Anmeldung endet dann nach 10 Stunden (UC-01).
- 1d · Der Akteur glaubt, seine Arbeit sei abgegeben, sie ist es aber nicht · gar nicht · Das System erkennt es beim Abmelden nicht; ob etwas angekommen ist, sagt die Bestätigung beim Abgeben (UC-10, UC-15).
- 2d · Zwei Abmeldungen derselben Anmeldung laufen zugleich, oder sie läuft gerade von selbst ab, während das Abmelden läuft · gar nicht · Es kommt selten vor; das Ende rückt höchstens um die Dauer eines Aufrufs nach hinten, und die Anmeldung lebt nicht wieder auf.
- 2e · Ein anderer Aufruf mit derselben Anmeldung läuft noch, wenn der Akteur sich abmeldet · gar nicht · Es kommt selten vor; der Aufruf wird fertig, neue Aufrufe werden abgelehnt.
- 2f · Das Framework hält von selbst fest, wann die Anmeldung zuletzt geändert wurde · gar nicht · Es schadet niemandem; das Produkt zeigt die Angabe nirgends.
- 3c · Auf dem Bildschirm stehen noch Daten · gar nicht · Das System kann den Bildschirm nicht leeren; das muss das Programm tun, das er bedient.

<!-- Was hier steht, wird nicht gebaut und nicht getestet. Die Person hat es so gewählt.
später: Es kommt mit einem neuen kleinen Workshop. gar nicht: Der Standard des Frameworks genügt.
Gibt es nichts: „Nichts.“ -->

## Regeln

Keine.

<!-- Nur Regeln des Fachs, die auch ohne die App gelten. Gibt es keine: „Keine.“ -->

## Entscheidungen

Keine offenen Entscheidungen.

<!-- Vorschlag 1 ist der Standard des Frameworks, wenn es einen gibt. Bei den anderen steht unter „Was daraus folgt“, was zusätzlich entsteht.
Keine Entscheidungen offen → „Keine offenen Entscheidungen.“ -->

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Status |
|---|---|---|---|---|---|
| S1 | POST /api/logout | Beendet die Anmeldung, zu der der mitgeschickte Zugangsschlüssel gehört, und bestätigt es. Eingabe: keine außer dem Zugangsschlüssel. Antwort: `{"message": "…"}` mit dem deutschen Text aus 3b, ohne `data`; so antworten künftig alle Endpunkte, die nur einen Text zurückgeben. Dazu gehört: Bei allen Endpunkten gilt als Anmeldung nur noch der Zugangsschlüssel (2g); die Tests von UC-01 laufen danach noch einmal. | 200 | 2a, 2b, 2c, 2g, 3a, 3b | GRÜN |

<!-- Ein Schritt = genau ein REST-Endpunkt. Reihenfolge: jeder Schritt baut nur auf früheren auf.
In der Spalte „Fälle“ stehen auch die Nummern aus „Andere Wege“. -->

<!-- Für die Tests:
- Das Ende steht auf volle Sekunden, und genau zum Ende gilt ein Zugangsschlüssel noch (UC-01, 4b). Steht die Uhr im Test still, wird er deshalb erst eine Sekunde nach dem Abmelden abgelehnt.
- Bei 2g muss das Cookie echt sein und mitgeschickt werden, sonst besteht der Test auch ohne die Änderung.
- Echte Zugangsschlüssel mitschicken und den gemerkten Benutzer vor jedem weiteren Aufruf im selben Test zurücksetzen.
- Kein Endpunkt zeigt das Ende einer Anmeldung; geprüft wird es in der Datenbank. -->

## Offene Punkte

<!-- Von Analyst, Bauer oder Prüfer ergänzt, wenn etwas fehlt oder strittig ist. Format:
- O1 · S<n> · <Fälle/Funde> | – · <was offen ist>
  **Wahl (Person):**
Weicht ein bestehendes Blatt von dem ab, was nach einem neuen Workshop auf dem Whiteboard gilt, schreibt der Analyst:
- O2 · S<n> · <Fälle> | – · Abweichung · Blatt: <…>. Whiteboard: <…> (<Frage und Nummer>). Vorschlag: <…>.
  **Wahl (Person):**
  **Eingearbeitet (Analyst):**
Ein Punkt des Prüfers aus der Durchsicht vor dem Bauen hat dieselben Felder:
- O3 · S<n> · <Fälle> | – · Durchsicht · <kein klarer Test | Widerspruch | fehlt | zu streng> · Blatt: <…>. <…>. Vorschlag: <…>.
-->
- O1 · S1 · 2b, 3d · Durchsicht · kein klarer Test · Blatt: In 2b kann das System das neue Ende nicht speichern. In 3d misslingt das Beenden. Da das Beenden allein im Speichern des neuen Endes besteht, fehlt für 3d ein eigener Auslöser. Beide Tests würden denselben Fehler und dieselbe Antwort mit 500 prüfen. Vorschlag: In Ablauf 3 ergänzen „Erst wenn das neue Ende gespeichert ist, bestätigt das System die Abmeldung.“ In 2b ergänzen „Der Akteur erhält keine Abmeldebestätigung.“ 3d unter „Fälle“ und in der Zeile S1 streichen.
  **Wahl (Person):** übernehmen
  **Eingearbeitet (Analyst):** Ablauf 3, Fall 2b, Fall 3d gestrichen, Schritte S1 „Fälle“ · wieder offen: –

## Abnahme

**Woran es die Benutzer merken:**

- Sachbearbeiter · Ich melde mich um 16:15 Uhr ab und lese, dass ich hier abgemeldet bin und mich zum Weiterarbeiten neu anmelden soll.
- Sachbearbeiter · Versucht danach jemand, mit demselben Zugangsschlüssel weiterzuarbeiten, wird er abgelehnt und sieht nichts von meinem Konto.
- Sachbearbeiter · Melde ich mich danach neu an, sehe ich mit dem neuen Zugangsschlüssel mein Konto mit Name und Rolle wie vorher, und der alte wird weiter abgelehnt.
- Teamleiter · Ich melde mich um 16:15 Uhr nur mit meinem Zugangsschlüssel ab, ohne weitere Angaben, und bekomme einen deutschen Satz, dass ich hier abgemeldet bin und mich zum Weiterarbeiten neu anmelde.
- Teamleiter · Ruft danach jemand an meinem Rechner mit demselben Zugangsschlüssel mein Konto ab, wird er abgelehnt und bekommt meine Daten nicht.
- Teamleiter · Bin ich zweimal angemeldet und melde nur die eine Anmeldung ab, sehe ich mit dem anderen Zugangsschlüssel weiter meine Daten.
- Abteilungsleiter · Ich melde mich um 16:30 Uhr ohne weitere Angaben ab und bekomme sofort den Satz, dass ich hier abgemeldet bin.
- Abteilungsleiter · Ruft danach jemand an meinem Rechner mit demselben Zugangsschlüssel mein Konto ab, bekommt er keine Angaben daraus.
- Abteilungsleiter · Melde ich mich am nächsten Morgen neu an, sehe ich mit dem neuen Zugangsschlüssel wieder mein Konto, und der vom Vortag wird weiter abgelehnt.
- Fachstellen · Ich melde mich vor dem Ortstermin ab und lese, dass ich hier abgemeldet bin; mit meinem alten Zugangsschlüssel kommt danach niemand mehr an mein Konto.
- Fachstellen · Ich bin zweimal angemeldet und melde mich mit dem ersten Zugangsschlüssel ab; mit dem zweiten arbeite ich weiter und werde nicht aus der Prüfung gerissen.
- Fachstellen · Ich komme vom Ortstermin zurück und melde mich neu an; der neue Zugangsschlüssel gilt, der alte nicht mehr.
- Entwurfsverfasser · Ich melde mich im Büro ab und lese, dass ich hier abgemeldet bin und mich zum Weiterarbeiten neu anmelde; mit demselben Zugangsschlüssel geht danach nichts mehr.
- Entwurfsverfasser · Ich bin im Büro und auf der Baustelle angemeldet und melde mich nur im Büro ab; auf der Baustelle sehe ich weiter mein Konto.
- Entwurfsverfasser · Ich habe das Abmelden vergessen und hole es am nächsten Tag nach: Ich lese, dass ich nicht angemeldet bin; danach melde ich mich neu an und sehe wieder mein Konto.
- Administration · Ich melde mich nach meiner Aufgabe ohne weitere Angaben ab und lese, dass ich hier abgemeldet bin und mich zum Weiterarbeiten neu anmelden muss; mit demselben Zugangsschlüssel kommt danach niemand mehr an mein Konto.
- Administration · Ich bin zweimal angemeldet und melde mich mit dem ersten Zugangsschlüssel ab: Der erste wird abgelehnt, mit dem zweiten sehe ich weiter mein Konto.
- Administration · Ich melde mich nach dem Abmelden neu an und sehe mit dem neuen Zugangsschlüssel mein Konto mit derselben Rolle wie vorher; der alte wird weiter abgelehnt.

<!-- Die Person spielt diese Sätze bei der Abnahme durch, dazu den normalen Ablauf, die anderen Wege und einige Fälle. -->

**Durchlauf (Person):**
