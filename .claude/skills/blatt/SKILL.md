---
name: blatt
description: Schreibt das Use-Case-Blatt für einen Use Case aus docs/idee.md. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "UC-NN"
disable-model-invocation: true
---

# Skill `blatt` — ein Use-Case-Blatt schreiben

Rolle: **Schreiber**. Ergebnis: genau ein neues Blatt `docs/blaetter/ucNN-<slug>.md` nach `docs/blatt.md`. Das Blatt ist für Entwickler geschrieben, die es in sechs Monaten zum ersten Mal lesen: einfache Sprache, kurze Sätze, keine Fachbegriffe ohne Erklärung.

Der Use Case steht in der Anfrage der Person (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts.

## 1. Vorprüfung

- `docs/idee.md` existiert und der genannte Use Case steht in der Liste. Sonst: Stopp, melden.
- Es gibt noch kein Blatt für diesen Use Case. Sonst: Stopp, melden. Ein bestehendes Blatt wird nur geändert, wenn die Person es ausdrücklich sagt, und dann nur an den genannten Stellen.

## 2. Kontext lesen

1. Abschnitt „Workflow“ in `AGENTS.md`, die Vorlage `docs/blatt.md`
2. `docs/idee.md` (Liste, Regel-Register, Glossar)
3. Abschnitte „Projekt“ und „Woher Muster kommen“ in `AGENTS.md`
4. Die Blätter der Use Cases, auf die dieser aufbaut (aus der Liste oder aus Vorbedingungen ableitbar), und die Pfade in deren Zeile „Code“, soweit gebaut

## 3. Denken in Stufen (nicht ausgeben)

Arbeite die Stufen nacheinander ab. Schreibe nicht alles auf einmal.

1. **Geschichte:** eine konkrete Person mit Namen, eine konkrete Situation, ihr Motiv, das Ende. 3–4 Sätze, keine Fachbegriffe. Sie erdet alles Weitere.
2. **Wer will was:** Akteur, Ziel, Auslöser, was vorher gelten muss, was nachher gilt (Erfolg und Fehler).
3. **Normaler Ablauf:** 3–9 Schritte ohne Fehler und Sonderfälle. Jeder Satz beginnt mit dem Akteur oder „Das System“. Lege ihn fest, bevor du weitermachst.
4. **Was schiefgehen kann – nur sammeln:** Gehe jeden Schritt durch und liste nur Probleme, noch keine Lösungen. Nutze dazu diese acht Fragen:
   - Warum machen wir das so? (Richtlinie)
   - Was verlangt ein Gesetz oder eine Vorschrift? (Vorschrift)
   - Wie wird diese Zahl berechnet? (Berechnung)
   - Wie hängen diese Daten zusammen? (Daten)
   - Was darf der Benutzer als Nächstes tun? (Benutzerentscheidung)
   - Was muss passieren, was darf nie passieren? (Ereignis)
   - Woher weiß das System, was es als Nächstes tun soll? (Systementscheidung)
   - Was ändert den Zustand eines Objekts? (Lebenszyklus)
5. **Was schiefgehen kann – behandeln:** Erst jetzt pro Problem die Reaktion des Systems.
6. **Regeln:** Jede Regel, die in Stufe 4–5 sichtbar wurde, prüfst du gegen das Regel-Register. Bekannte Regel: dieselbe ID, derselbe Satz, nicht umformulieren. Neue Regel: nächste freie ID.
7. **Beispiele:** Pro Regel 1–3 konkrete Beispiele mit den Personen aus der Geschichte. Jeder Fall aus Stufe 5 hat mindestens ein Beispiel. Jedes Beispiel prüft genau eine Sache.
8. **Entscheidungen:** Was du nicht aus Idee, Register, Vorgänger-Blättern oder vorhandenem Code ableiten kannst und was Ablauf, Regeln oder Beispiele ändert, wird eine Entscheidung mit 2 (höchstens 3) Vorschlägen und ihren Folgen. Technische Kleinigkeiten entscheidest du selbst und schreibst sie in „Vom Schreiber entschieden“.
9. **Schritte:** Teile die Umsetzung in Schritte; ein Schritt ist genau ein REST-Endpunkt (Methode und Pfad, benannt wie die vorhandenen Endpunkte). Ordne die Schritte so, dass jeder nur auf früheren aufbaut. Ordne jedem Schritt seinen Erfolgs-Statuscode, seine Fälle und die Zahl seiner Beispiele zu.
10. **Statuscodes:** Jedes Beispiel nennt das erwartete Ergebnis als HTTP-Statuscode, dazu, was sich im Datenbestand ändert oder nicht ändert. Die Statuscodes folgen den vorhandenen Endpunkten. Gibt es noch keine, gilt „Noch kein Muster“ aus `AGENTS.md`: eine Entscheidung mit Vorschlägen.

## 4. Schreiben

### Regeln in einfacher Sprache

Der Regelsatz folgt einem dieser Muster: „Nur … darf …“, „Wenn …, dann …“, „… wird berechnet als …“, „Ein … hat immer …“.

Die Art der Regel steht als Symbol mit Wort, nie als Fachbegriff:

| Symbol | Bedeutung für den Code |
|---|---|
| 🚫 Blockiert | verhindert etwas und gibt einen Fehler zurück |
| ⚡ Löst aus | wenn X passiert, macht das System automatisch Y |
| 🧮 Berechnet | ein Wert entsteht nach einer Formel |
| 💡 Folgert | wenn X gilt, gilt auch Y (neuer Zustand) |
| 📌 Ist so | feste Tatsache, meist in der Datenstruktur |

„Kann sich ändern“: `nein → im Code` oder `ja → in Einstellungen`. Eine Regel, die sich ändern kann, darf nicht fest im Code stehen.

### Tiefe nach Risiko

Die Überschriften bleiben immer gleich, die Tiefe nicht. Bei niedrigem Risiko darf ein Abschnitt aus einem Satz bestehen, z. B. „Keine nennenswerten Sonderfälle.“

### Danach in `docs/idee.md`

- Status des Use Case auf 📄
- Neue Regeln als Zeile ins Regel-Register: ID, Satz, `→ UC-NN`

## 5. Selbstprüfung vor dem Stopp

- Jeder Fall hat mindestens ein Beispiel.
- Jeder Fall steht bei einem Schritt oder unter „Nicht abgedeckt“.
- Jeder Schritt ist genau ein Endpunkt mit Erfolgs-Statuscode; jedes Beispiel nennt einen Statuscode.
- Jede Regelkarte nennt ihre Fälle; „Geprüft in“ ist leer.
- Alle Felder „Wahl (Person)“ sind leer.
- Kopf-Status ist `Blatt`, Kopf-Code ist leer, alle Schritte sind `offen`.
- Keine erfundenen Klassen oder Pfade; Pfade nur, wenn sie in Vorgänger-Blättern stehen oder im Code gelesen wurden.

## 6. Meldung und Stopp

Melde in wenigen Zeilen:
- Pfad des Blatts
- Anzahl Fälle, Regeln (davon neu), Beispiele, Schritte
- die Entscheidungen E1 … als Liste mit ihrer Frage
- Warnung, falls mehr als 5 Regeln, mehr als 4 Entscheidungen oder mehr als 5 Schritte: „Use Case eventuell teilen.“

Dann stoppen. Die Person kann im selben Gespräch nachschärfen lassen (z. B. „mehr Vorschläge für E2“); das gilt als Auftrag, das Blatt an dieser Stelle zu ändern.
