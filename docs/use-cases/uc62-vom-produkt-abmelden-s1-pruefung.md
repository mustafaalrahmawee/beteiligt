# UC-62 · S1 — Prüfung

## Runde 1/3 · ROT

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Sachbearbeiter | `S1: Abmeldung für Sachbearbeiter beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Teamleiter | `S1: Abmeldung für Teamleiter beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Abteilungsleiter | `S1: Abmeldung für Abteilungsleiter beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Fachstellen | `S1: Abmeldung für Fachstellen beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Entwurfsverfasser | `S1: Abmeldung für Entwurfsverfasser beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Administration | `S1: Abmeldung für Administration beendet die Anmeldung und lässt sie gespeichert` | grün |
| 2a | `S1 / 2a: Bei abgelaufener oder schon beendeter Anmeldung bleibt das Ende erhalten` | grün |
| 2b | `S1 / 2b: Scheitert das Speichern, bleibt die Anmeldung gültig und die Bestätigung aus` | rot · Abbruch ohne Ausnahme liefert 200 mit Abmeldebestätigung statt 500 |
| 2c | `S1 / 2c: Nur der mitgeschickte Schlüssel verliert in allen Fenstern seine Gültigkeit` | grün |
| 2g | `S1 / 2g: Ein Angemeldet-bleiben-Cookie gewährt keinen Zugriff und verdrängt keinen Schlüssel` | grün |
| 3a | `S1 / 3a: Nach verlorener Bestätigung ändert ein zweites Abmelden nichts` | grün |
| 3b | `S1 / 3b: Die Bestätigung gilt nur für dieses Gerät und nennt weder Arbeit noch Schlüssel` | grün |
| Vorgabe | `S1 / Vorgabe: Ohne Schlüssel oder mit falschem Schlüssel bleibt die Anmeldung unverändert` | grün |

**Ganze Suite:** 37 grün, 1 rot (UC-62 · S1 · 2b). Alle 23 Tests von UC-01 sind grün.

### Frühere Funde

–

### Neue Funde

- **P1** · `api/app/Http/Controllers/AuthController.php:68–70` · 2b, Ablauf 3
  Der Controller ignoriert den Rückgabewert von `update()`. Im Test bricht ein Listener für `updating` das Speichern mit `false` ab. Die API antwortet mit 200 und „Sie sind hier abgemeldet.“ Das Ende ist unverändert. Eine Sekunde später liefert `GET /api/user` mit demselben Schlüssel weiter das Konto. Bei einer Ausnahme antwortet die API wie vorgesehen mit 500.
  **Warum:** Laut Ablauf 3 darf das System die Abmeldung erst bestätigen, wenn es das neue Ende gespeichert hat. Fall 2b verlangt bei gescheitertem Speichern 500 ohne Abmeldebestätigung (`docs/use-cases/uc62-vom-produkt-abmelden.md:37` und `:51`).
  **Behoben (Bauer):** `logout()` prüft jetzt den Rückgabewert von `update()` und bricht mit `abort_unless($saved, 500)` ab, bevor die Bestätigung entsteht; den deutschen Text setzt `bootstrap/app.php` ein. Geändert: `api/app/Http/Controllers/AuthController.php`.
  **Bestätigt (Prüfer):** ja

### Ergebnis

ROT — 12 Tests grün, 1 Test rot, 1 Fund offen.

## Runde 2/3 · GRÜN

### Tests

| Fall | Test | Ergebnis |
|---|---|---|
| Erfolg · Sachbearbeiter | `S1: Abmeldung für Sachbearbeiter beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Teamleiter | `S1: Abmeldung für Teamleiter beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Abteilungsleiter | `S1: Abmeldung für Abteilungsleiter beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Fachstellen | `S1: Abmeldung für Fachstellen beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Entwurfsverfasser | `S1: Abmeldung für Entwurfsverfasser beendet die Anmeldung und lässt sie gespeichert` | grün |
| Erfolg · Administration | `S1: Abmeldung für Administration beendet die Anmeldung und lässt sie gespeichert` | grün |
| 2a | `S1 / 2a: Bei abgelaufener oder schon beendeter Anmeldung bleibt das Ende erhalten` | grün |
| 2b | `S1 / 2b: Scheitert das Speichern, bleibt die Anmeldung gültig und die Bestätigung aus` | grün |
| 2c | `S1 / 2c: Nur der mitgeschickte Schlüssel verliert in allen Fenstern seine Gültigkeit` | grün |
| 2g | `S1 / 2g: Ein Angemeldet-bleiben-Cookie gewährt keinen Zugriff und verdrängt keinen Schlüssel` | grün |
| 3a | `S1 / 3a: Nach verlorener Bestätigung ändert ein zweites Abmelden nichts` | grün |
| 3b | `S1 / 3b: Die Bestätigung gilt nur für dieses Gerät und nennt weder Arbeit noch Schlüssel` | grün |
| Vorgabe | `S1 / Vorgabe: Ohne Schlüssel oder mit falschem Schlüssel bleibt die Anmeldung unverändert` | grün |

**Ganze Suite:** 38 grün, 0 rot. Alle 23 Tests von UC-01 sind grün.

### Frühere Funde

- **P1** · Bestätigt (Prüfer): ja. `logout()` prüft den Rückgabewert vor der Bestätigung (`api/app/Http/Controllers/AuthController.php:68–73`). Im unveränderten Test zu 2b führen sowohl eine Ausnahme als auch der Abbruch mit `false` zu 500 ohne Abmeldebestätigung. Das gespeicherte Ende bleibt unverändert. Der Schlüssel gewährt weiterhin Zugriff auf das eigene Konto.

### Neue Funde

Keine.

### Ergebnis

GRÜN — 13 Tests grün, 0 rot, kein Fund offen.
