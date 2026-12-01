# UC-01 — Prüfung

<!--
Prüfprotokoll zum Blatt docs/blaetter/uc01-anmelden.md.
Jeder Aufruf von `pruefen` hängt unten eine Runde an. Nichts wird gelöscht.
Funde werden über alle Runden fortlaufend nummeriert (P1, P2, …).
„Behoben“ füllt nur der Bauer, „Bestätigt“ nur der Prüfer.
-->

## S1 · Runde 1/3 · ROT

### Tests

| Beispiel | Test | Ergebnis |
|---|---|---|
| BR-001 ✅ Erste Anmeldung, gültiges Token | `S1 / BR-001: stellt bei der ersten Anmeldung ein gültiges Token aus` | grün |
| BR-001 ❌ 3a Unbekannte Adresse | `S1 / BR-001 / 3a: lehnt eine unbekannte E-Mail-Adresse ab` | grün |
| BR-001 ❌ 3b Falsches Passwort | `S1 / BR-001 / 3b: lehnt ein falsches Passwort ab` | grün |
| BR-002 ❌ 4a Deaktiviertes Konto | `S1 / BR-002 / 4a: lehnt ein deaktiviertes Konto trotz richtigem Passwort ab` | grün |
| ❌ 2a Ungültige Adresse | `S1 / 2a: meldet eine ungültige E-Mail-Adresse als Eingabefehler` | grün |
| ❌ 2b Fehlendes Passwort | `S1 / 2b: meldet ein fehlendes Passwort als Eingabefehler` | grün |
| ✅ Erneute Anmeldung, früheres Token ersetzt | `S1: ersetzt bei erneuter Anmeldung das bisherige Token des Kontos` | grün |

**Ganze Suite:** grün (9 bestanden, 0 fehlgeschlagen)

### Frühere Funde

–

### Neue Funde

- **P1** · `api/database/migrations/0001_01_01_000000_create_users_table.php:20` · BR-002 / Kontozustand
  Die Spalte `is_active` wird nur in der ursprünglichen Migration für `users` angelegt. Laravel überspringt diese Migration auf einem bereits migrierten Datenbestand. Bei der Nachprüfung mit dem bisherigen SQLite-Schema fehlte die Spalte auch nach `migrate`. Die Anmeldung des vorhandenen Kontos mit korrekten Zugangsdaten ergab HTTP 401 (`api/app/Http/Controllers/AuthController.php:27`).
  **Warum:** Laut `docs/blaetter/uc01-anmelden.md:122` gelten bestehende Konten zunächst als aktiv.
  **Behoben (Bauer):** Einspruch: Die Person hat ausdrücklich entschieden, die Spalte `is_active` direkt in `api/database/migrations/0001_01_01_000000_create_users_table.php` anzulegen statt in einer eigenen Migration, weil das Projekt ganz am Anfang steht. Ein bereits migrierter Datenbestand wird dafür neu aufgesetzt (`php artisan migrate:fresh`, Abschnitt „Projekt“ in `AGENTS.md`); danach hat jedes Konto die Spalte mit Standard `true`. Eine eigene Migration würde dieser Entscheidung widersprechen; geändert wurde nichts.
  **Bestätigt (Prüfer):** Einspruch berechtigt (Runde 2).

- **P2** · `api/app/Http/Requests/LoginRequest.php:20` · E1 / 2a / 2b
  `LoginRequest` übernimmt die Eingaben aus Laravels `FormRequest::validationData()`. Laravel führt dabei die Eingaben aus dem Request-Body und der URL zusammen (`api/vendor/laravel/framework/src/Illuminate/Foundation/Http/FormRequest.php:198` und `api/vendor/laravel/framework/src/Illuminate/Http/Concerns/InteractsWithInput.php:142`). Ein im JSON-Body fehlendes `email`- oder `password`-Feld kann dadurch als Query-Parameter die Pflichtfeldprüfung erfüllen.
  **Warum:** E1 erwartet die beiden Felder im JSON-Body (`docs/blaetter/uc01-anmelden.md:86`). Bei einem fehlenden Feld gilt der Eingabefehler nach 2a oder 2b mit HTTP 422 gemäß E2 (`docs/blaetter/uc01-anmelden.md:36` und `docs/blaetter/uc01-anmelden.md:101`).
  **Behoben (Bauer):** `api/app/Http/Requests/LoginRequest.php`: neue Methode `validationData()` gibt nur `$this->json()->all()` zurück. Geprüft und übernommen werden damit nur die JSON-Felder des Request-Bodys; `email` oder `password` als Query-Parameter erfüllen die Pflichtfeldprüfung nicht mehr (HTTP 422 nach 2a/2b).
  **Bestätigt (Prüfer):** ja (Runde 2).

### Ergebnis

ROT — 0 Tests rot, 2 Funde offen

## S1 · Runde 2/3 · GRÜN

### Tests

| Beispiel | Test | Ergebnis |
|---|---|---|
| BR-001 ✅ Erste Anmeldung, gültiges Token | `S1 / BR-001: stellt bei der ersten Anmeldung ein gültiges Token aus` | grün |
| BR-001 ❌ 3a Unbekannte Adresse | `S1 / BR-001 / 3a: lehnt eine unbekannte E-Mail-Adresse ab` | grün |
| BR-001 ❌ 3b Falsches Passwort | `S1 / BR-001 / 3b: lehnt ein falsches Passwort ab` | grün |
| BR-002 ❌ 4a Deaktiviertes Konto | `S1 / BR-002 / 4a: lehnt ein deaktiviertes Konto trotz richtigem Passwort ab` | grün |
| ❌ 2a Ungültige Adresse | `S1 / 2a: meldet eine ungültige E-Mail-Adresse als Eingabefehler` | grün |
| ❌ 2b Fehlendes Passwort | `S1 / 2b: meldet ein fehlendes Passwort als Eingabefehler` | grün |
| ✅ Erneute Anmeldung, früheres Token ersetzt | `S1: ersetzt bei erneuter Anmeldung das bisherige Token des Kontos` | grün |

**Ganze Suite:** grün (9 bestanden, 0 fehlgeschlagen)

### Frühere Funde

- **P1** · Bestätigt (Prüfer): Einspruch berechtigt. Für die im Einspruch festgehaltene Entscheidung der Person gilt das neu aufgesetzte Schema. In einer frisch migrierten SQLite-Datenbank im Speicher war ein ohne `is_active` angelegtes Konto standardmäßig aktiv und konnte sich mit HTTP 200 anmelden. Für einen Datenbestand mit dem alten Schema setzt diese Entscheidung eine Neuinitialisierung voraus.
- **P2** · Bestätigt (Prüfer): ja. `LoginRequest::validationData()` liest den JSON-Body (`api/app/Http/Requests/LoginRequest.php:33`). In der HTTP-Nachprüfung ergaben fehlende JSON-Felder für `email` und `password` trotz des jeweiligen Query-Parameters HTTP 422 mit dem passenden Feldfehler. Es wurde kein Token angelegt.

### Neue Funde

–

### Ergebnis

GRÜN — alle Tests grün, kein Fund offen
