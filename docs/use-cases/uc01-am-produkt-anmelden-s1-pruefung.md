# UC-01 · S1 — Prüfung

## Runde 1/3 · ROT

### Tests

`POST /api/logins` · `api/tests/Feature/Uc01/S1Test.php` · PHP 8.5.4 · SQLite im Speicher

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Bauaufsicht | `S1: Bauaufsicht erhält die Rolle ihres Kontos` | grün |
| Erfolg · Entwurfsverfasser | `S1: Beide Testkonten der Entwurfsverfasser erhalten eigene Anmeldungen` | grün |
| Erfolg · Fachstelle | `S1 / BR-004: Fachstelle erhält die eigene Fachstelle` | grün |
| Erfolg · Administration | `S1 / BR-017: Administration verliert nur eigene abgelaufene Anmeldungen` | grün |
| 1a | `S1 / 1a: Alle fehlenden oder ungültigen Angaben erscheinen zusammen` | grün |
| 1b | `S1 / BR-007 / 1b: Leerzeichen und Großschreibung ändern die E-Mail-Adresse nicht` | grün |
| 2a | `S1 / BR-013 / 2a: Auch ohne Konto zählen falsche Versuche` | grün |
| 2b | `S1 / BR-013 / 2b: Ein falsches Passwort führt unabhängig vom Kontostatus zur gleichen Ablehnung` | rot – HTTP 401 erwartet, 201 erhalten (P1) |
| 2d | `S1 / BR-009 / 2d: Sperre geht vor fehlender Rolle und richtige Passwörter setzen den Zähler zurück` | grün |
| 2e | `S1 / BR-010 / 2e: Fünf Fehlversuche sperren nur diese Adresse ab dem sechsten Versuch` | grün |
| 2f | `S1 / BR-013 / 2f: Mit und ohne Konto ist die Ablehnung identisch` | grün für Status, Form und Text. Zeitmessung siehe P2. |
| 2h | `S1 / BR-010 / 2h: Das richtige Passwort gilt erst nach genau 15 Minuten wieder` | grün |
| 3a | `S1 / BR-003 / 3a: Fehlende Rolle oder Fachstelle verhindert die Anmeldung und setzt den Zähler zurück` | grün |
| 4a | `S1 / BR-014 / 4a: Eine weitere Anmeldung lässt die erste bestehen und setzt den Zähler zurück` | grün |

**Ganze Suite:** rot – 15 grün, 1 rot (S1, Fall 2b).

### Frühere Funde

–

### Neue Funde

- **P1** · `api/app/Http/Controllers/AuthController.php:33` · BR-013 / 2b

  Bei einem Passwort aus 72 ASCII-Zeichen akzeptiert die Anmeldung auch die Eingabe mit einem zusätzlichen Leerzeichen am Ende. Der Passwortvergleich mit bcrypt liefert einen Treffer und der Endpunkt stellt eine Anmeldung aus (HTTP 201). Der Test in `api/tests/Feature/Uc01/S1Test.php:225–227` reproduziert das.

  **Warum:** Laut Blatt S1 (Zeile 138) zählt jedes Passwortzeichen einschließlich Leerzeichen am Rand. Fall 2b (Zeile 51) verlangt HTTP 401 und einen gezählten Fehlversuch. Laut „Bei Fehler“ (Zeile 10) darf keine Anmeldung entstehen.

  **Behoben (Bauer):** Ein Passwort mit mehr als 72 Bytes oder mit einem Nullzeichen gilt beim Anmelden als falsch (401, der Versuch zählt), weil bcrypt alles danach übergeht: `everyCharacterCounts` in `api/app/Http/Controllers/AuthController.php`. Das Nullzeichen hatte dieselbe Ursache (`password\0x` galt als `password`). Damit an keinem Konto ein gekürztes Passwort steht, lehnt das Speichern mehr als 72 Bytes ab: `limit` in `api/config/hashing.php` (neu).

  **Bestätigt (Prüfer):** ja

- **P2** · `api/app/Http/Controllers/AuthController.php:33,84–93` · BR-013 / 2f

  Fehlt der Vergleichswert im Cache, erzeugt der Endpunkt nur bei unbekannter Adresse einen neuen Hash und prüft dann das Passwort. Bei bekannter Adresse erfolgt allein die Prüfung. In fünf lokalen Messreihen mit falschem Passwort (bcrypt, Kostenfaktor 12) betrug der Median mit Konto 168,7 ms, ohne Konto beim ersten Aufruf 341,0 ms und danach 168,6 ms. Alle Antworten hatten HTTP 401. Die Laufzeit wurde separat vom automatisierten Test gemessen.

  **Warum:** Fall 2f (Blatt, Zeile 54) schließt einen deutlichen Unterschied der Antwortzeit aus. Ohne gespeicherten Vergleichswert dauert die Antwort für eine unbekannte Adresse etwa doppelt so lange.

  **Behoben (Bauer):** Der Vergleichswert wird jetzt bei jedem Anmelden geholt, auch mit Konto; fehlt er im Cache, dauert die Antwort in beiden Fällen gleich lange: `login` in `api/app/Http/Controllers/AuthController.php`. Nachgemessen mit Kostenfaktor 12, je 21 Anmeldungen, zwei Läufe, Median: ohne Wert im Cache mit Konto 468 und 468 ms, ohne Konto 476 und 456 ms; mit Wert im Cache mit Konto 229 und 231 ms, ohne Konto 233 und 229 ms.

  **Bestätigt (Prüfer):** ja

