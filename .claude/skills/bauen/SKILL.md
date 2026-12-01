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

## 2. Aufgabe bestimmen

Nimm den ersten Schritt in der Tabelle, der nicht `GRÜN` ist. Hat die Person einen Schritt genannt, nimm diesen.

| Status dieses Schritts | Aufgabe |
|---|---|
| `offen` | **Bauen:** den Schritt umsetzen |
| `ROT (Runde r/3)` | **Beheben:** die offenen Funde dieses Schritts aus der Prüfungsdatei beheben |
| `gebaut` | Stopp: „S<n> wartet auf Prüfung.“ |
| `Eskalation` | Stopp: „S<n> wartet auf eine Entscheidung der Person.“ |

Gibt es einen offenen Punkt unter „Offene Punkte“, der diesen Schritt betrifft und keine Wahl hat: Stopp, ihn nennen.

## 3. Kontext lesen

1. Abschnitt „Workflow“ in `AGENTS.md`
2. Abschnitt „Projekt“ in `AGENTS.md`
3. Das ganze Blatt, insbesondere: Ablauf, Fälle und Regelkarten dieses Schritts, alle Entscheidungen mit Wahl, „Vom Schreiber entschieden“
4. Die Blätter unter „Baut auf“ und die Pfade in deren Zeile „Code“: diese Dateien lesen, um vorhandene Muster, Klassen und Namen zu übernehmen
5. Die Pfade der schon gebauten Schritte dieses Blatts
6. Ähnliche vorhandene Endpunkte im Backend-Ordner nach „Woher Muster kommen“ in `AGENTS.md`
7. Beim Beheben zusätzlich: die Prüfungsdatei (alle Runden dieses Schritts) und die fehlschlagenden Tests – nur lesen

Brauchst du etwas, das in keiner dieser Quellen steht: nicht raten. Neuer Eintrag unter „Offene Punkte“, Stopp.

## 4. Umsetzen

**Bauen:**
- Nur was dieser Schritt laut Tabelle tut, mit allen seinen Fällen. Nichts aus späteren Schritten.
- Übernimm die Muster aus dem gelesenen Code (Benennung, Ordner, Aufbau). Legt das Blatt ein Muster fest, gilt das Blatt.
- An jeder Stelle, an der eine Regel geprüft wird: einzeiliger Kommentar mit ID und Satz der Regel.
- Der Endpunkt antwortet mit den Statuscodes aus den Beispielen des Blatts und der Antwortform der vorhandenen Endpunkte, auch in jedem Fall aus „Was schiefgehen kann“.

**Beheben:**
- Bearbeite jeden offenen Fund dieses Schritts. Ändere nur, was der Fund betrifft.
- Tests änderst du nie. Hältst du einen Test oder Fund für falsch, schreibst du in „Behoben“: `Einspruch: <Grund>` und änderst dafür nichts.

**Beide:**
- Führe die vorhandenen Tests und den Linter aus (Befehle im Abschnitt „Projekt“ von `AGENTS.md`), um nichts kaputt zu machen. Schreibe keine neuen Tests; das ist Sache des Prüfers.

## 5. Nachtragen

- Schritt-Status: `gebaut`
- Kopf-Status: `In Arbeit (k/n)` (k = Zahl der GRÜNEN Schritte)
- Kopf-Code: die wichtigsten Pfade dieses Schritts ergänzen (die Dateien, die ein späterer Use Case lesen müsste)
- „Geprüft in“ jeder Regel, die du in diesem Schritt umgesetzt hast: Datei und Methode oder Klasse
- Beim Beheben: in der Prüfungsdatei bei jedem bearbeiteten Fund das Feld „Behoben“: was geändert wurde, in welcher Datei

## 6. Meldung und Stopp

Melde in wenigen Zeilen:
- Schritt und Aufgabe (gebaut oder Funde behoben)
- geänderte und neue Dateien
- was du selbst festgelegt hast und nicht im Blatt stand (kurz, je eine Zeile)
- Einsprüche und neue offene Punkte
- Ergebnis von vorhandenen Tests und Linter

Dann stoppen. Die Person liest den Code und ruft danach `pruefen` auf.
