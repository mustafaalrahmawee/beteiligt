# UC-01 · S2 — Prüfung

## Runde 1/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Bauaufsicht | `S2 / BR-001: Bauaufsicht sieht ihr Konto ohne Nachweis in der Antwort` | grün |
| Erfolg · Entwurfsverfasser | `S2 / BR-001: Entwurfsverfasser sehen jeweils nur ihr eigenes Konto` | grün |
| Erfolg · Fachstelle | `S2 / BR-008: Fachstelle sieht ihre eigene Fachstelle` | grün |
| Erfolg · Administration | `S2 / BR-012: Administration sieht die eingestellte Dauer ohne Nutzung` | grün |
| 5a | `S2 / BR-001 / 5a: Ohne Nachweis wird der Aufruf abgelehnt` | grün |
| 6a | `S2 / BR-001 / 6a: Ein unbekannter Nachweis führt zur gleichen Ablehnung wie ein fehlender` | grün |
| 6c | `S2 / BR-012 / 6c: Genau zwölf Stunden nach Anmeldung oder letzter Nutzung endet die Anmeldung` | grün |
| 6d | `S2 / BR-009 / 6d: Eine Kontosperre greift schon beim nächsten Aufruf` | grün |
| 6e | `S2 / BR-008 / 6e: Rollen- und Fachstellenwechsel sind ohne erneute Anmeldung sichtbar` | grün |

**Ganze Suite:** grün (25 von 25 Tests mit PHP 8.5.4 und SQLite im Speicher).

### Frühere Funde

–

### Neue Funde

–

### Ergebnis

GRÜN — alle neun Tests für S2 grün, kein Fund offen.
