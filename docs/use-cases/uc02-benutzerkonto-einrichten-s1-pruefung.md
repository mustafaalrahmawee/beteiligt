# UC-02 · S1 — Prüfung

## Runde 1/3 · ROT

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg | `S1: Die Administration legt ein Konto an und verschickt die erste Einladung` | grün |
| 1b | `S1 / 1b: Alle anderen Rollen werden vor der Eingabeprüfung abgewiesen` | grün |
| 1e | `S1 / 1e: Eine vergebene Adresse bleibt auch mit anderer Schreibung und Akzent belegt` | grün |
| 1j | `S1 / 1j: Fehler zu jeder Angabe werden erklärt und Randabstände entfernt` | grün |
| 1k | `S1 / 1k: Mitgeschickte Systemangaben und ein fremd gesetztes Passwort fallen weg` | grün |
| 2a | `S1 / 2a: Bei zwei gleichzeitigen Aufrufen entstehen nur ein Konto und eine Einladung` | grün |
| 2e | `S1 / 2e: Fehler beim Speichern und Versenden ergeben 500 und ein Protokoll ohne Kontodaten` | rot – 200 und 201 statt 500, beide Abbrüche ohne Protokolleintrag. Einladungsdaten am Konto trotz fehlender Einladung. |
| 3b | `S1 / 3b: Die persönliche Einladung und die Bestätigung nennen das richtige Ende in deutscher Zeit` | rot – `2026-07-15T21:59:59Z` statt `2026-07-15T22:00:00Z` |
| 3c | `S1 / 3c: Nur bei der Rolle Fachstelle erscheint der Hinweis auf die fehlende Zuordnung` | grün |
| Vorgabe | `S1 / Vorgabe: Ohne gültige Anmeldung wird kein Konto angelegt` | grün |

**Ganze Suite:** rot – 46 grün, 2 rot (UC-02 S1, 2e und 3b). Alle 38 bisherigen Tests sind grün.

Bei 2a erreichen beide HTTP-Aufrufe den Punkt vor dem Speichern, bevor der erste schreibt. Der zweite bekommt 422. Bei 2e führen die simulierten Ausnahmen von Datenbank und Mailserver zu 500. Das Protokoll enthält jeweils Zeitpunkt, Fehlerart, Stelle und Nummer des Angemeldeten und keine der geprüften vertraulichen Angaben.

### Frühere Funde

–

### Neue Funde

- **P1** · `api/app/Http/Controllers/UserController.php:32` · 2e
  Gibt `save()` beim Anlegen `false` zurück, erstellt der Endpunkt trotzdem einen Schlüssel und verschickt eine Einladung für ein nicht gespeichertes Konto. Er antwortet mit 200. Der Abbruch fehlt im Protokoll.
  **Warum:** 2e verlangt bei gescheitertem Speichern 500 und einen Protokolleintrag. Laut `docs/use-cases/use-cases.md:136` gehört jede Einladung zu genau einem Konto. Das Muster für den Abbruch ohne Ausnahme steht in `api/app/Http/Controllers/AuthController.php:68–71`.
  **Behoben (Bauer):**
  **Bestätigt (Prüfer):**

- **P2** · `api/app/Http/Controllers/UserController.php:27–28` · 2e
  Das System speichert „zuletzt eingeladen am“ und „zuletzt eingeladen von“ schon mit dem Konto. Scheitert danach in Zeile 38 das Speichern des Schlüssels, bleiben beide Angaben gefüllt, obwohl es keine Einladung gibt.
  **Warum:** „Bei Fehler“ erlaubt bei 500 ein bereits gespeichertes Konto. Nach `docs/use-cases/use-cases.md:133` müssen beide Angaben leer bleiben, solange es keine Einladung gab.
  **Behoben (Bauer):**
  **Bestätigt (Prüfer):**

- **P3** · `api/app/Http/Controllers/UserController.php:42–44` · 2e
  Lehnt der Mailtransport die Nachricht vor dem Versand ohne Ausnahme ab (`send()` liefert `null`), bestätigt der Endpunkt den Versand mit 201. Der Fehler fehlt im Protokoll.
  **Warum:** 2e verlangt bei gescheitertem Versand 500 und einen Protokolleintrag. Die Ablehnung vor dem Versand ist in `api/vendor/symfony/mailer/Transport/AbstractTransport.php:84–88` vorgesehen. 3b gilt bei verschickter Einladung.
  **Behoben (Bauer):**
  **Bestätigt (Prüfer):**

