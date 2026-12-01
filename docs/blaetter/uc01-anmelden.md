# UC-01 — Anmelden

- **Use Case:** UC-01 · Anmelden
- **Baut auf:** nichts
- **Risiko:** hoch
- **Status:** fertig
- **Code:** `api/routes/api.php`, `api/app/Http/Controllers/AuthController.php`, `api/app/Http/Requests/LoginRequest.php`, `api/app/Models/User.php`, `api/database/migrations/0001_01_01_000000_create_users_table.php`, `api/database/factories/UserFactory.php`

## Kurz gesagt

Wer ein Konto hat, kann sich mit E-Mail-Adresse und Passwort anmelden. Bei Erfolg erhält die Person ein Zugangstoken. Damit weist sie sich bei späteren Anfragen aus.

## Eine kleine Geschichte

Nora arbeitet bei der Bauaufsicht. Heute will sie einen neu eingegangenen Bauantrag prüfen. Sie meldet sich mit ihrer dienstlichen E-Mail-Adresse und ihrem Passwort an. Danach erkennt der Dienst Nora bei ihrer nächsten Anfrage wieder.

## Wer will was?

- **Wer:** Entwurfsverfasser, Bauaufsicht, Fachstelle und Administration.
- **Ziel:** Ein Zugangstoken für das eigene Konto erhalten.
- **Auslöser:** Die Person möchte eine geschützte Funktion nutzen.
- **Vorher:** Für den Erfolg braucht die Person ein aktives Konto und die passenden Zugangsdaten. Die Anmeldung selbst ist ohne Token erreichbar. Die Verwaltung der Konten gehört zu UC-02.
- **Nachher (Erfolg):** Das neue Token gehört zum angemeldeten Konto. Die Person kann es im Anfragekopf als `Authorization: Bearer <Token>` mitsenden.
- **Nachher (Fehler):** Konten und vorhandene Token bleiben unverändert. Die Antwort enthält kein Zugangstoken.

## Der normale Ablauf

1. Die Person sendet ihre E-Mail-Adresse und ihr Passwort an die API.
2. Das System prüft, ob die Anfrage beide Angaben in gültiger Form enthält.
3. Das System sucht das Konto zur E-Mail-Adresse und prüft das Passwort.
4. Das System prüft, ob das Konto aktiv ist.
5. Das System ersetzt alle bisherigen Token dieses Kontos durch ein neues Token und gibt es im JSON-Feld `token` zurück.

## Was schiefgehen kann

- **2a** Die E-Mail-Adresse fehlt oder ist ungültig. Das System meldet einen Eingabefehler.
- **2b** Das Passwort fehlt, ist leer oder ist kein Text. Das System meldet einen Eingabefehler.
- **3a** Zur E-Mail-Adresse gibt es kein Konto. Das System lehnt die Anmeldung ab.
- **3b** Das Passwort passt nicht zum Konto. Das System lehnt die Anmeldung ab.
- **4a** Das Konto ist deaktiviert. Das System lehnt die Anmeldung auch bei richtigem Passwort ab.

Bei 3a, 3b und 4a antwortet die API mit HTTP 401 und `{"message":"Anmeldung fehlgeschlagen."}`. Aus der Antwort lässt sich weder die Existenz noch der Zustand eines Kontos ablesen.

## Regeln, die hier gelten

### BR-001 · Nur wer die zum Konto gehörende E-Mail-Adresse und das passende Passwort angibt, darf ein Zugangstoken erhalten. (neu)

- 🚫 Blockiert → Die API weist die Anmeldung bei unbekannter Adresse oder falschem Passwort zurück.
- **Warum:** Mit dem Token kann sich jemand bei späteren Anfragen als Inhaber des Kontos ausweisen.
- **Kann sich ändern:** nein → im Code
- **Fälle:** 3a, 3b
- **Geprüft in:** `api/app/Http/Controllers/AuthController.php`, `AuthController::login`

### BR-002 · Nur ein aktives Konto darf ein neues Zugangstoken erhalten. (neu)

- 🚫 Blockiert → Die API weist die Anmeldung mit einem deaktivierten Konto zurück.
- **Warum:** Mit der Deaktivierung durch die Administration endet die Möglichkeit, sich erneut anzumelden.
- **Kann sich ändern:** nein → im Code
- **Fälle:** 4a
- **Geprüft in:** `api/app/Http/Controllers/AuthController.php`, `AuthController::login`

## Beispiele = Fertig, wenn …

Noras aktives Konto hat die Adresse `nora@example.org`.

**BR-001 · Nachweis für das eigene Konto**

- ✅ Nora meldet sich zum ersten Mal mit ihren richtigen Daten an. Sie erhält HTTP 200. Genau ein Token entsteht für ihr Konto. Mit dem zurückgegebenen Token liefert der vorhandene Endpunkt `GET /api/user` Noras Konto (HTTP 200).
- ❌ **3a** Nora gibt die unbekannte Adresse `niemand@example.org` ein. Die API antwortet mit HTTP 401. Der Tokenbestand bleibt gleich.
- ❌ **3b** Nora gibt zu ihrer eigenen Adresse ein falsches Passwort ein. Die API antwortet mit HTTP 401. Der Tokenbestand bleibt gleich.

