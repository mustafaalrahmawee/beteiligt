---
name: pruefen
description: Prüft einen gebauten Schritt eines Use-Case-Blatts, schreibt und führt Tests aus, protokolliert Funde, dann Stopp. Nur auf ausdrücklichen Aufruf der Person.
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
3. Das ganze Blatt, insbesondere: Kopf (Wer, Vorher, Nachher, Bei Fehler), Ablauf, die Fälle und Regeln dieses Schritts (mit Tabellen unter den Regel-Zeilen), alle Entscheidungen mit Wahl, Schritt-Tabelle
4. Die Prüfungsdatei dieses Schritts (`docs/use-cases/ucNN-<slug>-sN-pruefung.md`), falls vorhanden: alle bisherigen Runden. Prüfungsdateien anderer Schritte liest du nicht.
5. Den Code dieses Schritts: die Änderungen seit dem letzten Commit und die Pfade aus der Spalte „Code“ dieses Use Case in `docs/use-cases/use-cases.md`, die zu diesem Schritt gehören
6. Zum Vergleich: ähnliche vorhandene Endpunkte und deren Tests nach „Woher Muster kommen“ in `AGENTS.md`
7. Im Regel-Register von `docs/use-cases/use-cases.md`: Zeigt bei einer Regel „Ersetzt durch“ auf eine Regel dieses Schritts, ist das ihre alte ID.

## 3. Code prüfen

Prüfe gegen das Blatt, nicht gegen deine Vorlieben:
- Antwortet der Endpunkt bei Erfolg mit dem Statuscode aus der Schritt-Tabelle und in jedem Fall dieses Schritts mit dem Statuscode aus „Fälle“?
- Sagt die Antwort, was der Akteur nach „Ablauf“ und „Fälle“ erfährt, und verrät sie nichts, was er nach dem Blatt nicht erfahren soll? Der Wortlaut ist frei, wenn das Blatt keinen festlegt; hat die Antwort keinen Inhalt (z. B. 204), genügt der Statuscode.
- Stehen im Kopf unter „Wer“ mehrere Gruppen: Kann jede von ihnen den Endpunkt mit Erfolg aufrufen? Was nur für eine Gruppe gilt, steht im Blatt als Regel mit einem Fall; sonst gilt für alle dasselbe.
- Gilt nach Erfolg, was unter „Nachher“ steht? Gilt nach jedem Fall, was unter „Bei Fehler“ steht, außer der Fall nennt selbst eine andere Änderung?
- Wird jede Regel dieses Schritts an einer Stelle geprüft, und steht dort ihr Kommentar mit ID?
- Steht bei einer Regel „einstellbar“: Liegt ihr Wert in den Einstellungen und nicht fest im Code?
- Hat eine Regel eine Tabelle (Bereiche): Ist jede Zeile umgesetzt, mit genau den Grenzen aus der Tabelle?
- Sind die gewählten Entscheidungen umgesetzt?
- Steht im Code dieses Schritts noch eine alte Regel-ID (Kontext 7)?
- Folgt der Code den Mustern der vorhandenen Endpunkte (Benennung, Antwortform, Fehlerform, Berechtigungen), soweit das Blatt nichts anderes festlegt?
- Baut der Schritt etwas, das zu einem späteren Schritt gehört oder gar nicht im Blatt steht?
- Bei einer Folgerunde: Ist jeder Fund mit „Behoben“ wirklich behoben? Ist ein Einspruch berechtigt?

Ein Fund ist nur, was du mit Datei und Zeile belegen kannst und was einer Stelle im Blatt oder einem belegbaren Muster im vorhandenen Code (mit Datei und Zeile) widerspricht. Stil-Vorlieben sind keine Funde.

## 4. Tests schreiben und ausführen