- **P4** · `api/app/Http/Controllers/UserController.php:27`, `api/app/Http/Controllers/UserController.php:38–42`, `api/app/Http/Resources/InvitationResource.php:25` · 3b
  Konto, E-Mail und Antwort verwenden die Uhrzeit vor dem Speichern des Kontos. Der Schlüssel erhält seinen eigenen Ausstellungszeitpunkt danach. Im Test liegen die beiden Zeitpunkte eine Sekunde auseinander. Bei 24 Stunden Gültigkeit nennen E-Mail und Bestätigung in deutscher Zeit den 15.07.2026 um 23:59 Uhr. Die gespeicherte Einladung endet am 16.07.2026 um 00:00 Uhr.
  **Warum:** Nach `docs/use-cases/use-cases.md:136` ergibt sich das Ende aus dem Ausstellungszeitpunkt und der eingestellten Dauer. Diesen Zeitpunkt speichert `api/vendor/laravel/framework/src/Illuminate/Auth/Passwords/DatabaseTokenRepository.php:70`. Ablauf 3 und 3b verlangen das zutreffende Ende in E-Mail und Bestätigung.
  **Behoben (Bauer):**
  **Bestätigt (Prüfer):**

### Ergebnis

ROT — 8 Tests grün, 2 Tests rot, 4 Funde offen.

## Runde 2/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg | `S1: Die Administration legt ein Konto an und verschickt die erste Einladung` | grün |
| 1b | `S1 / 1b: Alle anderen Rollen werden vor der Eingabeprüfung abgewiesen` | grün |
| 1e | `S1 / 1e: Eine vergebene Adresse bleibt auch mit anderer Schreibung und Akzent belegt` | grün |
| 1j | `S1 / 1j: Fehler zu jeder Angabe werden erklärt und Randabstände entfernt` | grün |
| 1k | `S1 / 1k: Mitgeschickte Systemangaben und ein fremd gesetztes Passwort fallen weg` | grün |
| 2a | `S1 / 2a: Bei zwei gleichzeitigen Aufrufen entstehen nur ein Konto und eine Einladung` | grün |
| 2e | `S1 / 2e: Fehler beim Speichern und Versenden ergeben 500 und ein Protokoll ohne Kontodaten` | grün |
| 3b | `S1 / 3b: Die persönliche Einladung und die Bestätigung nennen das richtige Ende in deutscher Zeit` | grün |
| 3c | `S1 / 3c: Nur bei der Rolle Fachstelle erscheint der Hinweis auf die fehlende Zuordnung` | grün |
| Vorgabe | `S1 / Vorgabe: Ohne gültige Anmeldung wird kein Konto angelegt` | grün |

**Ganze Suite:** grün – 48 Tests grün, 0 rot.

Nach der Wahl zu O7, O8 und O9 wurden die Tests zu 2e und 3b an das geänderte Blatt angepasst. Der Anwendungscode blieb unverändert.

- **2e** · Der Test löst weiterhin eine Datenbankausnahme beim Speichern der Einladung und eine Ausnahme des Mailservers aus. Beide Aufrufe liefern 500 mit derselben allgemeinen Meldung. Das Protokoll enthält jeweils Zeitpunkt, Fehlerart, Stelle und Nummer des Angemeldeten. Die geprüften vertraulichen Angaben fehlen. Die Abbrüche ohne Ausnahme und die Forderung nach leeren Einladungsangaben bei 500 entfallen.
- **3b** · Der Test prüft die Abweichung in beide Richtungen. Das genannte Ende darf höchstens um die Dauer des Aufrufs früher liegen und nie später. Beim simulierten Wechsel über Mitternacht liegt es genau eine Sekunde früher. Der Aufruf dauert eine Sekunde. Die E-Mail und die Bestätigung nennen den Tag und die Uhrzeit des angekündigten Endes in deutscher Zeit.

### Frühere Funde

- **P1** · Bestätigt (Prüfer): ja – nach O7 entfällt die Prüfung eines Speicherabbruchs ohne Ausnahme, solange kein eigener Event-Listener ihn auslöst.
- **P2** · Bestätigt (Prüfer): ja – O8 erlaubt bei 500 bereits gefüllte Einladungsangaben am Konto, auch wenn keine Einladung entstanden ist.
- **P3** · Bestätigt (Prüfer): ja – nach O7 entfällt die Prüfung eines Versandabbruchs ohne Ausnahme, solange kein eigener Event-Listener ihn auslöst.
- **P4** · Bestätigt (Prüfer): ja – die geprüfte Abweichung liegt innerhalb der in O9 gewählten Grenze.

### Neue Funde

Keine.

### Ergebnis

GRÜN — 10 Tests grün, 0 rot, kein Fund offen.
