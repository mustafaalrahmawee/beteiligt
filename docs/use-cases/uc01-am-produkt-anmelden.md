# UC-01 — Am Produkt anmelden

- **Wer:** Sachbearbeiter, Teamleiter, Abteilungsleiter, Fachstellen, Entwurfsverfasser, Administration
- **Ziel:** Er kann mit seiner Rolle arbeiten.
- **Vorher:** Der Akteur hat ein eigenes Benutzerkonto.
- **Nachher:** Zu seinem Benutzerkonto ist eine Anmeldung mit Beginn und Ende gespeichert; am Benutzerkonto selbst ändert sich nichts. Im Test bleibt der Beginn jeder Anmeldung dauerhaft gespeichert. Ob das im echten Betrieb erlaubt ist, klärt die Stadt vor dem echten Start mit dem Datenschutzbeauftragten und dem Personalrat.
- **Daten:** Benutzerkonto, neu: Name, E-Mail-Adresse, Passwort, Rolle · Rolle, neu: ihr Name · Anmeldung, neu: Benutzerkonto, Beginn, Ende
- **Bei Fehler:** Es entsteht keine Anmeldung, und an Benutzerkonto und laufenden Anmeldungen ändert sich nichts.
- **Nutzt:**
  - `api/app/Models/User.php` · `User.createToken` (kommt aus `HasApiTokens`, nimmt das Ende der Anmeldung entgegen) · Benutzerkonto, noch ohne Rolle; das Passwort ist in Antworten verborgen
  - `api/routes/api.php` · `GET /api/user`, verlangt schon eine gültige Anmeldung
  - `api/bootstrap/app.php` · 401 statt Umleitung, Fehler unter `/api` als JSON
  - `api/config/auth.php`, `api/config/sanctum.php` · Einstellungen zum Prüfen des Passworts und zu den Anmeldungen
  - `api/database/migrations/0001_01_01_000000_create_users_table.php` · speichert das Benutzerkonto, noch ohne Rolle
  - `api/database/migrations/2026_12_22_174957_create_personal_access_tokens_table.php` · speichert Benutzerkonto, Beginn und Ende jeder Anmeldung; das Ende darf dort noch leer sein
  - `api/database/factories/UserFactory.php`, `api/database/seeders/DatabaseSeeder.php` · Konten für Tests und lokal, noch ohne Rolle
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

1. Der Akteur gibt seine E-Mail-Adresse und sein Passwort an.
2. Das System stellt fest, dass die Angaben zu einem Benutzerkonto passen, und kennt damit seine Rolle; der Akteur wählt sie nicht. Schreibweisen der E-Mail-Adresse, die sich nur in Groß- und Kleinschreibung oder in Akzenten unterscheiden, gelten dabei als dieselbe E-Mail-Adresse. · mehr, weil: das Ziel ist das Arbeiten mit der eigenen Rolle, und der Standard kennt keine Rolle
3. Das System meldet ihn für eine feste Zeit an und nennt ihm seinen Namen, seine Rolle, den Zugangsschlüssel für die nächsten Aufrufe und bis wann die Anmeldung gilt, als Zeitpunkt mit Datum, Uhrzeit und Zeitzone. Die Zeit ist für alle sechs Gruppen gleich. Der Akteur kann mehrere Anmeldungen zugleich haben. · mehr, weil: nur wenn das Ende genannt ist, kann ein Programm ihn warnen, bevor die Anmeldung mitten in der Arbeit endet und seine Eingabe verloren geht · einstellbar: 10 Stunden
4. Der Akteur schickt den Zugangsschlüssel bei jedem weiteren Aufruf mit; das System erkennt ihn und seine Rolle daran wieder. Fragt er sein eigenes Benutzerkonto ab, nennt das System ihm Name, E-Mail-Adresse und Rolle, nie das Passwort. Wann eine Anmeldung zuletzt benutzt wurde, speichert das System nicht. · mehr, weil: der Standard speichert es bei jedem Aufruf; niemand braucht es, und es ist eine Angabe über Beschäftigte