**BR-002 · Deaktiviertes Konto**

- ❌ **4a** Noras Konto wurde deaktiviert. Sie gibt ihre richtigen Zugangsdaten ein. Die API antwortet mit HTTP 401. Der Tokenbestand bleibt gleich.

**Eingabe und erneute Anmeldung**

- ❌ **2a** Nora sendet `nora@` als Adresse und ihr richtiges Passwort. Die API antwortet mit HTTP 422, einer Nachricht in `message` und dem Feldfehler in `errors.email`. Der Tokenbestand bleibt gleich.
- ❌ **2b** Nora sendet ihre Adresse und lässt das Feld `password` weg. Die API antwortet mit HTTP 422, einer Nachricht in `message` und dem Feldfehler in `errors.password`. Der Tokenbestand bleibt gleich.
- ✅ Nora hat bereits ein Token und meldet sich erneut erfolgreich an. Sie erhält HTTP 200 und ein neues Token. Für Noras Konto ist anschließend nur das neue Token gültig.

## Entscheidungen

### E1 · S1 · Wie ruft der Client die Anmeldung auf und wie erhält er das Token?

**Warum sich die Frage stellt:** Es gibt bereits einen geschützten Lesezugriff unter `/api/user`. Für das Ausstellen eines Tokens fehlt ein Vorbild. Beide Vorschläge erwarten die JSON-Felder `email` und `password`.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | `POST /api/login` liefert HTTP 200 und `{"token":"…"}`. | Der Pfad benennt die Handlung. Der Client liest das Token aus einem Feld. |
| 2 | `POST /api/tokens` liefert HTTP 201 und `{"access_token":"…","token_type":"Bearer"}`. | Der Pfad benennt das neu erzeugte Token. Der Client erhält auch den Typ für den Anfragekopf. |

**Wahl (Person):** E1 · S1 mit Vorschlag 1

### E2 · S1 · Wie meldet die API eine fehlerhafte Eingabe oder eine abgelehnte Anmeldung?

**Warum sich die Frage stellt:** Für die Anmeldung braucht der Client eine verlässliche Fehlerantwort. Beide Vorschläge unterscheiden fehlerhafte Eingaben von erfolglosen Anmeldeversuchen.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Eingabefehler liefern HTTP 422 mit `message` und Meldungen je Feld in `errors`. Eine abgelehnte Anmeldung liefert HTTP 401 mit `{"message":"Anmeldung fehlgeschlagen."}`. | Der Client kann gezielt das betroffene Feld anzeigen. |
| 2 | Eingabefehler liefern HTTP 400 mit `{"message":"Eingabe ungültig."}`. Eine abgelehnte Anmeldung liefert HTTP 401 mit `{"message":"Anmeldung fehlgeschlagen."}`. | Für jeden Fehler genügt dem Client ein Nachrichtenfeld. |

**Wahl (Person):** E2 · S1 Vorschlag 1

### E3 · S1 · Was geschieht mit früheren Token bei erneuter Anmeldung?

**Warum sich die Frage stellt:** Nora kann sich von mehreren Geräten aus anmelden. Ihre Wahl bestimmt, ob ein früher angemeldetes Gerät weiter Zugriff hat.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Jede erfolgreiche Anmeldung fügt ein Token hinzu. | Bereits angemeldete Geräte können ihre Token weiterverwenden. |
| 2 | Jede erfolgreiche Anmeldung ersetzt alle bisherigen Token dieses Kontos durch das neue. | Nur das zuletzt angemeldete Gerät behält Zugriff. |

**Wahl (Person):** E3 · S1 Vorschlag 2

### Vom Schreiber entschieden

| Was | Entscheidung | Warum |
|---|---|---|
| Zugangsdaten | Die Anmeldung verwendet die vorhandenen Kontofelder `email` und `password` und die Passwortprüfung von Laravel. | Die E-Mail-Adresse ist im Bestand eindeutig. Das Passwort liegt als Prüfwert vor. |
| Kontozustand | UC-01 führt das Merkmal für ein aktives Konto ein. Bestehende Konten gelten zunächst als aktiv. | Bisher kennt der Kontobestand keine Deaktivierung. UC-02 kann dasselbe Merkmal für die Verwaltung nutzen. |
| Token | Sanctum übernimmt das Ausstellen und Prüfen. Für die Laufzeit gilt die vorhandene Sanctum-Einstellung. | Der geschützte Endpunkt verwendet bereits Sanctum. |

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Beispiele | Status |
|---|---|---|---|---|---|---|
| S1 | `POST /api/login` | Prüft `email`, `password` und Kontozustand und ersetzt alle bisherigen Token des Kontos durch ein neues. | 200 | 2a, 2b, 3a, 3b, 4a | 7 | GRÜN |

**Nicht abgedeckt:** Alle aufgeführten Fälle sind S1 zugeordnet.

## Offene Punkte

Keine.

## Abnahme

**Durchlauf (Person):** Abnahme ok