- Genau ein Test für den Erfolg des Schritts und genau ein Test pro Fall dieses Schritts. Name nach „Nummern und Namen“ in `AGENTS.md`. Ort nach dem Abschnitt „Projekt“ in `AGENTS.md`; Aufbau wie die vorhandenen Tests.
- Stehen im Kopf des Blatts unter „Wer“ mehrere Gruppen: ein Test für den Erfolg pro Gruppe, jeder ruft den Endpunkt als diese Gruppe auf. Die Tests pro Fall bleiben je einer. Wie ein Test als eine bestimmte Gruppe aufruft, übernimmst du aus den vorhandenen Tests. Lässt sich im Projekt nicht unterscheiden, als welche Gruppe ein Aufruf geschieht, bleibt es bei einem Test für den Erfolg, und du vermerkst das in der Runde.
- Hat eine Regel dieses Schritts eine Tabelle (Bereiche): zusätzlich pro Grenze ein Test mit den Werten auf beiden Seiten der Grenze (z. B. 5 und 6, 10 und 11).
- Die Tests entstehen aus dem Blatt: Statuscode aus Schritt-Tabelle oder „Fälle“, was der Akteur erfährt, nach „Ablauf“ oder „Fälle“, Datenbestand danach nach „Nachher“ oder „Bei Fehler“, also auch das, was sich **nicht** ändern darf. Schreibe keine Tests, die nur bestätigen, was der Code gerade tut.
- In einer Folgerunde: vorhandene Tests behalten. Ändere einen Test nur, wenn er dem Blatt widerspricht (dein eigener Fehler), und vermerke das in der Runde.
- Tests mit einer alten Regel-ID im Namen widersprechen dem Blatt: Name und erwartete Werte an die neue Regel anpassen, fehlende Grenztests ergänzen, in der Runde vermerken.
- Nennt im Blatt unter „Offene Punkte“ eine Zeile „Eingearbeitet“ diesen Schritt als wieder offen, wurde das Blatt geändert. Tests zu den dort genannten Stellen widersprechen dann dem Blatt: an das Blatt anpassen, Tests für neue Fälle ergänzen, in der Runde vermerken.
- Jeder Test ruft den Endpunkt über HTTP auf, so wie ein Client es tut, und prüft Statuscode, Antwortform und den Datenbestand danach. Interne Klassen werden nicht direkt getestet. Fälle, die sich über die API nicht auslösen lassen (z. B. ein Teil schlägt intern fehl), werden durch gezieltes Ersetzen dieses Teils im Test ausgelöst.
- Führe die Tests dieses Schritts aus, danach die ganze Suite. Ein Test eines früheren Schritts, der jetzt rot ist, ist ein Fund.

## 5. Runde schreiben

Lege die Prüfungsdatei dieses Schritts aus der Vorlage an, falls sie fehlt. Hänge eine neue Runde unten an; frühere Runden bleiben, wie sie sind, nichts wird gelöscht. In der Prüfungsdatei schreibst du nie in „Behoben“; das füllt nur der Bauer.
- Runde r = Zahl der bisherigen Runden dieses Schritts + 1 (gezählt ab dem letzten Abschnitt „Neu wegen …“, falls es einen gibt)
- Ist die letzte Runde in der Datei GRÜN, wurde der Schritt nach einer Ersetzung oder nach einer Änderung des Blatts neu gebaut: Schreibe zuerst `## Neu wegen BR-NNN` (die neue Regel) oder `## Neu wegen O<n>` (der eingearbeitete offene Punkt des Blatts). Die Zählung beginnt danach wieder bei Runde 1; Runden davor zählen nicht mehr. Die Funde P… zählen weiter.
- „Frühere Funde“ nur ab Runde 2; in Runde 1 steht dort „–“
- Tabelle: Erfolg (bei mehreren Gruppen unter „Wer“ eine Zeile pro Gruppe: „Erfolg · <Gruppe>“), jeder Fall dieses Schritts und jede Grenze, ihr Test, grün oder rot (bei rot: gekürzte Fehlermeldung)
- Frühere Funde dieses Schritts: Feld „Bestätigt (Prüfer)“ füllen (`ja` oder `nein: <Grund>`, dann gilt der Fund als wieder offen); bei Einspruch: `berechtigt` (Fund geschlossen) oder `nicht berechtigt: <Grund>` (wird offener Punkt für die Person)
- Neue Funde: fortlaufende Nummer P… über alle Runden dieser Datei (Runde 2 beginnt nach dem letzten P aus Runde 1), Datei:Zeile, betroffene Regel oder Fall, was falsch ist, warum (mit Verweis auf die Stelle im Blatt oder auf das Muster im vorhandenen Code)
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