<!-- Das Ziel ist nach Schritt 3 erreicht. Schritt 4 bleibt, weil sich der Use Case ohne Wiedererkennen nicht nutzen lässt. -->

## Andere Wege

Keine.

<!-- Wege, die das Ziel auch erreichen. Wird das Ziel nicht erreicht, steht es unter „Fälle“.
Die Buchstaben laufen mit „Fälle“ gemeinsam; jede Nummer kommt im Blatt nur einmal vor. Gibt es keine: „Keine.“ -->

## Fälle

- 1a · Falls die E-Mail-Adresse oder das Passwort nicht stimmt, dann antwortet das System mit 401; der Akteur erfährt, dass er nicht angemeldet ist, weil E-Mail-Adresse oder Passwort nicht stimmt, dass er beides prüfen und es noch einmal versuchen kann und sich sonst an die Administration wendet, mit ihrer E-Mail-Adresse. Der Versuch zählt als Fehlversuch (2b). · mehr, weil: es kommt oft vor, und der Standard sagt es nur auf Englisch und ohne nächsten Schritt · einstellbar: E-Mail-Adresse der Administration, im Test die erfundene administration@example.com
- 1d · Falls die E-Mail-Adresse oder das Passwort fehlt, eine der beiden Angaben keine Zeichenkette ist (z. B. eine Zahl oder eine Liste) oder die E-Mail-Adresse nicht die Form einer E-Mail-Adresse hat, dann antwortet das System mit 422; der Akteur erfährt, welche Angabe fehlt oder keine Zeichenkette ist oder dass die E-Mail-Adresse nicht die richtige Form hat. Das gilt zuerst, auch wenn schon eine Sperre nach 2b läuft. Der Versuch zählt nicht als Fehlversuch (2b).
- 2a · Falls es zu der E-Mail-Adresse kein Benutzerkonto gibt, dann antwortet das System mit 401; der Akteur erfährt dasselbe wie bei 1a und nicht, dass es kein Benutzerkonto gibt. Der Versuch zählt als Fehlversuch (2b).
- 2b · Falls beide Angaben da sind und die richtige Form haben (sonst gilt 1d) und es zu der E-Mail-Adresse von derselben Netzadresse aus (der Adresse, von der die Aufrufe kommen) schon zu viele Fehlversuche gab, dann antwortet das System mit 429, auch wenn das Passwort jetzt stimmt; der Akteur erfährt, dass es zu viele Versuche waren, in wie vielen Sekunden er es wieder versuchen kann und dass er sich sonst an die Administration wendet, mit ihrer E-Mail-Adresse. Die Sperre endet von selbst, spätestens nach der eingestellten Zeit ab dem ersten Fehlversuch. Schreibweisen der E-Mail-Adresse, die sich nur in Groß- und Kleinschreibung oder in Akzenten unterscheiden, zählen zusammen; eine gelungene Anmeldung setzt die Zählung auf null. Für Versuche, die im selben Augenblick eintreffen, ist nichts zugesichert. · mehr, weil: sonst kann jemand beliebig viele Passwörter durchprobieren; für den Start genügt diese Bremse, wenn Passwörter eine Mindestlänge bekommen (UC-02, UC-34) · einstellbar: 5 Fehlversuche, 1 Minute
- 2c · Falls jemand an der Ablehnung erkennen will, ob es zu einer E-Mail-Adresse ein Benutzerkonto gibt, dann antwortet das System mit 401, mit demselben Text und frühestens nach derselben Mindestdauer, ob nur das Passwort falsch ist oder es zu der E-Mail-Adresse kein Benutzerkonto gibt; er erfährt es nicht. Auch 2b greift bei einer unbekannten E-Mail-Adresse genauso. · mehr, weil: sonst lassen sich Konten erraten, und die voreingestellte Mindestdauer von 0,2 Sekunden ist kürzer als ein Passwortvergleich (0,23 bis 0,29 Sekunden) · einstellbar: 0,5 Sekunden Mindestdauer
- 2d · Falls der Akteur wie bei 1a oder 2a abgewiesen wird und nicht weiß, woran es liegt, dann antwortet das System mit 401; der Akteur erfährt mit dem Text aus 1a, was er jetzt tun kann, aber nicht den genauen Grund, damit 2c gilt.
- 4b · Falls jemand einen Zugangsschlüssel nach dem Ende der Anmeldung benutzt, dann antwortet das System mit 401; er erfährt dasselbe wie bei 4e. Genau zum Endzeitpunkt gilt der Zugangsschlüssel noch, danach nicht mehr: Endet die Anmeldung um 18:00:00 Uhr, wird er um 18:00:00 Uhr noch angenommen und um 18:00:01 Uhr abgelehnt. Das Ende steht seit dem Anmelden fest: Weitere Aufrufe verlängern es nicht, und eine geänderte Einstellung gilt nur für neue Anmeldungen. · mehr, weil: der Standard kennt kein Ende, und wer den Zugangsschlüssel hat, käme immer hinein
- 4c · Falls die Rolle geändert wird, während der Akteur angemeldet ist, dann antwortet das System mit 200; der Akteur erfährt ab dem nächsten Aufruf seine neue Rolle, und nur noch sie gilt. Die Anmeldung läuft weiter.
- 4d · Falls die Anmeldung mitten in der Arbeit endet, dann antwortet das System auf den nächsten Aufruf mit 401; der Akteur erfährt dasselbe wie bei 4e. Der Aufruf ist nicht ausgeführt, und nichts ist halb gespeichert.
- 4e · Falls die Anmeldung schon abgelaufen ist, wenn der Akteur wiederkommt, z. B. am nächsten Morgen, dann antwortet das System mit 401; der Akteur erfährt, dass er nicht angemeldet ist, dass der Aufruf nicht ausgeführt wurde und dass er sich neu anmelden muss. Den Grund „abgelaufen“ erfährt er nicht. · mehr, weil: es kommt oft vor, und der englische Text des Standards sagt ihm nicht, was zu tun ist
- 4f · Falls ein Aufruf ohne gültigen Zugangsschlüssel kommt, bei jedem Endpunkt unter `/api` außer dem Anmelden, dann antwortet das System mit 401; der Akteur erfährt dasselbe wie bei 4e. · mehr, weil: im Standard ist ein Endpunkt offen, bei dem die Anmeldepflicht vergessen wurde, und jeder könnte fremde Daten sehen

