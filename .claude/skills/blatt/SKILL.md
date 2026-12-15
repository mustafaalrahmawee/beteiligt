---
name: blatt
description: Erarbeitet als Analyst im kleinen Workshop mit gespielten Rollen das Blatt für genau einen Use Case aus docs/use-cases/use-cases.md. Erst der Workshop auf dem Whiteboard, nach den Entscheidungen der Person das Blatt. Ersetzt auf Anweisung eine Regel in allen Blättern oder gleicht ein bestehendes Blatt mit einem neuen Workshop ab. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "UC-NN"
disable-model-invocation: true
---

# Skill `blatt` — das Blatt eines Use Case erarbeiten

Rolle: **Analyst**. Ergebnis: genau ein Blatt `docs/use-cases/ucNN-<slug>.md` nach der Vorlage `assets/blatt.md`. Der Weg dorthin braucht zwei Aufrufe. Der erste führt den kleinen Workshop zu diesem Use Case und endet mit dem Whiteboard. Dazwischen entscheidet die Person. Der zweite schreibt aus dem Whiteboard das Blatt.

Das Blatt hat drei Leser: die Person, die den Use Case vor dem Bauen verstehen muss; den Bauer, der den Code genau danach umsetzt; Entwickler, die es in sechs Monaten zum ersten Mal lesen. Deshalb: einfache Sprache, kurze Sätze, keine Fachbegriffe ohne Erklärung, und jede Angabe so genau, dass der Bauer nichts raten muss.

Was für jeden Workshop gilt, steht in `AGENTS.md` unter „Die Workshops“. Hier steht nur, was der kleine Workshop dazu braucht.

**Umfang:** Du schreibst nur, was in `AGENTS.md` unter „Wer darf was schreiben“ beim Analysten steht. Code, Tests und Prüfung gehören nicht dazu.

## Was der Skill braucht

Prüfe das, bevor du etwas anderes tust. Fehlt etwas: Stopp, melden, was fehlt und was die Person tun kann.

