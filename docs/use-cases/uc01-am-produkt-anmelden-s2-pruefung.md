# UC-01 · S2 — Prüfung

## Runde 1/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Sachbearbeiter | `S2: Eigenes Konto für Sachbearbeiter mit Rolle und ohne Passwort` | grün |
| Erfolg · Teamleiter | `S2: Eigenes Konto für Teamleiter mit Rolle und ohne Passwort` | grün |
| Erfolg · Abteilungsleiter | `S2: Eigenes Konto für Abteilungsleiter mit Rolle und ohne Passwort` | grün |
| Erfolg · Fachstellen | `S2: Eigenes Konto für Fachstellen mit Rolle und ohne Passwort` | grün |
| Erfolg · Entwurfsverfasser | `S2: Eigenes Konto für Entwurfsverfasser mit Rolle und ohne Passwort` | grün |
| Erfolg · Administration | `S2: Eigenes Konto für Administration mit Rolle und ohne Passwort` | grün |
| 4b | `S2 / 4b: Der Schlüssel gilt bis einschließlich des beim Anmelden genannten Endes` | grün |
| 4c | `S2 / 4c: Der nächste Aufruf mit demselben Schlüssel zeigt nur die neue Rolle` | grün |
| 4d | `S2 / 4d: Endet die Anmeldung während der Arbeit, bleibt der nächste Aufruf ohne Wirkung` | grün |
| 4e | `S2 / 4e: Am nächsten Morgen fordert die Antwort zur Anmeldung auf und verschweigt den Ablauf` | grün |
| 4f | `S2 / 4f: Ohne gültigen Schlüssel ist der Zugriff trotz laufender Anmeldung gesperrt` | grün |

**Ganze Suite:** grün (25 grün, 0 rot).

Die elf Tests für S2 verwenden Zugangsschlüssel aus `POST /api/login`. Jeder Abruf von `GET /api/user` ließ Konten und Anmeldungen unverändert. Auch die letzte Nutzung blieb ungespeichert.

Fall 4f deckt die allgemeine Anmeldepflicht ab. Die Prüfung der registrierten Routen bestätigt, dass Sanctum den Kontoabruf schützt und nur die Anmeldung ausgenommen ist.

### Frühere Funde

–

### Neue Funde

–

### Ergebnis

GRÜN — alle Tests grün, kein Fund offen