<!-- Der Satz nennt den Bedarf, nicht die genaue Lösung. Verlangt er mehr als den Standard des Frameworks, steht der Grund dabei: „· mehr, weil: <Grund>“. „einstellbar“ steht immer zuletzt.
Was nur eine Oberfläche erfüllen kann (z. B. wo etwas steht oder wie es aussieht), gehört nicht ins Blatt. -->

## Bewusst nicht behandelt

- 1b · Jemand meldet sich mit den richtigen Zugangsdaten eines anderen an · gar nicht · Das System kann es nicht erkennen; das Weitergeben von Passwörtern muss die Stadt untersagen. Einen zweiten Nachweis gibt es nicht; ob einer nötig ist, fragt die Stadt vor dem echten Start ihre IT-Sicherheit und ihren Datenschutz, ebenso, ob sie andere Werte für 2b und für die Dauer der Anmeldung vorgeben.
- 1c · Der Aufruf geht unverschlüsselt durchs Netz · gar nicht · Das Produkt kann es nicht erzwingen, das macht der Server davor; es ist eine Bedingung für den echten Start und nicht erledigt.
- 2e · Ein Fremder verbraucht mit Absicht die Versuche eines anderen · gar nicht · Es kommt selten vor und geht nur aus demselben Netz; jede Sperre endet von selbst (2b), er kann sie aber wiederholen.
- 2f · Die Fehlversuche des einen sperren andere im selben Netz mit aus · gar nicht · Das kommt nicht mehr vor, weil je E-Mail-Adresse und Netzadresse zusammen gezählt wird. Bedingung im Betrieb: Der Server davor ist im Produkt als vertraut eingetragen, sonst haben alle dieselbe Netzadresse.
- 2g · Das System kann die Angaben gerade nicht prüfen, z. B. weil die Datenbank ausgefallen ist · gar nicht · Es kommt selten vor, und der Standard genügt: 500, nach der Vorgabe für alle Use Cases mit einer deutschen Meldung.
- 3a · Der Akteur ist im Konto eines anderen und merkt es nicht · gar nicht · Das System kann es nicht erkennen; in der Antwort stehen Name und Rolle, daran kann er es merken.
- 4a · Ein anderer benutzt die laufende Anmeldung · gar nicht · Das System kann nicht erkennen, wer den Zugangsschlüssel benutzt; das Ende der Anmeldung begrenzt den Schaden nur, sofort hilft nur Abmelden (UC-62).

