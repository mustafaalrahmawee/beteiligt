# UC-02 · S2 — Prüfung

## Runde 1/3 · ROT

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg | `S2: Das erste Passwort gilt unverändert und die Einladung endet ohne Anmeldung` | rot · Mit U+0000 kam 500 statt 200. |
| 2e | `S2 / 2e: Ein Datenbankfehler ergibt 500 und ein Protokoll ohne Kontodaten oder Schlüssel` | grün |
| 4a | `S2 / 4a: Die Einladung gilt bis zum Ende, nach Ablauf oder Ersatz kommt dieselbe Ablehnung` | grün |
| 4b | `S2 / 4b: Die eingestellte Mindestlänge wird vor der Einladung geprüft` | grün |
| 4c | `S2 / 4c: Die Ziffernfolge 12345678 scheitert nur an der Länge` | grün |
| 4f | `S2 / 4f: Mit und ohne Konto gelten dieselbe Ablehnung und dieselbe Mindestdauer` | grün |
| 4h | `S2 / 4h: Fehlende oder falsche Angaben verbrauchen die Einladung nicht, das Passwort geht vor` | rot · Bei zwölf geschützten Leerzeichen kam 200 statt 422. |
| 5a | `S2 / 5a: Beim zweiten Versuch mit derselben Einladung gilt das erste Passwort weiter` | grün |

**Ganze Suite:** 54 grün, 2 rot. Nur der Erfolg und 4h von UC-02 S2 sind rot.

Die Tests in `api/tests/Feature/Uc02/S2Test.php` lesen den Schlüssel aus der E-Mail von S1 und rufen `POST /api/password` ohne Anmeldung auf. Für 4a ersetzt der Test den Schlüssel über den Passwort-Broker, da S3 noch offen ist. Bei 2e löst der Test je einen Datenbankfehler beim Speichern des Passworts und beim Löschen der Einladung aus. Gemäß O10 darf das Passwort im zweiten Fall schon gelten. Der erneute Versuch mit derselben Einladung gelingt.

### Frühere Funde

–

### Neue Funde

- **P1** · `api/app/Http/Controllers/UserController.php:71` · Erfolg, Ablauf 4
  Das zwölf Zeichen lange Passwort `erste\u0000zweite` enthält ein Nullzeichen (U+0000). Beim Aufruf von `Hash::make` scheitert die Verarbeitung mit `Bcrypt hashing not supported.` (`api/vendor/laravel/framework/src/Illuminate/Hashing/BcryptHasher.php:63–67`). Der Endpunkt antwortet mit 500. Das Passwort mit Umlauten, Emoji und Leerzeichen an beiden Rändern lässt sich setzen und zur Anmeldung verwenden.
  **Warum:** Der Ablauf erlaubt alle Zeichen im Passwort. Bei gültiger Einladung und ausreichender Länge verlangt S2 eine Bestätigung mit 200 (`uc02-benutzerkonto-einrichten.md:44–45,158`, `use-cases.md:133`). Das Beispiel umfasst nur zwölf Bytes und fällt damit nicht unter 4d.
  **Behoben (Bauer):** Code unverändert. Nach O11 ist das Nullzeichen im Passwort ausgenommen (4i unter „Bewusst nicht behandelt“).
  **Bestätigt (Prüfer):** ja, gemäß O11 entfällt die Anforderung für U+0000.

- **P2** · `api/app/Http/Requests/SetPasswordRequest.php:24` · 4h
  Zwölf geschützte Leerzeichen (U+00A0) genügen als Passwort. Der Endpunkt antwortet mit 200, setzt das Passwort und verbraucht die Einladung. Die Prüfung `required` erkennt diese Leerzeichen mit `trim` nicht als leere Eingabe (`api/vendor/laravel/framework/src/Illuminate/Validation/Concerns/ValidatesAttributes.php:2621`). Bei zwölf gewöhnlichen Leerzeichen kommt 422.
  **Warum:** Nach 4h gilt ein Passwort nur aus Leerzeichen als fehlend. Die Antwort muss 422 sein, das Konto unverändert und die Einladung gültig bleiben (`uc02-benutzerkonto-einrichten.md:8,75`, `use-cases.md:133`).
  **Behoben (Bauer):** `api/app/Http/Requests/SetPasswordRequest.php`: Die Regel `regex:/\S/u` verlangt mindestens ein Zeichen, das kein Leerzeichen ist, auch kein geschütztes. Sonst kommt 422 mit derselben Meldung wie bei einem fehlenden Passwort.
  **Bestätigt (Prüfer):** ja, der unveränderte Test zu 4h ist grün.

### Ergebnis

ROT — 6 Tests grün, 2 Tests rot, 2 Funde offen.

## Runde 2/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg | `S2: Das erste Passwort gilt unverändert und die Einladung endet ohne Anmeldung` | grün |
| 2e | `S2 / 2e: Ein Datenbankfehler ergibt 500 und ein Protokoll ohne Kontodaten oder Schlüssel` | grün |
| 4a | `S2 / 4a: Die Einladung gilt bis zum Ende, nach Ablauf oder Ersatz kommt dieselbe Ablehnung` | grün |
| 4b | `S2 / 4b: Die eingestellte Mindestlänge wird vor der Einladung geprüft` | grün |
| 4c | `S2 / 4c: Die Ziffernfolge 12345678 scheitert nur an der Länge` | grün |
| 4f | `S2 / 4f: Mit und ohne Konto gelten dieselbe Ablehnung und dieselbe Mindestdauer` | grün |
| 4h | `S2 / 4h: Fehlende oder falsche Angaben verbrauchen die Einladung nicht, das Passwort geht vor` | grün |
| 5a | `S2 / 5a: Beim zweiten Versuch mit derselben Einladung gilt das erste Passwort weiter` | grün |

**Ganze Suite:** 56 grün, 0 rot.

Gemäß O11 entfällt im Erfolgstest nur die Eingabe mit Nullzeichen. Der Test prüft weiterhin, dass beide Leerzeichen am Rand zur Mindestlänge zählen und die Anmeldung mit dem unveränderten Passwort gelingt. Die sieben Tests zu den Fällen blieben unverändert.

### Frühere Funde

- **P1** · Bestätigt (Prüfer): ja. Die Wahl zu O11 nimmt U+0000 im Ablauf und beim Benutzerkonto unter „Daten“ aus. Fall 4i steht unter „Bewusst nicht behandelt“. Der Anwendungscode blieb dafür unverändert.
- **P2** · Bestätigt (Prüfer): ja. Bei zwölf geschützten Leerzeichen meldet die API mit 422 ein fehlendes Passwort. Konto und Einladung bleiben unverändert (`api/app/Http/Requests/SetPasswordRequest.php:25,41`, Fall 4h).

### Neue Funde

Keine.

### Ergebnis

GRÜN — 8 Tests grün, 0 rot, kein Fund offen.
