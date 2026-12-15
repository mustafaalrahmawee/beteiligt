---
name: bauen
description: Setzt den nächsten Schritt eines Use-Case-Blatts um oder behebt die offenen Funde dieses Schritts, dann Stopp. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "UC-NN [S<n>]"
disable-model-invocation: true
---

# Skill `bauen` — einen Schritt umsetzen oder Funde beheben

Rolle: **Bauer**. Ergebnis: genau ein Schritt des Blatts ist umgesetzt (Status `gebaut`), oder die offenen Funde genau eines Schritts sind behoben. Dann Stopp.

Der Use Case steht in der Anfrage der Person (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts.

## 1. Vorprüfung

- Das Blatt existiert. Sonst: Stopp, melden.
- Kopf-Status ist `Entschieden` oder `In Arbeit (k/n)`. Sonst: Stopp, melden (bei `Blatt`: „Es fehlen Entscheidungen der Person.“).
- Kein Feld „Wahl (Person)“ ist leer. Sonst: Stopp, die leeren Entscheidungen nennen.
- Im Blatt steht keine Markierung `[En]` mehr. Sonst: Stopp, die Stellen nennen („Wahl noch nicht eingearbeitet“).
- Unter „Offene Punkte“ steht keine Abweichung, deren Wahl nicht mit „nicht übernehmen“ beginnt und die noch keine Zeile „Eingearbeitet“ hat. Sonst: Stopp, die Punkte nennen („Zuerst `blatt`: Die Abweichung ist noch nicht eingearbeitet.“).

## 2. Aufgabe bestimmen

Nimm den ersten Schritt in der Tabelle, der nicht `GRÜN` ist. Hat die Person einen Schritt genannt, nimm diesen.

| Status dieses Schritts | Aufgabe |
|---|---|
| `offen` | **Bauen:** den Schritt umsetzen |
| `ROT (Runde r/3)` | **Beheben:** die offenen Funde dieses Schritts aus der Prüfungsdatei beheben |
| `gebaut` | Stopp: „S<n> wartet auf Prüfung.“ |
| `Eskalation` | Stopp: „S<n> wartet auf eine Entscheidung der Person.“ |

Gibt es einen offenen Punkt unter „Offene Punkte“, der diesen Schritt betrifft und keine Wahl hat: Stopp, ihn nennen.

Widerspricht eine Wahl dem übrigen Blatt (z. B. ändert sie „Nachher“, braucht eine neue Regel oder einen Fall, der nicht im Blatt steht): nicht selbst auflösen. Neuer Eintrag unter „Offene Punkte“, Stopp.

## 3. Kontext lesen

1. Abschnitt „Workflow“ in `AGENTS.md`
2. Abschnitt „Projekt“ in `AGENTS.md`
3. Das ganze Blatt, insbesondere: Kopf (Wer, Vorher, Nachher, Bei Fehler), Ablauf, die Fälle und Regeln dieses Schritts (mit Tabellen unter den Regel-Zeilen), alle Entscheidungen mit Wahl
4. Die Dateien unter „Nutzt“ im Kopf des Blatts: diese Klassen und Methoden benutzt du, statt sie neu zu bauen; ihre Muster und Namen übernimmst du
5. Die Pfade der schon gebauten Schritte dieses Blatts
6. Ähnliche vorhandene Endpunkte im Backend-Ordner nach „Woher Muster kommen“ in `AGENTS.md`
7. Beim Beheben zusätzlich: die Prüfungsdatei dieses Schritts (`docs/use-cases/ucNN-<slug>-sN-pruefung.md`) und die fehlschlagenden Tests – nur lesen
8. Im Regel-Register von `docs/use-cases/use-cases.md`: Zeigt bei einer Regel „Ersetzt durch“ auf eine Regel dieses Schritts, ist das ihre alte ID. Die Stellen findest du mit `grep <alte ID>` im Backend-Ordner.

Brauchst du etwas, das in keiner dieser Quellen steht: nicht raten. Neuer Eintrag unter „Offene Punkte“, Stopp.

## 4. Umsetzen

**Bauen:**
- Nur was dieser Schritt laut Tabelle tut, mit allen seinen Fällen. Nichts aus späteren Schritten.
- Übernimm die Muster aus dem gelesenen Code (Benennung, Ordner, Aufbau). Legt das Blatt ein Muster fest, gilt das Blatt.
- An jeder Stelle, an der eine Regel geprüft wird: einzeiliger Kommentar mit ID und Satz der Regel.
- Der Endpunkt antwortet mit dem Erfolgs-Statuscode aus der Schritt-Tabelle und in jedem Fall mit dem Statuscode aus „Fälle“, jeweils in der Antwortform der vorhandenen Endpunkte. Die Antwort sagt, was der Akteur nach „Ablauf“ und „Fälle“ erfährt. Was er nach dem Blatt nicht erfahren soll, verrät sie nicht. Den Wortlaut wählst du selbst, wenn das Blatt keinen festlegt; hat die Antwort keinen Inhalt (z. B. 204), genügt der Statuscode.
- Den Endpunkt darf aufrufen, wer im Kopf unter „Wer“ steht. Stehen dort mehrere Gruppen, darf es jede von ihnen, und für alle gilt dasselbe; was nur für eine Gruppe gilt, steht im Blatt als Regel mit einem Fall. Wie der Code Gruppen unterscheidet, übernimmst du aus dem vorhandenen Code; gibt es dafür noch kein Muster und legt das Blatt keines fest: offener Punkt.
- Nach Erfolg gilt, was unter „Nachher“ steht. Nach jedem Fall gilt, was unter „Bei Fehler“ steht (z. B. „Es wird nichts geändert“), außer der Fall nennt selbst eine andere Änderung.
- Steht bei einer Regel „einstellbar“, kommt ihr Wert (Zahl, Frist, Grenze) in die Einstellungen, nicht fest in den Code. Wo Einstellungen liegen, übernimmst du aus dem vorhandenen Code; gibt es noch keine: offener Punkt.
- Hat eine Regel eine Tabelle (Bereiche), setzt du jede Zeile um, mit genau den Grenzen aus der Tabelle.
- Gibt es zu einer Regel dieses Schritts eine alte ID (Kontext 8), ist der Schritt schon gebaut und wurde nach einer Ersetzung wieder auf `offen` gesetzt. Dann änderst du nur die Stellen mit der alten ID nach der neuen Regel; ihr Kommentar bekommt neue ID und neuen Satz. Sonst änderst du nichts.
- Nennt unter „Offene Punkte“ eine Zeile „Eingearbeitet“ diesen Schritt als wieder offen und gibt es seinen Code schon, wurde er nach einer Änderung des Blatts zurückgesetzt. Dann änderst du nur, was die dort genannten Stellen betrifft. Sonst änderst du nichts.

**Beheben:**
- Bearbeite jeden offenen Fund dieses Schritts. Ändere nur, was der Fund betrifft.
- Tests änderst du nie. Hältst du einen Test oder Fund für falsch, schreibst du in „Behoben“: `Einspruch: <Grund>` und änderst dafür nichts.

**Beide:**
- Führe die vorhandenen Tests und den Linter aus (Befehle im Abschnitt „Projekt“ von `AGENTS.md`), um nichts kaputt zu machen. Schreibe keine neuen Tests; das ist Sache des Prüfers. Tests mit einer alten Regel-ID im Namen und Tests zu Stellen, die nach einer Abweichung geändert wurden, dürfen danach rot sein; du änderst sie nicht und nennst sie in der Meldung.

## 5. Nachtragen

- Schritt-Status: `gebaut`
- Kopf-Status: `In Arbeit (k/n)` (k = Zahl der GRÜNEN Schritte)
- In `docs/use-cases/use-cases.md`, Spalte „Code“ dieses Use Case: die wichtigsten Pfade dieses Schritts ergänzen (die Dateien, die ein späterer Use Case benutzen müsste). Sonst änderst du in `docs/use-cases/use-cases.md` nichts.
- Beim Beheben: in der Prüfungsdatei bei jedem bearbeiteten Fund das Feld „Behoben“: was geändert wurde, in welcher Datei. In der Prüfungsdatei schreibst du nur in „Behoben“, nie in „Bestätigt“, und du löschst nichts.

## 6. Meldung und Stopp

Melde in wenigen Zeilen:
- Schritt und Aufgabe (gebaut oder Funde behoben)
- geänderte und neue Dateien
- was du selbst festgelegt hast und nicht im Blatt stand (kurz, je eine Zeile)
- Einsprüche und neue offene Punkte
- Ergebnis von vorhandenen Tests und Linter

Dann stoppen. Die Person liest den Code und ruft danach `pruefen` auf.