<!-- Was hier steht, wird nicht gebaut und nicht getestet. Die Person hat es so gewählt.
später: Es kommt mit einem neuen kleinen Workshop. gar nicht: Der Standard des Frameworks genügt.
Gibt es nichts: „Nichts.“ -->

## Regeln

Keine.

<!-- Nur Regeln des Fachs, die auch ohne die App gelten. Gibt es keine: „Keine.“ -->

## Entscheidungen

### E1 · S1 · Mit welchem Statuscode antwortet das System, wenn das Anmelden gelingt?
**Warum sich die Frage stellt:** Es ist der erste Endpunkt, der etwas anlegt; ein Muster gibt es noch nicht. Kein Benutzer braucht mehr als den Standard.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Standard: Das Framework nimmt 200, wenn ein Endpunkt Angaben zurückgibt. · S1 · Erfolg: 200 | Nichts zusätzlich, gleich wie `GET /api/user`. Der Statuscode sagt nicht, dass etwas Neues gespeichert ist. Endpunkte, die ein neu angelegtes Ding selbst zurückgeben, beantwortet das Framework später trotzdem von sich aus mit 201. |

**Wahl (Person):** 1: 200.

### E2 · S1 · Mit welchem Statuscode lehnt das System falsche Zugangsdaten ab?
**Warum sich die Frage stellt:** Das Framework legt es nicht fest, 401 und 422 sind beide üblich. Der Akteur liest in beiden Fällen denselben Text; den Unterschied merkt nur das Programm, das er benutzt. Kein Benutzer braucht das eine oder das andere.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Ablehnung als „nicht angemeldet“, Vorschlag des Entwicklers. · 1a: 401 · 2a: 401 · 2c: 401 · 2d: 401 | Ein Programm unterscheidet am Statuscode, ob eine Angabe fehlt (1d, 422) oder ob die Zugangsdaten nicht stimmen. 401 hat dann zwei Texte: beim Anmelden den aus 1a, sonst den aus 4e. |

**Wahl (Person):** 1: 401, wie der Entwickler vorschlägt.

### E3 · Welche Form haben die Antworten beim Erfolg?
**Warum sich die Frage stellt:** Die Form wird das Muster für alle weiteren Endpunkte, und wer ein Programm für das Produkt baut, richtet sich danach. Kein Benutzer braucht mehr als den Standard. Fehler haben bei beiden Vorschlägen die Form des Frameworks: `message`, bei Eingabefehlern dazu `errors`.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 2 | Alle Angaben stehen unter `data`; das Framework hat dafür ein fertiges Mittel. · S1 · Antwort: `{"data": {"name": "…", "role": "Sachbearbeiter", "token": "…", "expires_at": "…"}}` · S2 · Antwort: das Benutzerkonto unter `data`, mit den Angaben wie heute, dazu `role` | Eine eigene Klasse für jede Art von Antwort, hier zwei, und `GET /api/user` wird geändert. Listen und einzelne Dinge haben später dieselbe Form. |

**Wahl (Person):** 2: Alles unter `data`.

