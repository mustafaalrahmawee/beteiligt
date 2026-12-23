# UC-01 · S1 — Prüfung

## Runde 1/3 · ROT

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Sachbearbeiter | `S1: Anmeldung für Sachbearbeiter liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Teamleiter | `S1: Anmeldung für Teamleiter liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Abteilungsleiter | `S1: Anmeldung für Abteilungsleiter liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Fachstellen | `S1: Anmeldung für Fachstellen liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Entwurfsverfasser | `S1: Anmeldung für Entwurfsverfasser liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Administration | `S1: Anmeldung für Administration liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| 1a | `S1 / 1a: Nach falschem Passwort gelingt die Anmeldung sofort mit dem richtigen` | grün |
| 1d | `S1 / 1d: Eingabefehler zählen nicht und haben Vorrang vor der Sperre` | grün |
| 2a | `S1 / 2a: Unbekannte Adresse und falsches Passwort führen zur selben Ablehnung und Sperre` | rot: 401 statt 429 bei langer E-Mail-Adresse |
| 2b | `S1 / 2b: Sperre zählt je Adresse und Netzadresse, endet automatisch und Erfolg setzt die Zählung zurück` | rot: 200 statt 429 bei zwei Schreibweisen derselben Adresse |
| 2c | `S1 / 2c: Beide Ablehnungen haben denselben Text und dauern mindestens eine halbe Sekunde` | grün |
| 2d | `S1 / 2d: Die Ablehnung erklärt den nächsten Versuch und nennt die Administration` | grün |

**Ganze Suite:** rot bei S1 / 2a und S1 / 2b (12 grün, 2 rot).

Für 2a und 2b lief der in `api/.env.example:46` vorgesehene Datenbank-Cache auf `beteiligt_test`. Bei 2a war die Grenze auf zwei Fehlversuche eingestellt, bei 2b galt die Voreinstellung von fünf Fehlversuchen in einer Minute.

### Frühere Funde

–

### Neue Funde

- **P1** · `api/app/Http/Controllers/AuthController.php:22` · 2a, 2b, 2c
  Bei einer gültigen, unbekannten E-Mail-Adresse mit 248 Zeichen antwortet der dritte Versuch noch mit 401. Bei den beiden kürzeren Vergleichsadressen greift die Sperre mit 429 (`api/tests/Feature/Uc01/S1Test.php:155`). Schon die lange Adresse mit Trennzeichen und Netzadresse überschreitet die 255 Zeichen der Spalte `cache.key` (`api/database/migrations/0001_01_01_000001_create_cache_table.php:15`). Der Zähler lässt sich unter dem vollständigen Schlüssel nicht wiederfinden.
  **Warum:** Laut Blatt zählen Fehlversuche auch bei unbekannten Adressen. Nach Erreichen der eingestellten Grenze muss die Antwort 429 sein (`uc01-am-produkt-anmelden.md:52–54`).
  **Behoben (Bauer):** Der Schlüssel des Zählers wird mit `sha1` gekürzt und hat damit immer 40 Zeichen, egal wie lang die E-Mail-Adresse ist (`api/app/Http/Controllers/AuthController.php`).
  **Bestätigt (Prüfer):** ja

- **P2** · `api/app/Http/Controllers/AuthController.php:22` · 2b
  Das System erkennt für `фёдор@example.com` dasselbe Konto, wenn das `ё` als ein Zeichen oder als `е` mit nachfolgendem Trema geschrieben wird. Die Umschrift für den Zähler liefert aber verschiedene Schlüssel. Nach insgesamt fünf Fehlversuchen von derselben Netzadresse gelingt die Anmeldung mit 200 (`api/tests/Feature/Uc01/S1Test.php:195–202`).
  **Warum:** Laut Ablauf 2, Fall 2b und O6 zählen diese Schreibweisen zusammen. Auch bei richtigem Passwort muss der nächste Versuch während der Sperre 429 ergeben (`uc01-am-produkt-anmelden.md:35`, `:53`, `:159–161`).
  **Behoben (Bauer):** Vor der Umschrift trennt `Normalizer` (NFD) jeden Akzent von seinem Buchstaben, und die Akzente werden entfernt. Beide Schreibweisen ergeben damit denselben Schlüssel, auch in anderen Schriften als der lateinischen (`api/app/Http/Controllers/AuthController.php`).
  **Bestätigt (Prüfer):** ja

### Ergebnis

ROT — 2 Tests rot, 2 Funde offen

## Runde 2/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Sachbearbeiter | `S1: Anmeldung für Sachbearbeiter liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Teamleiter | `S1: Anmeldung für Teamleiter liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Abteilungsleiter | `S1: Anmeldung für Abteilungsleiter liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Fachstellen | `S1: Anmeldung für Fachstellen liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Entwurfsverfasser | `S1: Anmeldung für Entwurfsverfasser liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| Erfolg · Administration | `S1: Anmeldung für Administration liefert Namen, Rolle, Zugangsschlüssel und Ende` | grün |
| 1a | `S1 / 1a: Nach falschem Passwort gelingt die Anmeldung sofort mit dem richtigen` | grün |
| 1d | `S1 / 1d: Eingabefehler zählen nicht und haben Vorrang vor der Sperre` | grün |
| 2a | `S1 / 2a: Unbekannte Adresse und falsches Passwort führen zur selben Ablehnung und Sperre` | grün |
| 2b | `S1 / 2b: Sperre zählt je Adresse und Netzadresse, endet automatisch und Erfolg setzt die Zählung zurück` | grün |
| 2c | `S1 / 2c: Beide Ablehnungen haben denselben Text und dauern mindestens eine halbe Sekunde` | grün |
| 2d | `S1 / 2d: Die Ablehnung erklärt den nächsten Versuch und nennt die Administration` | grün |

**Ganze Suite:** grün (14 grün, 0 rot).

Die zwölf Tests für S1 blieben unverändert. Alle zwölf sind grün.

### Frühere Funde

- **P1** · Bestätigt (Prüfer): ja. Der Schlüssel für den Datenbank-Cache hat jetzt eine feste Länge (`api/app/Http/Controllers/AuthController.php:25`). Auch bei der 248 Zeichen langen Adresse liefert der dritte Versuch nach zwei erlaubten Fehlversuchen 429.
- **P2** · Bestätigt (Prüfer): ja. Die Normalisierung vor der Zählung führt beide Schreibweisen von `ё` zusammen (`api/app/Http/Controllers/AuthController.php:24–25`). Nach fünf Fehlversuchen mit wechselnder Schreibweise wird auch das richtige Passwort mit 429 abgewiesen.

### Neue Funde

–

### Ergebnis

GRÜN — alle Tests grün, kein Fund offen
