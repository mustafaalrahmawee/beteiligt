# UC-02 · S3 — Prüfung

## Runde 1/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg | `S3: Die Administration lädt einen eingelesenen Entwurfsverfasser ohne bisherige Einladung ein` | grün |
| 1a | `S3 / 1a: Nur die neue Einladung an die gespeicherte Adresse führt zum ersten Passwort` | grün |
| 1j | `S3 / 1j: Die E-Mail-Adresse wird geprüft und Leerzeichen am Rand fallen weg` | grün |
| 1k | `S3 / 1k: Zusätzliche Angaben ändern weder Kontodaten noch den Aussteller der neuen Einladung` | grün |
| 1l | `S3 / 1l: Ein eigenes Passwort schließt eine Einladung auch während der Wartezeit aus` | grün |
| 1n | `S3 / 1n: Die Administration erfährt an beiden Stellen, dass das Konto fehlt` | grün |
| 1q | `S3 / 1q: Die fünf anderen Rollen erhalten mit und ohne Konto dieselbe Ablehnung` | grün |
| 1s | `S3 / 1s: Nach der ersten und jeder weiteren Einladung gilt die eingestellte Wartezeit` | grün |
| 2e | `S3 / 2e: Bei Datenbank- und Mailfehlern bleiben Antwort und Protokoll frei von Kontodaten und Schlüsseln` | grün |
| 3b | `S3 / 3b: Die persönliche E-Mail und die Bestätigung nennen das Ende in deutscher Zeit` | grün |
| 3c | `S3 / 3c: Nur bei der Rolle Fachstelle weist die neue Bestätigung auf die fehlende Zuordnung hin` | grün |
| Vorgabe | `S3 / Vorgabe: Ohne gültige Anmeldung bleibt die bisherige Einladung unverändert` | grün |

**Ganze Suite:** grün – 68 grün, 0 rot. Alle 56 bisherigen Tests sind grün.

Bei 1s kam nach 59 Sekunden eine Ablehnung mit 429 und nach genau 60 Sekunden die neue Einladung mit 200. Das galt sowohl nach dem Anlegen als auch nach dem erneuten Einladen. Bei einer Wartezeit von 90 Sekunden lag die Grenze entsprechend bei 89 und 90 Sekunden.

Bei 2e führten ein Datenbankfehler beim Speichern der Einladung und ein Fehler des Mailservers zur gleichen allgemeinen Antwort mit 500. Das technische Protokoll enthielt jeweils Zeitpunkt, Fehlerart, Stelle und Nummer der angemeldeten Person. Kontodaten und Schlüssel blieben aus Antwort und Protokoll heraus.

### Frühere Funde

–

### Neue Funde

Keine.

### Ergebnis

GRÜN — 12 Tests grün, 0 rot, kein Fund offen.