<!-- Vorschlag 1 ist der Standard des Frameworks, wenn es einen gibt. Bei den anderen steht unter „Was daraus folgt“, was zusätzlich entsteht.
Keine Entscheidungen offen → „Keine offenen Entscheidungen.“ -->

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Status |
|---|---|---|---|---|---|
| S1 | POST /api/login | Prüft die Zugangsdaten, speichert die Anmeldung mit ihrem Ende und nennt Name, Rolle, Zugangsschlüssel und Ende. Eingabe: `email`, `password`. Antwort: `{"data": {"name": "…", "role": "Sachbearbeiter", "token": "…", "expires_at": "…"}}`. Die Rolle steht dort mit ihrem Namen aus „Daten“ in `docs/use-cases/use-cases.md`. Dazu gehören: die Rolle als Pflichtangabe am Benutzerkonto, sodass Speichern ohne Rolle oder mit einer anderen als den sechs scheitert; das Ende als Pflichtangabe der Anmeldung; deutsche Meldungen, auch bei einem Fehler des Servers, einem unbekannten Pfad und einer falschen Methode; sechs Beispielkonten, je Rolle eines, mit bekanntem Passwort, nur für lokal und Test. S1 darf von leeren Tabellen ausgehen: Es gibt nur Testdaten; sie werden neu eingespielt, übernommen wird nichts. | 200 | 1a, 1d, 2a, 2b, 2c, 2d | GRÜN |
| S2 | GET /api/user | Erkennt den Akteur am Zugangsschlüssel und zeigt ihm sein eigenes Benutzerkonto ohne Passwort. Eingabe: keine außer dem Zugangsschlüssel. Antwort: das Benutzerkonto unter `data`, mit den Angaben wie heute, dazu `role`. Den Endpunkt gibt es schon; er bleibt, damit sich Schritt 4 aufrufen lässt. Dazu gehören: die Anmeldepflicht einmal für alle Endpunkte unter `/api` außer POST /api/login; die deutsche Meldung aus 4e; nicht mehr speichern, wann eine Anmeldung zuletzt benutzt wurde. | 200 | 4b, 4c, 4d, 4e, 4f | GRÜN |

<!-- Ein Schritt = genau ein REST-Endpunkt. Reihenfolge: jeder Schritt baut nur auf früheren auf.
In der Spalte „Fälle“ stehen auch die Nummern aus „Andere Wege“. -->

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
- O1 · S1 · – · Durchsicht · fehlt · Blatt: Laut „Nutzt“ haben Benutzerkonten bisher keine Rolle und Anmeldungen dürfen ohne Ende gespeichert sein. S1 macht beides zur Pflicht. Nur für die Tests sind leere Tabellen zugesichert. Darf S1 von leeren Tabellen ausgehen? Falls bestehende Daten übernommen werden müssen, woher kommt die Rolle je Konto und welches Ende gilt für Anmeldungen ohne Ende?
  **Wahl (Person):** S1 darf von leeren Tabellen ausgehen. Es gibt nur Testdaten; sie werden neu eingespielt, übernommen wird nichts.
  **Eingearbeitet (Analyst):** Schritte, S1, „Was er tut“ · wieder offen: –

- O2 · S1 · 1a, 1d · Durchsicht · fehlt · Blatt: 1d nennt fehlende Angaben und eine ungültige E-Mail-Adresse. Bei einem Passwort als JSON-Zahl oder Liste bleibt offen, ob der Versuch als Fehlversuch zählt. Vorschlag: In 1d ergänzen, dass beide Angaben Zeichenketten sein müssen und ein falscher Datentyp ebenfalls zu 422 ohne Fehlversuch führt.
  **Wahl (Person):** übernehmen
  **Eingearbeitet (Analyst):** Fall 1d · wieder offen: –

- O3 · S1 · 1d, 2b, 2d · Durchsicht · Widerspruch · Blatt: Bei einer bereits gesperrten Kombination aus E-Mail-Adresse und Netzadresse und fehlendem Passwort verlangt 1d die Antwort 422 und 2b die Antwort 429. Auch 2d spricht allgemein von einer Ablehnung. Vorschlag: Zuerst gilt 1d, bei vollständigen und gültig geformten Angaben dann 2b. Der Text aus 2d gilt nur für 1a und 2a.
  **Wahl (Person):** übernehmen
  **Eingearbeitet (Analyst):** Fälle 1d, 2b und 2d · wieder offen: –