- **P3** · `api/database/migrations/0001_01_01_000000_create_users_table.php:17` · BR-006

  Am eindeutigen Index für die E-Mail-Adresse fehlt der Regelkommentar. Der Verweis in `api/app/Models/User.php:49–56` steht bei der Vereinheitlichung der Schreibweise. Die Eindeutigkeit erzwingt der Index.

  **Warum:** Für BR-006 (Blatt, Zeile 81) verlangt Grundregel 6 (`AGENTS.md:149`) den Kommentar mit ID und Regelsatz an der Stelle der Prüfung.

  **Behoben (Bauer):** Kommentar mit BR-006 und ihrem Satz am eindeutigen Index ergänzt: `api/database/migrations/0001_01_01_000000_create_users_table.php`.

  **Bestätigt (Prüfer):** ja

### Ergebnis

ROT — 13 Tests grün, 1 Test rot, 3 Funde offen.

## Runde 2/3 · GRÜN

### Tests

`POST /api/logins` · `api/tests/Feature/Uc01/S1Test.php` · PHP 8.5.4 · SQLite im Speicher

Alle 14 Tests aus Runde 1 liefen unverändert.

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Bauaufsicht | `S1: Bauaufsicht erhält die Rolle ihres Kontos` | grün |
| Erfolg · Entwurfsverfasser | `S1: Beide Testkonten der Entwurfsverfasser erhalten eigene Anmeldungen` | grün |
| Erfolg · Fachstelle | `S1 / BR-004: Fachstelle erhält die eigene Fachstelle` | grün |
| Erfolg · Administration | `S1 / BR-017: Administration verliert nur eigene abgelaufene Anmeldungen` | grün |
| 1a | `S1 / 1a: Alle fehlenden oder ungültigen Angaben erscheinen zusammen` | grün |
| 1b | `S1 / BR-007 / 1b: Leerzeichen und Großschreibung ändern die E-Mail-Adresse nicht` | grün |
| 2a | `S1 / BR-013 / 2a: Auch ohne Konto zählen falsche Versuche` | grün |
| 2b | `S1 / BR-013 / 2b: Ein falsches Passwort führt unabhängig vom Kontostatus zur gleichen Ablehnung` | grün |
| 2d | `S1 / BR-009 / 2d: Sperre geht vor fehlender Rolle und richtige Passwörter setzen den Zähler zurück` | grün |
| 2e | `S1 / BR-010 / 2e: Fünf Fehlversuche sperren nur diese Adresse ab dem sechsten Versuch` | grün |
| 2f | `S1 / BR-013 / 2f: Mit und ohne Konto ist die Ablehnung identisch` | grün |
| 2h | `S1 / BR-010 / 2h: Das richtige Passwort gilt erst nach genau 15 Minuten wieder` | grün |
| 3a | `S1 / BR-003 / 3a: Fehlende Rolle oder Fachstelle verhindert die Anmeldung und setzt den Zähler zurück` | grün |
| 4a | `S1 / BR-014 / 4a: Eine weitere Anmeldung lässt die erste bestehen und setzt den Zähler zurück` | grün |

**Ganze Suite:** 16 grün, 0 rot.

### Frühere Funde

- **P1** · Bestätigt (Prüfer): ja. Das korrekte Passwort mit 72 ASCII-Zeichen ergibt HTTP 201. Mit angehängtem Leerzeichen folgen fünfmal HTTP 401 und beim sechsten Versuch HTTP 429. Auch ein angehängtes Nullzeichen mit weiterem Text ergibt HTTP 401. Nur die erfolgreiche Anmeldung ist gespeichert. Siehe `api/app/Http/Controllers/AuthController.php:36–40,104–106` und `api/config/hashing.php:19`.
- **P2** · Bestätigt (Prüfer): ja. Der Endpunkt holt den Vergleichswert für beide Fälle vor der Passwortprüfung (`api/app/Http/Controllers/AuthController.php:33–38`). Die separate Zeitmessung mit bcrypt und Kostenfaktor 12 ergab bei jeweils neun Aufrufen mit falschem Passwort folgende Mediane. Bei leerem Cache waren es mit Konto 472,6 ms und ohne Konto 475,7 ms. Bei vorhandenem Vergleichswert waren es 236,4 ms und 233,1 ms. Alle Antworten hatten HTTP 401.
- **P3** · Bestätigt (Prüfer): ja. ID und Regelsatz von BR-006 stehen unmittelbar über dem eindeutigen Index in `api/database/migrations/0001_01_01_000000_create_users_table.php:17–18`.

### Neue Funde

Keine.

### Ergebnis

GRÜN — 14 Tests grün, 0 rot, kein Fund offen.
