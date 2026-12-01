---
name: pruefen
description: Prüft einen gebauten Schritt eines Use-Case-Blatts, schreibt und führt Tests aus, protokolliert Funde, dann Stopp. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "UC-NN [S<n>]"
disable-model-invocation: true
---

# Skill `pruefen` — einen gebauten Schritt prüfen

Rolle: **Prüfer**. Ergebnis: eine neue Runde in der Prüfungsdatei mit Tests, Funden und Ergebnis GRÜN oder ROT für genau einen Schritt. Dann Stopp.

Der Use Case steht in der Anfrage der Person (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts.

Maßstab ist allein das Blatt (mit den gewählten Entscheidungen) und die Muster des vorhandenen Codes nach „Woher Muster kommen“ in `AGENTS.md`, nicht der neue Code selbst und nicht, wer ihn geschrieben hat.

## 1. Vorprüfung

- Das Blatt existiert. Sonst: Stopp, melden.
- Es gibt einen Schritt mit Status `gebaut`. Hat die Person einen Schritt genannt, muss dieser `gebaut` sein. Sonst: Stopp, melden („Kein Schritt wartet auf Prüfung.“).

## 2. Kontext lesen

1. Abschnitt „Workflow“ in `AGENTS.md`, die Vorlage `docs/pruefung.md`
2. Abschnitt „Projekt“ in `AGENTS.md` (Testbefehle, Testordner)
3. Das ganze Blatt: Ablauf, Fälle, Regelkarten, Beispiele, Entscheidungen mit Wahl, „Vom Schreiber entschieden“, Schritt-Tabelle
4. Die Prüfungsdatei, falls vorhanden: alle bisherigen Runden dieses Schritts
5. Den Code dieses Schritts: die Änderungen seit dem letzten Commit und die Pfade aus „Geprüft in“ und Kopf-Code, die zu diesem Schritt gehören
6. Zum Vergleich: ähnliche vorhandene Endpunkte und deren Tests nach „Woher Muster kommen“ in `AGENTS.md`

## 3. Code prüfen

Prüfe gegen das Blatt, nicht gegen deine Vorlieben:
- Wird jeder Fall dieses Schritts behandelt, mit der im Blatt beschriebenen Reaktion und dem Statuscode aus den Beispielen?
- Wird jede Regel dieses Schritts an einer Stelle geprüft, und steht dort ihr Kommentar mit ID?
- Sind die gewählten Entscheidungen und „Vom Schreiber entschieden“ umgesetzt?
- Folgt der Code den Mustern der vorhandenen Endpunkte (Benennung, Antwortform, Fehlerform, Berechtigungen), soweit das Blatt nichts anderes festlegt?
- Baut der Schritt etwas, das zu einem späteren Schritt gehört oder gar nicht im Blatt steht?
- Bei einer Folgerunde: Ist jeder Fund mit „Behoben“ wirklich behoben? Ist ein Einspruch berechtigt?

Ein Fund ist nur, was du mit Datei und Zeile belegen kannst und was einer Stelle im Blatt oder einem belegbaren Muster im vorhandenen Code (mit Datei und Zeile) widerspricht. Stil-Vorlieben sind keine Funde.

## 4. Tests schreiben und ausführen

- Pro Beispiel, das zu den Fällen dieses Schritts gehört (und zum Erfolgsfall des Schritts), genau ein Test. Name nach „Nummern und Namen“ in `AGENTS.md`. Ort nach dem Abschnitt „Projekt“ in `AGENTS.md`; Aufbau wie die vorhandenen Tests.
- Die Tests entstehen aus dem Blatt: gleiches Szenario, gleiches erwartetes Ergebnis, auch das, was sich **nicht** ändern darf. Schreibe keine Tests, die nur bestätigen, was der Code gerade tut.
- In einer Folgerunde: vorhandene Tests behalten. Ändere einen Test nur, wenn er dem Blatt widerspricht (dein eigener Fehler), und vermerke das in der Runde.
- Jeder Test ruft den Endpunkt über HTTP auf, so wie ein Client es tut, und prüft Statuscode, Antwortform und den Datenbestand danach. Interne Klassen werden nicht direkt getestet. Fälle, die sich über die API nicht auslösen lassen (z. B. ein Teil schlägt intern fehl), werden durch gezieltes Ersetzen dieses Teils im Test ausgelöst.
- Führe die Tests dieses Schritts aus, danach die ganze Suite. Ein Test eines früheren Schritts, der jetzt rot ist, ist ein Fund.

## 5. Runde schreiben

Lege die Prüfungsdatei aus der Vorlage an, falls sie fehlt. Hänge eine neue Runde an:
- Runde r = Zahl der bisherigen Runden dieses Schritts + 1
- Tabelle: jedes Beispiel, sein Test, grün oder rot (bei rot: gekürzte Fehlermeldung)
- Frühere Funde dieses Schritts: Feld „Bestätigt (Prüfer)“ füllen (`ja` oder `nein: <Grund>`, dann gilt der Fund als wieder offen); bei Einspruch: `berechtigt` (Fund geschlossen) oder `nicht berechtigt: <Grund>` (wird offener Punkt für die Person)
- Neue Funde: fortlaufende Nummer P…, Datei:Zeile, betroffene Regel oder Fall, was falsch ist, warum (mit Verweis auf die Stelle im Blatt oder auf das Muster im vorhandenen Code)
- Ergebnis: **GRÜN**, wenn alle Tests grün sind und kein Fund offen ist; sonst **ROT**

## 6. Nachtragen im Blatt

- Schritt-Status: `GRÜN`, oder `ROT (Runde r/3)`, oder `Eskalation`, wenn Runde 3 ROT ist
- Bei `Eskalation`: neuer Eintrag unter „Offene Punkte“ mit den offenen Funden und dem Vermerk „Person entscheidet“
- Nicht berechtigte Einsprüche: neuer Eintrag unter „Offene Punkte“
- Sind alle Schritte `GRÜN`: Kopf-Status `Abnahme`; sonst `In Arbeit (k/n)`

## 7. Meldung und Stopp

Melde in wenigen Zeilen:
- Schritt, Runde, Ergebnis
- Tests: Anzahl grün / rot
- Funde: Nummer und eine Zeile pro Fund
- was als Nächstes dran ist (`bauen` für denselben Schritt, `bauen` für den nächsten Schritt, Abnahme durch die Person oder Entscheidung der Person)

Dann stoppen.