- O4 · S1 · 2b · Durchsicht · kein klarer Test · Blatt: Gleichzeitige Versuche zählen mit. Nach vier Fehlversuchen ist unklar, ob zwei gleichzeitig eintreffende falsche Passwörter beide noch wie in 1a abgelehnt werden dürfen. Vorschlag: Bei derselben E-Mail-Adresse und Netzadresse darf innerhalb der Minute nur einer der beiden Versuche als fünfter Fehlversuch die Antwort aus 1a bekommen. Der andere erhält 429.
  **Wahl (Person):** Anders als vorgeschlagen: Der Standard des Frameworks genügt. In 2b fällt „Gleichzeitige Versuche“ weg; für Versuche, die im selben Augenblick eintreffen, wird nichts zugesichert und nichts getestet. Grund: Die Sperre ist nur eine Bremse.
  **Eingearbeitet (Analyst):** Fall 2b · wieder offen: –

- O5 · S1 · 2c · Durchsicht · zu streng · Blatt: Die Ablehnungen müssen gleich lange dauern. Die Begründung erklärt die gemeinsame Mindestdauer, doch selbst bei gleicher Wartezeit schwankt die gemessene Antwortdauer. Vorschlag: Bei falschem Passwort und bei unbekannter E-Mail-Adresse gilt dieselbe einstellbare Mindestdauer von 0,5 Sekunden. Der Test prüft für beide Ablehnungen diese Untergrenze und denselben Statuscode und Text.
  **Wahl (Person):** übernehmen
  **Eingearbeitet (Analyst):** Fall 2c · wieder offen: –

- O6 · S1 · 1a, 2a, 2b · Durchsicht · kein klarer Test · Blatt: Die Abnahme verlangt eine erfolgreiche Anmeldung unabhängig von Groß- und Kleinschreibung. Unter „Daten“ zählen bei der Eindeutigkeit der E-Mail-Adresse auch Akzente nicht. Darf sich der Inhaber von `rene@example.com` mit `rené@example.com` und richtigem Passwort anmelden? Zählen beide Schreibweisen für 2b zusammen?
  **Wahl (Person):** Ja zu beidem: Schreibweisen, die sich nur in Groß- und Kleinschreibung oder in Akzenten unterscheiden, gelten beim Anmelden als dieselbe E-Mail-Adresse und zählen für 2b zusammen, wie es unter „Daten“ steht.
  **Eingearbeitet (Analyst):** Ablauf 2 und Fall 2b · wieder offen: –

- O7 · S2 · 4b · Durchsicht · kein klarer Test · Blatt: 4b verlangt 401 nach dem Ende. Für einen Aufruf genau zum mitgeteilten Endzeitpunkt ist offen, ob der Schlüssel noch gilt. Vorschlag: In 4b „ab dem Ende der Anmeldung“ schreiben. Endet sie um 18:00:00 Uhr, erhält der Akteur bereits um 18:00:00 Uhr die Antwort 401.
  **Wahl (Person):** Anders als vorgeschlagen: Es gilt der Standard des Frameworks. Der Analyst sieht dort nach, ob der Zugangsschlüssel genau zum Endzeitpunkt noch gilt, und schreibt es so in 4b.
  **Eingearbeitet (Analyst):** Fall 4b; nachgesehen in Sanctum 4.5.0 (`api/vendor/laravel/sanctum/src/Guard.php`) und ausprobiert: Zum Endzeitpunkt gilt der Zugangsschlüssel noch · wieder offen: –

- O8 · S1 · – · „Schritte“ verlangt, dass Speichern mit einer anderen als den sechs Rollen scheitert. Prüft das nur die Anwendung (Enum am Benutzerkonto) oder zusätzlich die Datenbank mit einer eigenen Regel? Ohne die Regel in der Datenbank nimmt sie eine falsche Rolle an, wenn jemand am Model vorbei speichert, z. B. mit SQL von Hand. Die Pflicht zur Rolle prüft die Datenbank in beiden Fällen.
  **Wahl (Person):** Wir müssen dies extra Regeln in Migration und DB entfernen, also nur bei Implementierung, wie in der Praxis bei IT Agentur, die mit Laravel arbeiten.

## Abnahme

**Woran es die Benutzer merken:**

