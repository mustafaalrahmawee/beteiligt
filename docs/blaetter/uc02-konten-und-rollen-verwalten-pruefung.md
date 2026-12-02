# UC-02 — Prüfung

<!--
Prüfprotokoll zum Blatt docs/blaetter/uc02-konten-und-rollen-verwalten.md.
Jeder Aufruf von `pruefen` hängt unten eine Runde an. Nichts wird gelöscht.
Funde werden über alle Runden fortlaufend nummeriert (P1, P2, …).
„Behoben“ füllt nur der Bauer, „Bestätigt“ nur der Prüfer.
-->

## S1 · Runde 1/3 · ROT

### Tests

| Beispiel | Test | Ergebnis |
|---|---|---|
| BR-003 ❌ 2a Ohne Token | `S1 / BR-003 / 2a: lehnt das Anlegen ohne Token ab` | grün |
| BR-003 ❌ 2b Bauaufsicht legt Konto an | `S1 / BR-003 / 2b: verweigert der Bauaufsicht das Anlegen` | rot – `last_used_at` des Tokens wurde trotz HTTP 403 gesetzt |
| BR-004 ❌ 3b Adresse eines deaktivierten Kontos | `S1 / BR-004 / 3b: lehnt die Adresse eines deaktivierten Kontos ab` | rot – `last_used_at` des Tokens wurde trotz HTTP 422 gesetzt |
| ✅ Aktives Konto für Nora | `S1: legt ein aktives Konto mit der angegebenen Rolle an` | grün |
| ❌ 3a Passwort fehlt | `S1 / 3a: meldet ein fehlendes Passwort als Eingabefehler` | rot – `last_used_at` des Tokens wurde trotz HTTP 422 gesetzt |
| ❌ 3c Rolle Bauherr | `S1 / 3c: meldet die Rolle Bauherr als Eingabefehler` | rot – `last_used_at` des Tokens wurde trotz HTTP 422 gesetzt |

**Ganze Suite:** rot (11 bestanden, 4 fehlgeschlagen: dieselben vier S1-Tests).

### Frühere Funde

–

### Neue Funde

- **P1** · `api/routes/api.php:15` · 2b, 3a, 3b, 3c

  Die Route authentifiziert das Bearer-Token mit Sanctum. Der Guard speichert bereits bei der Authentifizierung `last_used_at` (`api/vendor/laravel/sanctum/src/Guard.php:56` und `api/vendor/laravel/sanctum/src/Guard.php:166`). Die vier abgelehnten Anfragen lieferten die erwarteten Statuscodes und Fehlerfelder. In allen vier Fällen wurde dabei `last_used_at` des verwendeten Tokens gesetzt.

  **Warum:** Die gemeinsame Vorgabe für alle abgelehnten Beispiele verlangt unveränderte Konten, Rollen und vorhandene Token (`docs/blaetter/uc02-konten-und-rollen-verwalten.md:76`). Das schließt die gespeicherten Token-Zeitstempel ein.

  **Behoben (Bauer):** `api/config/sanctum.php`: `last_used_at` auf `false` gesetzt. Der Sanctum-Guard schreibt bei der Authentifizierung keinen Zeitstempel mehr in das Token, auch nicht bei abgelehnten Anfragen.

  **Bestätigt (Prüfer):** ja (Runde 2).

- **P2** · `api/database/migrations/0001_01_01_000000_create_users_table.php:21` · E5

  Die einzige Definition der Spalte `role` steht in der bereits ausgeführten Erstmigration. In einer SQLite-Datenbank im Speicher mit dem Schema aus UC-01 fehlte die Spalte auch nach `migrate`. Der Befehl für das vorhandene aktive Konto brach mit `no such column: role` ab (`api/routes/console.php:34`). Auf einem frisch migrierten Schema wies derselbe Befehl einem aktiven Konto die erste Administrationsrolle zu und lehnte ein inaktives Konto sowie einen weiteren Aufruf bei vorhandener aktiver Administration ab.

  **Warum:** E5.2 verlangt die Zuweisung an ein bestehendes aktives Konto. Die weiteren Bestandskonten sollen sich weiterhin anmelden können (`docs/blaetter/uc02-konten-und-rollen-verwalten.md:156` und `docs/blaetter/uc02-konten-und-rollen-verwalten.md:161`).

  **Behoben (Bauer):** Nach O1 im Blatt (Wahl der Person): Die Spalte `role` steht in der Erstmigration `api/database/migrations/0001_01_01_000000_create_users_table.php`, eine eigene Migration gibt es nicht. Bestehende Datenbanken werden mit `migrate:fresh` neu aufgesetzt.

  **Bestätigt (Prüfer):** Einspruch berechtigt (Runde 2, Wahl O1).

- **P3** · `api/app/Http/Controllers/UserController.php:22` · S1 / Passwort-Prüfwert

  Der Controller übergibt den Passworttext direkt an den `hashed`-Cast (`api/app/Models/User.php:31`). Erkennt Laravel den Text als kompatiblen Hash, speichert es ihn unverändert (`api/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php:1512` und `api/vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php:1521`). Die HTTP-Nachprüfung mit einem gültigen Bcrypt-Hash als Passworttext ergab HTTP 201. In der Datenbank stand der gesendete Text, und die Anmeldung mit genau diesem Text lieferte HTTP 401.

  **Warum:** Für das angelegte Konto muss ein Prüfwert für das übermittelte Passwort entstehen (`docs/blaetter/uc02-konten-und-rollen-verwalten.md:95`).

  **Behoben (Bauer):** `api/app/Http/Controllers/UserController.php`, `UserController::store`: Das Passwort wird vor dem Speichern mit `Hash::make` gehasht, auch wenn der gesendete Text wie ein Hash aussieht. Der `hashed`-Cast übernimmt diesen Prüfwert unverändert.

  **Bestätigt (Prüfer):** ja (Runde 2).

