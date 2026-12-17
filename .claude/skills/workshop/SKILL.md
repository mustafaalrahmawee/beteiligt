---
name: workshop
description: Erarbeitet als Analyst im breiten Workshop mit gespielten Rollen die Use-Case-Liste in docs/use-cases/use-cases.md, in der Reihenfolge des Bauens. Erst der Workshop auf dem Whiteboard, nach den Entscheidungen der Person die Liste. Für den Anfang eines Projekts und wenn später Aufgaben dazukommen. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "[Benutzergruppen]"
disable-model-invocation: true
---

# Skill `workshop` — die Use-Case-Liste erarbeiten

Rolle: **Analyst**. Ergebnis: die Liste „Use Cases“ in `docs/use-cases/use-cases.md`, eine Zeile pro Use Case, in der Reihenfolge des Bauens. Der Weg dorthin braucht zwei Aufrufe. Der erste führt den breiten Workshop und endet mit dem Whiteboard. Dazwischen entscheidet die Person. Der zweite schreibt aus dem Whiteboard die Liste.

Was für jeden Workshop gilt, steht in `AGENTS.md` unter „Die Workshops“. Hier steht nur, was der breite Workshop dazu braucht.

**Umfang:** Du schreibst nur, was in `AGENTS.md` unter „Wer darf was schreiben“ beim Analysten für den breiten Workshop steht. Blätter, Code und Tests gehören nicht dazu.

## Was der Skill braucht

Prüfe das, bevor du etwas anderes tust. Fehlt etwas: Stopp, melden, was fehlt und was die Person tun kann.

- `docs/idee.md` ist ausgefüllt.
- Unter `docs/rollen/` liegt je eine Datei für Analyst, Product Owner, Vertreter der Benutzer, UX Designer, Fachexperte, Data Analyst und Entwickler.
- Die Benutzergruppen, für die ein Vertreter der Benutzer spricht. Jede hat ihren eigenen Vertreter. Stehen im Aufruf Gruppen, sind es genau diese. Steht dort nichts, sind es alle Gruppen mit einer Wissens-Datei `docs/rollen/wissen-<benutzergruppe>.md`. Die Vorlage `wissen-vertreter-der-benutzer.md` zählt dabei nicht. Gibt es keine Wissens-Datei, frage nach und tue sonst nichts.
- Die Wissens-Datei jeder dieser Gruppen. Fehlt sie bei einer Gruppe aus dem Aufruf, frage die Person, ob ihr Vertreter ohne sie antworten soll, weil er dann wenig über den Alltag sagen kann.

## Ablauf

Erster Aufruf:

1. Lage feststellen
2. Workshop vorbereiten
3. Workshop führen
4. Workshop beenden, melden, stoppen

Zweiter Aufruf, nachdem die Person entschieden hat:

5. Liste schreiben
6. Prüfen
7. Melden und stoppen

## 1. Lage feststellen

Das Whiteboard des breiten Workshops ist `docs/whiteboard/whiteboard.md`. Lies es, falls vorhanden, und sieh nach, ob im Ordner `docs/whiteboard/` das Whiteboard eines kleinen Workshops liegt, in dem unter „Entstanden daraus“ „–“ steht. Nimm die erste Zeile der Tabelle, die zutrifft; daraus ergibt sich genau eine Aufgabe für diesen Aufruf. Nenne sie in einer Zeile, bevor du weiterarbeitest.

| Lage | Aufgabe |
|---|---|
| Im Whiteboard eines kleinen Workshops steht unter „Entstanden daraus“ „–“ | Stopp, melden: Zuerst entsteht das Blatt dieses Use Case. |
| Es gibt kein Whiteboard des breiten Workshops, oder dort steht unter „Entstanden daraus“ eine Datei | Workshop führen (Schritte 2 bis 4) |
| Im Whiteboard des breiten Workshops steht „Workshop: läuft“ | Der Workshop wurde unterbrochen. Frage die Person, ob du ihn bei der ersten Frage ohne Ergebnis fortsetzt oder neu beginnst. |
| Im Whiteboard des breiten Workshops steht „Workshop: beendet“, und mindestens ein Feld „Wahl (Person)“ ist leer | Stopp, melden: die Nummern mit leerem Feld. |
| Im Whiteboard des breiten Workshops steht „Workshop: beendet“, und jedes Feld „Wahl (Person)“ ist gefüllt | Liste schreiben (Schritte 5 bis 7) |