- Sachbearbeiter · Ich melde mich um 8 Uhr nur mit E-Mail-Adresse und Passwort an und bekomme meinen Namen und die Rolle „Sachbearbeiter“ zurück, ohne eine Rolle zu wählen.
- Sachbearbeiter · Nach der Mittagspause und noch um 16:15 Uhr werde ich mit der Anmeldung vom Morgen erkannt, ohne mich neu anzumelden.
- Sachbearbeiter · Vertippe ich mich einmal beim Passwort, sagt mir eine deutsche Meldung, was ich tun soll, und mit dem richtigen Passwort bin ich gleich danach angemeldet.
- Teamleiter · Ich melde mich nur mit E-Mail-Adresse und Passwort an, wähle keine Rolle, und in der Antwort stehen mein Name und „Teamleiter“.
- Teamleiter · Ich melde mich um 07:45 Uhr an, und mein Zugangsschlüssel gilt um 16:15 Uhr noch, auch nach langen Pausen ohne Aufruf; am nächsten Morgen lehnt das System ihn ab und sagt mir auf Deutsch, dass ich mich neu anmelden muss.
- Teamleiter · Ich vertippe mich einmal beim Passwort, bekomme eine deutsche Meldung mit dem nächsten Schritt und komme gleich danach mit dem richtigen Passwort hinein.
- Abteilungsleiter · Ich melde mich nur mit E-Mail-Adresse und Passwort an, wähle keine Rolle und bekomme sofort meinen Namen und „Abteilungsleiter“ zurück.
- Abteilungsleiter · Ich melde mich an, lese drei Stunden Unterlagen zu einer Eskalation, und der nächste Aufruf geht ohne neues Anmelden.
- Abteilungsleiter · Ich vertippe mich beim Passwort, bekomme einen deutschen Satz, der mir sagt, was ich tun soll, und komme mit dem richtigen Passwort gleich danach hinein.
- Fachstellen · Ich melde mich morgens einmal mit meiner E-Mail-Adresse und meinem Passwort an und bekomme meinen eigenen Namen und die Rolle Fachstelle zurück.
- Fachstellen · Ich melde mich um 07:30 Uhr an, lese lange nur Pläne, ohne etwas aufzurufen, und um 16:00 Uhr klappt mein nächster Aufruf ohne neues Anmelden.
- Fachstellen · Ich vertippe mich einmal beim Passwort, bekomme einen deutschen Satz, der mir sagt, was ich tun soll, und komme gleich danach mit dem richtigen Passwort hinein.
- Entwurfsverfasser · Ich melde mich nur mit meiner E-Mail-Adresse, einmal groß und einmal klein geschrieben, und meinem Passwort an und bekomme beide Male meinen Namen und die Rolle Entwurfsverfasser zurück.
- Entwurfsverfasser · Ich gebe erst ein falsches Passwort an und lese auf Deutsch, dass ich E-Mail-Adresse und Passwort prüfen soll und an wen ich mich sonst wende; gleich danach komme ich mit dem richtigen Passwort hinein.
- Entwurfsverfasser · Nach zu vielen falschen Versuchen lese ich, wie viele Sekunden ich warten muss, und komme danach mit dem richtigen Passwort hinein, ohne jemanden anzurufen.
- Administration · Ich melde mich nur mit meiner E-Mail-Adresse und meinem Passwort an, und die Antwort nennt meinen Namen und die Rolle Administration, ohne dass ich eine Rolle angegeben habe.
- Administration · Nach fünf falschen Passwörtern wird auch das richtige abgelehnt, die Meldung nennt die Sekunden bis zum nächsten Versuch, und nach höchstens einer Minute komme ich mit dem richtigen Passwort hinein, ohne dass jemand eine Sperre aufhebt.
- Administration · Bei einem falschen Passwort und bei einer unbekannten E-Mail-Adresse kommt derselbe deutsche Text, und er sagt, was ich prüfen soll und an wen ich mich sonst wende.

<!-- Die Person spielt diese Sätze bei der Abnahme durch, dazu den normalen Ablauf, die anderen Wege und einige Fälle. -->

**Durchlauf (Person):**