- **P4** · `api/app/Http/Requests/StoreUserRequest.php:26` · E1 / 3a / Passwort-Prüfwert

  Die Passwortvalidierung lässt Werte durch, die Bcrypt nicht vollständig verarbeiten kann (`api/vendor/laravel/framework/src/Illuminate/Hashing/BcryptHasher.php:62`). In der HTTP-Nachprüfung ergab ein Passwort mit eingebettetem Nullbyte HTTP 500. Ein Passwort mit 73 ASCII-Zeichen ergab HTTP 201. Danach lieferte die Anmeldung auch mit geändertem 73. Zeichen HTTP 200.

  **Warum:** Ungültige Eingaben müssen HTTP 422 für das betroffene Feld liefern. Bei Erfolg muss ein Prüfwert für das übermittelte Passwort entstehen. BR-001 setzt bei der Anmeldung das passende Passwort voraus (`docs/blaetter/uc02-konten-und-rollen-verwalten.md:42`, `docs/blaetter/uc02-konten-und-rollen-verwalten.md:95` und `docs/blaetter/uc01-anmelden.md:46`).

  **Behoben (Bauer):** Nach O2 im Blatt (Wahl der Person): keine Prüfung der Bcrypt-Grenzen. Die zunächst eingeführte Regel `api/app/Rules/HashablePassword.php` ist wieder entfernt, `api/app/Http/Requests/StoreUserRequest.php` prüft `password` als `required` und `string`.

  **Bestätigt (Prüfer):** Einspruch berechtigt (Runde 2, Wahl O2).

### Ergebnis

ROT — 4 Tests rot, 4 Funde offen. Die Tests und Zusatzprüfungen liefen mit PHP 8.5.4 und SQLite im Speicher.

## S1 · Runde 2/3 · GRÜN

### Tests

| Beispiel | Test | Ergebnis |
|---|---|---|
| BR-003 ❌ 2a Ohne Token | `S1 / BR-003 / 2a: lehnt das Anlegen ohne Token ab` | grün |
| BR-003 ❌ 2b Bauaufsicht legt Konto an | `S1 / BR-003 / 2b: verweigert der Bauaufsicht das Anlegen` | grün |
| BR-004 ❌ 3b Adresse eines deaktivierten Kontos | `S1 / BR-004 / 3b: lehnt die Adresse eines deaktivierten Kontos ab` | grün |
| ✅ Aktives Konto für Nora | `S1: legt ein aktives Konto mit der angegebenen Rolle an` | grün |
| ❌ 3a Passwort fehlt | `S1 / 3a: meldet ein fehlendes Passwort als Eingabefehler` | grün |
| ❌ 3c Rolle Bauherr | `S1 / 3c: meldet die Rolle Bauherr als Eingabefehler` | grün |

**Ganze Suite:** grün (15 bestanden, 0 fehlgeschlagen).

### Frühere Funde

- **P1** · **Bestätigt (Prüfer):** ja. Sanctum hat die Erfassung von `last_used_at` deaktiviert (`api/config/sanctum.php:65`). In den vier zuvor roten HTTP-Tests blieben Konten und Token bei der Ablehnung unverändert.
- **P2** · **Bestätigt (Prüfer):** Einspruch berechtigt. O1 legt die Spalte `role` in der Erstmigration fest (`docs/blaetter/uc02-konten-und-rollen-verwalten.md:185`). Auf einer frisch migrierten Datenbank wies der Befehl einem aktiven Konto die erste Administrationsrolle zu. Er lehnte ein inaktives Konto sowie einen weiteren Aufruf bei vorhandener aktiver Administration ab. Ein Schema aus UC-01 benötigt zur Übernahme der neuen Spalte gemäß O1 eine Neuinitialisierung.
- **P3** · **Bestätigt (Prüfer):** ja. Der Controller erzeugt den Prüfwert aus dem gesendeten Passworttext (`api/app/Http/Controllers/UserController.php:28`). Mit einem Bcrypt-Hash als Passworttext lieferte das Anlegen HTTP 201 und speicherte einen davon verschiedenen Prüfwert. Die anschließende Anmeldung mit dem gesendeten Text lieferte HTTP 200.
- **P4** · **Bestätigt (Prüfer):** Einspruch berechtigt. O2 legt fest, dass die zusätzliche Bcrypt-Validierungsregel entfällt (`docs/blaetter/uc02-konten-und-rollen-verwalten.md:187`). Der Request prüft das Passwort auf Pflichtfeld und Texttyp (`api/app/Http/Requests/StoreUserRequest.php:26`). Die Nachprüfung bestätigte die in O2 festgehaltenen Auswirkungen. Ein Nullbyte führt zu HTTP 500, und bei einem Passwort mit 73 ASCII-Zeichen gelingt die Anmeldung auch mit geändertem 73. Zeichen.

### Neue Funde

–

### Ergebnis

GRÜN — alle Tests grün, kein Fund offen. Die Tests und Zusatzprüfungen liefen mit PHP 8.5.4 und SQLite im Speicher.