Nennt die Person ihre Wahl im Aufruf, trägst du sie zuerst wortgleich in das Feld ein. Felder mit „(Person)“ füllst du sonst nie.

## 2. Workshop vorbereiten

1. Lies `docs/rollen/analyst.md`, `docs/idee.md` und, falls vorhanden, `docs/use-cases/use-cases.md`. Die Wissens-Dateien liest du nicht; jede gehört nur dem Vertreter ihrer Gruppe.
2. Lege `docs/whiteboard/whiteboard.md` neu an, nach `assets/whiteboard.md`. Gibt es schon eines aus einem früheren Workshop, übernimmst du vorher daraus jede Zeile unter „Vorgemerkt für den kleinen Workshop“ in das neue. Statt der Nummer der Aufgabe steht dann die Nummer des Use Case da, der aus ihr entstanden ist; gibt es keinen, der Name der Aufgabe. Trage ein, welche Benutzergruppen einen Vertreter haben und welche Gruppen aus `docs/idee.md` keinen haben.
3. Trage die Fragen ein. Die ersten drei sind fest:

   | Nr | Frage | Was am Ende auf dem Whiteboard steht |
   |---|---|---|
   | 1 | Welche Aufgaben will jede Benutzergruppe mit dem Produkt erledigen? | die Tabelle „Aufgaben“: je Aufgabe, wer sie beginnt und was er danach erreicht hat |
   | 2 | Was gehört nicht dazu, und was kommt erst später? | in der Tabelle „Aufgaben“ die Spalte „Gehört dazu“ |
   | 3 | Was baut worauf auf, und was wird zuerst gebraucht? | in der Tabelle „Aufgaben“ die Spalte „Baut auf“, dazu unter „Einig“, was zuerst gebraucht wird |

   Du darfst höchstens zwei eigene Fragen anfügen. Eine eigene Frage ist nur erlaubt, wenn ihre Antwort ändert, welche Aufgaben es gibt oder in welcher Reihenfolge sie gebaut werden.

## 3. Workshop führen

1. **Team starten:** Starte ein Team: Product Owner, UX Designer, Fachexperte, Data Analyst, Entwickler und je Benutzergruppe einen eigenen Vertreter der Benutzer. Die Teammitglieder kennen dieses Gespräch nicht. Sage deshalb jedem beim Start:
   - welche Rolle es hat und dass es zuerst seine Datei unter `docs/rollen/` liest und danach `docs/idee.md`
   - nur jedem Vertreter der Benutzer: für welche eine Benutzergruppe er spricht und dass er zusätzlich ihre Wissens-Datei `docs/rollen/wissen-<benutzergruppe>.md` liest, nicht die leere Vorlage und nicht die Wissens-Datei einer anderen Gruppe
   - dass das Whiteboard `docs/whiteboard/whiteboard.md` ist, dass es dieses nur liest und keine Datei schreibt
   - dass es nur dir antwortet und die anderen Teammitglieder nicht fragt
   - dass dieser Workshop nur klärt, welche Aufgaben es gibt und in welcher Reihenfolge sie gebaut werden
2. **Jede Frage läuft so:**
   1. Du stellst die Frage jedem Teammitglied einzeln.
   2. Du schreibst unter die Frage: die Antwort jeder Rolle in kurzen Worten, worin alle einig sind, wo sie sich widersprechen, was offen bleibt. Jede Aufgabe, die eine Rolle nennt, trägst du in die Tabelle „Aufgaben“ ein.
   3. Jedes Teammitglied liest das Whiteboard und sagt dir, ob seine Antwort richtig wiedergegeben ist und ob es etwas anders sieht.
   4. Du passt das Whiteboard an.
3. **Höchstens zwei Runden je Frage.** Bleibt danach ein Widerspruch, siehst du in `AGENTS.md` unter „Wer entscheidet“ nach. Entscheidet eine Rolle, fragst du sie nach Entscheidung und Grund und schreibst beides unter „Von den Rollen entschieden“. Entscheidet die Person, steht er unter „Widerspruch, entscheidet die Person“. Kann keine Rolle eine Frage beantworten, steht sie unter „Offen, klärt die Person“. Niemand rät, auch du nicht.

**Nur so genau, wie die Liste es braucht.** Diese Grenze hält das Whiteboard klein:

- Eine Aufgabe heißt nach ihrem Ziel: eine Tätigkeit mit ihrem Gegenstand, in den Wörtern der Benutzer. Nennt eine Rolle nur einen Handgriff, fragst du nach dem Ziel dahinter.
- Nennt eine Rolle etwas, das vor allen Aufgaben vorhanden sein muss, ist auch das eine Zeile in der Tabelle „Aufgaben“. Beginnt es niemand, steht unter „Wer beginnt sie“ „niemand“.
- Nach Einzelheiten einer Aufgabe fragst du nicht: Ablauf, Fehler, Fristen, Rechte, Antworten des Systems. Nennt eine Rolle sie von selbst, steht das in einer Zeile unter „Vorgemerkt für den kleinen Workshop“, mit der Nummer der Aufgabe.
- Ein Widerspruch oder ein offener Punkt kommt nur dann vor die Person, wenn er ändert, ob eine Aufgabe dazugehört, wer sie beginnt oder wann sie gebaut wird. Alles andere ist vorgemerkt.
- Die Antwort einer Rolle steht in höchstens fünf Zeilen. Jeder Vertreter der Benutzer zählt dabei als eigene Rolle.
- Was ein Vertreter über eine andere Gruppe sagt, ist eine Vermutung. Hat diese Gruppe einen eigenen Vertreter, gilt dessen Antwort. Hat sie keinen, steht „Vermutung“ dabei.

## 4. Workshop beenden, melden, stoppen

Der Workshop endet, wenn jede Frage dran war. Beende die Teammitglieder. Setze im Whiteboard „Workshop: beendet“. Unter jedem Widerspruch und jedem offenen Punkt steht ein leeres Feld „Wahl (Person)“.

Melde in wenigen Zeilen:

- Pfad des Whiteboards
- je Frage die Zahl der Runden
- die Zahl der Aufgaben in der Tabelle
- die Benutzergruppen ohne Vertreter, falls es welche gibt
- jeden Widerspruch und jeden offenen Punkt mit Nummer, in einem Satz
- was die Rollen entschieden haben, mit Nummer, Rolle und Grund; die Person kann es ändern
- was als Nächstes ansteht: Die Person füllt jedes Feld „Wahl (Person)“ und ruft `workshop` wieder auf.

Dann stoppen.

## 5. Liste schreiben

Lies `references/liste-schreiben.md` und folge ihr. Dort steht, was vom Whiteboard gilt, wie aus einer Aufgabe ein Use Case wird, wie die Zeile aussieht und wonach du ordnest.

Danach trägst du im Whiteboard unter „Entstanden daraus“ `docs/use-cases/use-cases.md` ein.

## 6. Prüfen

Prüfe durch Suchen in den Dateien, nicht aus dem Gedächtnis. Ist ein Punkt nicht erfüllt, korrigiere die Stelle und prüfe den Punkt erneut.

- Jede Aufgabe aus der Tabelle „Aufgaben“ steht in genau einer Zeile der Liste oder unter „Aufgaben ohne Use Case“.
- Jeder Use Case stammt aus mindestens einer Aufgabe der Tabelle oder aus einer Wahl der Person.
- Jede Gruppe unter „Wer?“ steht in `docs/idee.md`.
- Jeder Name nennt eine Tätigkeit und einen Gegenstand. Kein Name und keine Nummer kommt zweimal vor.
- Jede Zeile unter „Aufgaben ohne Use Case“ hat einen Grund.
- An Zeilen mit 📄 oder ✅, an der Spalte „Code“, am Regel-Register und an den Daten hat sich nichts geändert.
- Kein Platzhalter `<…>` steht mehr in der Überschrift, in der Liste und in der Tabelle „Aufgaben ohne Use Case“.

## 7. Melden und stoppen

Melde in wenigen Zeilen:

- Pfad der Datei
- jede neue Zeile mit Nummer, Name und Gruppe
- was du zusammengelegt oder geteilt hast, je mit dem Grund in einem Satz
- jede Aufgabe ohne Use Case mit dem Grund
- jeden Zweifel und jeden Fund aus dem Gegenprüfen
- was als Nächstes ansteht: Die Person prüft Liste und Reihenfolge. Danach kann sie für die erste Zeile mit 💡 `blatt` aufrufen.

Dann stoppen. Die Person kann im selben Gespräch eine Zeile ändern lassen; trage genau das ein, prüfe nach Schritt 6 und stoppe wieder.
