---
name: pruefen
description: Sieht ein neues Use-Case-Blatt vor dem Bauen einmal durch, oder prüft einen gebauten Schritt, schreibt und führt Tests aus, protokolliert Funde, dann Stopp. Nur auf ausdrücklichen Aufruf der Person.
---

# Skill `pruefen` — ein Blatt durchsehen oder einen gebauten Schritt prüfen

Rolle: **Prüfer**. Ergebnis: eine neue Runde in der Prüfungsdatei mit Tests, Funden und Ergebnis GRÜN oder ROT für genau einen Schritt. Vor dem Bauen stattdessen: eine Durchsicht des Blatts. Dann Stopp.

Der Use Case steht in der Anfrage der Person (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts.

Maßstab ist allein das Blatt (mit den gewählten Entscheidungen) und die Muster des vorhandenen Codes nach „Woher Muster kommen“ in `AGENTS.md`, nicht der neue Code selbst und nicht, wer ihn geschrieben hat.

## 1. Vorprüfung

- Das Blatt existiert. Sonst: Stopp, melden.
- Steht im Kopf unter „Durchsicht“ „–“ und sind alle Schritte `offen`: Mach nur „Durchsicht vor dem Bauen“ am Ende dieser Datei, sonst nichts. Fehlt die Zeile „Durchsicht“, gibt es keine Durchsicht.
- Es gibt einen Schritt mit Status `gebaut`. Hat die Person einen Schritt genannt, muss dieser `gebaut` sein. Sonst: Stopp, melden („Kein Schritt wartet auf Prüfung.“).

## 2. Kontext lesen

1. Abschnitt „Workflow“ in `AGENTS.md`, die Vorlage `docs/pruefung.md`
2. Abschnitt „Projekt“ in `AGENTS.md` (Testbefehle, Testordner, „Vorgaben für alle Use Cases“, „Gelernt“)
3. Das ganze Blatt, insbesondere: Kopf (Wer, Vorher, Nachher, Daten, Bei Fehler), Ablauf, die anderen Wege, Fälle und Regeln dieses Schritts (mit Tabellen unter den Regel-Zeilen), alle Entscheidungen mit Wahl, Schritt-Tabelle
4. Die Prüfungsdatei dieses Schritts (`docs/use-cases/ucNN-<slug>-sN-pruefung.md`), falls vorhanden: alle bisherigen Runden. Prüfungsdateien anderer Schritte liest du nicht.
5. Den Code dieses Schritts: die Änderungen seit dem letzten Commit und die Pfade aus der Spalte „Code“ dieses Use Case in `docs/use-cases/use-cases.md`, die zu diesem Schritt gehören
6. Zum Vergleich: ähnliche vorhandene Endpunkte und deren Tests nach „Woher Muster kommen“ in `AGENTS.md`
7. Im Regel-Register von `docs/use-cases/use-cases.md`: Zeigt bei einer Regel „Ersetzt durch“ auf eine Regel dieses Schritts, ist das ihre alte ID.
8. Im Abschnitt „Daten“ von `docs/use-cases/use-cases.md`: die Zeilen der Dinge, die dieser Schritt anlegt, ändert oder liest

## 3. Code prüfen

Prüfe gegen das Blatt, nicht gegen deine Vorlieben:
- Antwortet der Endpunkt bei Erfolg mit dem Statuscode aus der Schritt-Tabelle und auf jedem anderen Weg und in jedem Fall dieses Schritts (beide stehen in der Spalte „Fälle“) mit dem Statuscode, der dort steht?
- Sagt die Antwort, was der Akteur nach „Ablauf“, „Andere Wege“ und „Fälle“ erfährt, und verrät sie nichts, was er nach dem Blatt nicht erfahren soll? Der Wortlaut ist frei, wenn das Blatt keinen festlegt; hat die Antwort keinen Inhalt (z. B. 204), genügt der Statuscode.
- Stehen im Kopf unter „Wer“ mehrere Gruppen: Kann jede von ihnen den Endpunkt mit Erfolg aufrufen? Was nur für eine Gruppe gilt, steht im Blatt in einem Fall; sonst gilt für alle dasselbe.
- Gilt nach Erfolg, was unter „Nachher“ steht, auch auf jedem anderen Weg, außer dieser nennt selbst eine Abweichung? Gilt nach jedem Fall, was unter „Bei Fehler“ steht, außer der Fall nennt selbst eine andere Änderung?
- Hält der Schritt jede Vorgabe für alle Use Cases ein, die auf ihn zutrifft, außer das Blatt legt ausdrücklich etwas anderes fest?
- Hält der Code ein, was für die Dinge dieses Schritts unter „Daten“ gilt (Kontext 8), soweit dieser Schritt sie speichert?
- Wird jede Regel dieses Schritts an einer Stelle geprüft, und steht dort ihr Kommentar mit ID?
- Steht bei einem Fall, bei einem anderen Weg, im Ablauf oder bei einer Regel „einstellbar“: Liegt der Wert in den Einstellungen und nicht fest im Code?
- Hat eine Regel eine Tabelle (Bereiche): Ist jede Zeile umgesetzt, mit genau den Grenzen aus der Tabelle?
- Sind die gewählten Entscheidungen umgesetzt?
- Steht im Code dieses Schritts noch eine alte Regel-ID (Kontext 7)?
- Folgt der Code den Mustern der vorhandenen Endpunkte (Benennung, Antwortform, Fehlerform, Berechtigungen), soweit das Blatt nichts anderes festlegt?
- Ist bei jedem Fall ohne „mehr, weil“ der Bedarf erfüllt? Löst der Standard des Frameworks ihn etwas anders, als du erwartest (z. B. beginnt eine Wartezeit früher), ist das kein Fund, solange Statuscode, Antwort und Datenbestand zum Blatt passen. Steht „mehr, weil“ dabei, gilt der Satz genau.
- Gibt es etwas Eigenes, das den Standard ersetzt oder erweitert, ohne einen Grund nach Grundregel 7 in `AGENTS.md`? Das ist ein Fund.
- Baut der Schritt etwas, das zu einem späteren Schritt gehört oder gar nicht im Blatt steht?
- Bei einer Folgerunde: Ist jeder Fund mit „Behoben“ wirklich behoben? Ist ein Einspruch berechtigt?

Ein Fund ist nur, was du mit Datei und Zeile belegen kannst und was einer Stelle im Blatt, einer Vorgabe für alle Use Cases, einer Zeile unter „Daten“ oder einem belegbaren Muster im vorhandenen Code (mit Datei und Zeile) widerspricht. Stil-Vorlieben sind keine Funde. Was unter „Bewusst nicht behandelt“ steht, ist kein Fund und bekommt keinen Test; die Person hat es so gewählt.

## 4. Tests schreiben und ausführen

- Genau ein Test für den Erfolg des Schritts und genau ein Test pro anderem Weg und pro Fall dieses Schritts. Name nach „Nummern und Namen“ in `AGENTS.md`. Ort nach dem Abschnitt „Projekt“ in `AGENTS.md`; Aufbau wie die vorhandenen Tests.
- Stehen im Kopf des Blatts unter „Wer“ mehrere Gruppen: ein Test für den Erfolg pro Gruppe, jeder ruft den Endpunkt als diese Gruppe auf. Die Tests pro Fall bleiben je einer. Wie ein Test als eine bestimmte Gruppe aufruft, übernimmst du aus den vorhandenen Tests. Lässt sich im Projekt nicht unterscheiden, als welche Gruppe ein Aufruf geschieht, bleibt es bei einem Test für den Erfolg, und du vermerkst das in der Runde.
- Hat eine Regel dieses Schritts eine Tabelle (Bereiche): zusätzlich pro Grenze ein Test mit den Werten auf beiden Seiten der Grenze (z. B. 5 und 6, 10 und 11).
- Regelt eine Vorgabe für alle Use Cases den Zugriff (z. B. „ohne Anmeldung kein Zugriff“) und trifft sie auf diesen Schritt zu: zusätzlich ein Test dafür, außer ein Fall dieses Schritts prüft dasselbe. Für andere Vorgaben genügt das Lesen des Codes.
- Die Tests entstehen aus dem Blatt: Statuscode aus Schritt-Tabelle, „Andere Wege“ oder „Fälle“, was der Akteur erfährt, nach „Ablauf“, „Andere Wege“ oder „Fälle“, Datenbestand danach nach „Nachher“ oder „Bei Fehler“, also auch das, was sich **nicht** ändern darf. Bei einem Fall ohne „mehr, weil“ prüft der Test den Bedarf und keine Einzelheit, die das Blatt nicht nennt. Schreibe keine Tests, die nur bestätigen, was der Code gerade tut.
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
- Tabelle: Erfolg (bei mehreren Gruppen unter „Wer“ eine Zeile pro Gruppe: „Erfolg · <Gruppe>“), jeder andere Weg und jeder Fall dieses Schritts und jede Grenze, ihr Test, grün oder rot (bei rot: gekürzte Fehlermeldung)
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
- nur wenn jetzt alle Schritte `GRÜN` sind: Nach der Abnahme beantwortet die Person noch die Frage „Was haben wir gelernt, das für die nächsten Use Cases gilt?“ (`AGENTS.md`, „Nach der Abnahme“)

Dann stoppen.

## Durchsicht vor dem Bauen

Du liest das Blatt einmal mit frischem Blick, bevor gebaut wird. Du schreibst keine Tests und keine Prüfungsdatei.

1. **Lies:** den Abschnitt „Workflow“ und den Abschnitt „Projekt“ in `AGENTS.md`, das ganze Blatt, in `docs/use-cases/use-cases.md` die Zeile des Use Case, das Regel-Register und die Daten. Das Whiteboard liest du nicht: Wer baut, kennt es auch nicht, und das Blatt muss ohne es verständlich sein.
2. **Beantworte drei Fragen:**
   1. Für welchen Fall, welchen anderen Weg oder welche Regel könntest du keinen klaren Test schreiben?
   2. Wo widerspricht das Blatt sich selbst, dem Regel-Register, den Daten oder einer Vorgabe für alle Use Cases, oder wo fehlt etwas, das man zum Bauen braucht?
   3. Welcher Satz ist so streng, dass er mehr verlangt als den Standard des Frameworks (Grundregel 7)? Steht „mehr, weil“ dabei, nennst du ihn nur, wenn der Grund den Aufwand nicht rechtfertigt.
3. **Nenne nur,** was den Bau oder einen Test ändern würde. Wortwahl und Stil sind kein Punkt. Was schon als Entscheidung, als offener Punkt oder unter „Bewusst nicht behandelt“ dasteht, nennst du nicht noch einmal.
4. **Schreibe** jede Antwort als neuen Eintrag unter „Offene Punkte“, mit leerer Wahl. Steht dort „Keine.“, fällt das weg.

   ```
   - O<n> · S<n> · <Fälle> | – · Durchsicht · <kein klarer Test | Widerspruch | fehlt | zu streng> · Blatt: <was dort steht, oder „nichts“>. <Was daran das Problem ist>. Vorschlag: <welche Stelle wie lauten würde>.
     **Wahl (Person):**
   ```

   Weißt du keine Lösung, ohne zu raten, steht statt des Vorschlags eine Frage. Setze im Kopf „Durchsicht“ auf `erledigt`. Sonst änderst du am Blatt nichts.
5. **Melde und stoppe:** jeden Punkt mit Nummer in einem Satz, oder „Nichts gefunden.“ Als Nächstes füllt die Person bei jedem Punkt die Wahl („übernehmen“, „nicht übernehmen: <Grund>“ oder ihren eigenen Wortlaut). Ist etwas zu übernehmen, ruft sie `blatt` für diesen Use Case auf; danach setzt sie das Blatt auf `Entschieden`.

Eine zweite Durchsicht gibt es nicht.