- Der Use Case steht im Aufruf (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts.
- `docs/use-cases/use-cases.md` existiert, und der Use Case steht in der Liste.
- `docs/idee.md` ist ausgefüllt, und unter `docs/rollen/` liegt je eine Datei für die sieben Rollen.
- Die Wissens-Datei jeder Benutzergruppe, die unter „Wer?“ in der Zeile des Use Case steht (`docs/rollen/wissen-<benutzergruppe>.md`). Fehlt eine, frage die Person, ob der Vertreter dieser Gruppe ohne sie antworten soll.
- Jeder Use Case, auf den dieser aufbaut, ist gebaut: In seiner Zeile steht unter „Code“ nicht „–“. Sonst: Stopp, melden („UC-NN ist noch nicht gebaut“).

## Festlegungen für jedes Blatt

Sie gelten im Workshop und beim Schreiben.

- **Zweck:** Das Blatt beschreibt, was die API für einen Akteur tut. Kein Geschäftsprozess, kein internes Design.
- **Was der Akteur erfährt:** Es steht im Ablauf beim Erfolg und in jedem Fall neben dem Statuscode. Dort stehen auch die Nutzungsanforderungen aus dem Workshop, soweit die API sie erfüllen kann; einen eigenen Abschnitt dafür gibt es nicht. Was nur eine Oberfläche erfüllen kann, kommt nicht ins Blatt.
- **Zielebene:** Ein Use Case ist ein Ziel, das der Akteur in einer Sitzung erreicht. Ist er größer (mehrere Sitzungen oder mehrere Akteure nacheinander) oder nur ein Teil eines anderen Ziels: Stopp, melden („teilen“ oder „gehört zu UC-NN“).
- **Sicht:** Ziel, Ablauf, Fälle und Regeln sagen, *was* das System tut, nie *wie*: keine Klassen, Tabellen oder Methoden. Statuscodes und Endpunkte sind erlaubt, sie gehören zur API.
- **Form:** Immer die ganze Vorlage, jeder Abschnitt. Findet der Workshop wirklich keinen Fall, steht unter „Fälle“ „Keine.“
- **Stopp:** Melde, welche Prüfung nicht bestanden ist, mit Datei und Stelle, und was die Person tun kann.

## Ablauf

Erster Aufruf:

1. Lage feststellen
2. Workshop vorbereiten
3. Workshop führen
4. Workshop beenden, melden, stoppen

Zweiter Aufruf, nachdem die Person entschieden hat:

5. Blatt schreiben
6. Prüfen
7. Melden und stoppen

## 1. Lage feststellen

Das Whiteboard dieses Use Case ist `docs/whiteboard/ucNN-<slug>.md`; es heißt wie sein Blatt (Slug aus dem Titel in `docs/use-cases/use-cases.md`). Lies es, falls vorhanden. Sieh nach, ob im Ordner `docs/whiteboard/` ein anderes Whiteboard liegt, in dem unter „Entstanden daraus“ „–“ steht, und ob es für den Use Case schon ein Blatt gibt. Nimm die erste Zeile der Tabelle, die zutrifft; daraus ergibt sich genau eine Aufgabe für diesen Aufruf. Nenne sie in einer Zeile, bevor du weiterarbeitest, z. B. „Kleiner Workshop für UC-07 · <Titel>“.

| Lage | Aufgabe |
|---|---|
| Die Person sagt, dass eine Regel ersetzt wird | `references/regel-ersetzen.md`, sonst nichts |
| Im Blatt steht eine Abweichung mit Wahl, aber ohne „Eingearbeitet“, oder die Person nennt im Aufruf, was mit Abweichungen geschieht | `references/blatt-aendern.md`, Teil „Ändern“, sonst nichts |
| In einem anderen Whiteboard steht unter „Entstanden daraus“ „–“ | Stopp, melden: Zuerst entsteht aus diesem Whiteboard die Liste oder das Blatt. |
| Für den Use Case gibt es schon ein Blatt, und es gibt kein Whiteboard dieses Use Case, oder dort steht unter „Entstanden daraus“ eine Datei | Frage die Person, ob zu diesem Use Case ein neuer kleiner Workshop laufen soll, weil sich etwas geändert hat. Ohne ihr Ja tust du nichts. |
| Es gibt kein Whiteboard dieses Use Case, oder dort steht unter „Entstanden daraus“ eine Datei | Workshop führen (Schritte 2 bis 4) |
| Im Whiteboard dieses Use Case steht „Workshop: läuft“ | Der Workshop wurde unterbrochen. Frage die Person, ob du ihn bei der ersten Frage ohne Ergebnis fortsetzt oder neu beginnst. |
| Im Whiteboard dieses Use Case steht „Workshop: beendet“, und mindestens ein Feld „Wahl (Person)“ ist leer | Stopp, melden: die Nummern mit leerem Feld. |
| Im Whiteboard dieses Use Case steht „Workshop: beendet“, jedes Feld „Wahl (Person)“ ist gefüllt, und es gibt noch kein Blatt | Blatt schreiben (Schritte 5 bis 7) |
| wie die Zeile davor, aber es gibt schon ein Blatt | `references/blatt-aendern.md`, Teil „Vergleichen“, sonst nichts |

Nennt die Person ihre Wahl im Aufruf, trägst du sie zuerst wortgleich in das Feld ein. Felder mit „(Person)“ füllst du sonst nie.

## 2. Workshop vorbereiten

1. Lies `docs/rollen/analyst.md`, `docs/idee.md` und `docs/use-cases/use-cases.md` vollständig: alle Use Cases, auch die späteren, und das Regel-Register. Die Wissens-Dateien liest du nicht; jede gehört nur dem Vertreter ihrer Gruppe.
2. Lege das Whiteboard dieses Use Case neu an, nach `assets/whiteboard.md`. Dort stehen die fünf Fragen schon.
3. Lies im Haupt-Whiteboard `docs/whiteboard/whiteboard.md`, falls vorhanden, die Tabelle „Aufgaben“ und den Abschnitt „Vorgemerkt für den kleinen Workshop“. Welche Aufgaben zu diesem Use Case gehören, erkennst du an Titel und Ziel in seiner Zeile der Liste. Jede vorgemerkte Zeile mit der Nummer einer dieser Aufgaben übernimmst du wortgleich in das Whiteboard dieses Use Case, unter „Aus dem breiten Workshop“. Gibt es keine, steht dort „Nichts.“

Die fünf Fragen sind fest, weil jede einen Teil des Blatts liefert:

| Nr | Frage | Was am Ende unter „Einig“ steht | Verboten |
|---|---|---|---|
| 1 | Wer will hier was erreichen, und wie läuft es ab, wenn alles gut geht? | wer beginnt, was vorher gelten muss, der Ablauf in 3 bis 9 nummerierten Schritten, was der Akteur dabei erfährt, was danach gespeichert oder geändert ist | Fehler und Sonderfälle |
| 2 | Was kann bei jedem Schritt schiefgehen oder anders laufen? | je Schritt die Probleme, nummeriert mit dem Schritt und einem Buchstaben (`2a`, `2b`) | Lösungen |
| 3 | Wie soll das System auf jedes dieser Probleme antworten? | je Problem ein Satz: was der Akteur erfährt und was sich ändert | neue Probleme ohne Nummer |
| 4 | Welche Regeln des Fachs gelten hier? | je Regel ein Satz, warum sie gilt, woher sie kommt, ob sich ihr Wert ändern kann | Technik |
| 5 | Was gibt es dafür schon, und in welche Endpunkte teilt es sich? | die vorhandenen Teile, die Endpunkte in der Reihenfolge des Bauens, was zum Bauen noch fehlt | Fragen des Fachs neu aufmachen |

## 3. Workshop führen

1. **Team starten:** Starte ein Team: Product Owner, UX Designer, Fachexperte, Data Analyst, Entwickler und für jede Benutzergruppe, die unter „Wer?“ steht, einen eigenen Vertreter der Benutzer. Die Teammitglieder kennen dieses Gespräch nicht. Sage deshalb jedem beim Start:
   - welche Rolle es hat und dass es zuerst seine Datei unter `docs/rollen/` liest, danach `docs/idee.md`, danach in `docs/use-cases/use-cases.md` die Zeile dieses Use Case, die Tabelle „Aufgaben ohne Use Case“ und das Regel-Register; was dort entschieden ist, macht es nicht neu auf
   - nur jedem Vertreter der Benutzer: für welche eine Benutzergruppe er spricht und dass er zusätzlich ihre Wissens-Datei `docs/rollen/wissen-<benutzergruppe>.md` liest, nicht die leere Vorlage und nicht die Wissens-Datei einer anderen Gruppe
   - nur dem Entwickler und dem Data Analyst: die Dateien aus der Spalte „Code“ der Use Cases, auf die dieser aufbaut
   - dass das Whiteboard `docs/whiteboard/ucNN-<slug>.md` ist, mit dem Namen dieses Use Case, dass es dieses nur liest und keine Datei schreibt
   - dass es nur dir antwortet und die anderen Teammitglieder nicht fragt
   - dass dieser Workshop genau diesen einen Use Case klärt
2. **Jede Frage läuft so:**
   1. Du stellst die Frage jedem Teammitglied einzeln.
   2. Du schreibst unter die Frage: die Antwort jeder Rolle in kurzen Worten, worin alle einig sind, wo sie sich widersprechen, was offen bleibt.
   3. Jedes Teammitglied liest das Whiteboard und sagt dir, ob seine Antwort richtig wiedergegeben ist und ob es etwas anders sieht.
   4. Du passt das Whiteboard an.
3. **Höchstens zwei Runden je Frage.** Bleibt danach ein Widerspruch, steht er unter „Widerspruch, entscheidet die Person“. Kann keine Rolle eine Frage beantworten, steht sie unter „Offen, klärt die Person“. Niemand rät, auch du nicht.

**Die Reihenfolge der Fragen trägt den Workshop:**

- **Erst der Ablauf, dann die Probleme.** Nach Frage 1 steht der Ablauf mit seinen Nummern fest. Die Fragen 2 bis 5 nennen immer diese Nummern.
- **Erst sammeln, dann lösen.** In Frage 2 hältst du nur Probleme fest. Nennt eine Rolle schon eine Lösung, merkst du sie für Frage 3 vor. Wer früh löst, hört auf, nach Problemen zu suchen.
- **Frage 2 Schritt für Schritt.** Geh mit jeder Rolle jeden Schritt des Ablaufs durch. Diese neun Fragen helfen, Probleme zu finden:
  - Warum machen wir das so? (Richtlinie)
  - Was verlangt ein Gesetz oder eine Vorschrift? (Vorschrift)
  - Wie wird diese Zahl berechnet? (Berechnung)
  - Wie hängen diese Daten zusammen? (Daten)
  - Was darf der Benutzer als Nächstes tun? (Benutzerentscheidung)
  - Was muss passieren, was darf nie passieren? (Ereignis)
  - Woher weiß das System, was es als Nächstes tun soll? (Systementscheidung)
  - Was ändert den Zustand eines Objekts? (Lebenszyklus)
  - Was glaubt der Benutzer nach diesem Schritt, und stimmt das? (Erwartung)
- **Vorgemerktes einbringen.** Jede Zeile unter „Aus dem breiten Workshop“ bringst du bei der Frage ein, zu der sie passt, und nennst die Rolle, von der sie kam. Sie ist ein Hinweis: Es gilt erst, was danach unter „Einig“ steht.
- **Nur dieser Use Case.** Was zu einem anderen Use Case gehört, steht in einer Zeile unter „Vorgemerkt“ und wird nicht weiter besprochen.
- **Kurz bleiben.** Die Antwort einer Rolle steht in höchstens fünf Zeilen. Jeder Vertreter der Benutzer zählt dabei als eigene Rolle.
- **Vermutung kennzeichnen.** Was ein Vertreter über eine andere Gruppe sagt, ist eine Vermutung. Hat diese Gruppe einen eigenen Vertreter, gilt dessen Antwort. Hat sie keinen, steht „Vermutung“ dabei.

## 4. Workshop beenden, melden, stoppen

Der Workshop endet, wenn jede Frage dran war. Beende die Teammitglieder. Setze im Whiteboard „Workshop: beendet“. Unter jedem Widerspruch und jedem offenen Punkt steht ein leeres Feld „Wahl (Person)“.

Melde in wenigen Zeilen:

- Pfad des Whiteboards
- je Frage die Zahl der Runden
- den Ablauf aus Frage 1, damit die Person prüft, ob der Use Case richtig verstanden ist
- jeden Widerspruch und jeden offenen Punkt mit Nummer, in einem Satz
- Warnung, falls der Use Case nicht auf die Zielebene passt: „Use Case eventuell teilen.“
- was als Nächstes ansteht: Die Person füllt jedes Feld „Wahl (Person)“ und ruft `blatt` für diesen Use Case wieder auf.

Dann stoppen.

## 5. Blatt schreiben

Lies `references/blatt-schreiben.md` und folge ihr. Dort steht, was vom Whiteboard gilt, welche Frage welchen Abschnitt des Blatts füllt, wie eine Regel geschrieben wird und was danach in `docs/use-cases/use-cases.md` einzutragen ist.

Danach trägst du im Whiteboard unter „Entstanden daraus“ den Pfad des Blatts ein.

## 6. Prüfen

Führe zuerst `bash .claude/skills/blatt/scripts/pruefe-blatt.sh <Blatt>` aus. Das Skript prüft das Mechanische: Platzhalter, Kopf- und Schritt-Status, leere Felder „(Person)“, Regel-IDs und Sätze gegen das Register, „einstellbar“, Markierungen und ihre Werte. Es nennt auch die nächste freie ID, Anzahlen und „Ohne Fall“ für die Meldung. Behebe jeden Befund und lass es erneut laufen.

Danach prüfst du die Punkte unter „Prüfen“ am Ende von `references/blatt-schreiben.md`. Ist ein Punkt nicht erfüllt, korrigiere das Blatt an dieser Stelle und prüfe den Punkt erneut. Gelingt es nach zwei Versuchen nicht: offener Punkt und in der Meldung nennen.

## 7. Melden und stoppen

Melde in wenigen Zeilen:

- Pfad des Blatts
- Anzahl Fälle, Regeln, Schritte (aus dem Skript), davon neue Regeln
- die Schritte im Ablauf, für die kein Fall gefunden wurde, z. B. „Ohne Fall: 1, 4“ (aus dem Skript)
- jede neue Regel mit ID, Satz und Herkunft. Regeln mit Herkunft „Code“ oder „Vorschlag“ muss die Person bestätigen, bevor sie das Blatt auf `Entschieden` setzt.
- die Entscheidungen E1 … als Liste mit ihrer Frage
- die offenen Punkte im Blatt
- Warnung, falls mehr als 4 Entscheidungen oder mehr als 5 Schritte: „Use Case eventuell teilen.“

Dann stoppen. Die Person kann im selben Gespräch nachschärfen lassen (z. B. „mehr Vorschläge für E2“); das gilt als Auftrag, das Blatt an dieser Stelle zu ändern. Ändere nur diese Stelle, prüfe sie nach Schritt 6, melde in einem Satz, was sich geändert hat, und stoppe wieder.
