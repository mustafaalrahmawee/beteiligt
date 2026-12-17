# Die Liste schreiben

Du schreibst die Liste „Use Cases“ und die Tabelle „Aufgaben ohne Use Case“ in `docs/use-cases/use-cases.md`. Lies dazu `docs/whiteboard/whiteboard.md` ganz, `docs/idee.md` und `docs/use-cases/use-cases.md`.

## 1. Was vom Whiteboard gilt

- Was unter „Einig“ steht, gilt.
- Was unter „Von den Rollen entschieden“ steht, gilt. Hat die Person etwas darunter geschrieben, gilt das.
- Was die Person in ein Feld „Wahl (Person)“ geschrieben hat, gilt, in ihrem Wortlaut. Es geht den Antworten der Rollen vor.
- Schreibt die Person in ein Feld, dass etwas offen bleibt, entscheidest du es nicht selbst. Die betroffene Aufgabe kommt unter „Aufgaben ohne Use Case“ mit dem Grund „offen“ und der Nummer des Punkts.
- Was unter „Vorgemerkt für den kleinen Workshop“ steht, kommt nicht in die Liste.
- Was nirgends auf dem Whiteboard und nicht in `docs/idee.md` steht, kommt nicht in die Liste. Verboten: Use Cases aus eigenem Wissen ergänzen, auch nicht, was in solchen Produkten üblich ist.

## 2. Kandidaten sammeln

Jede Zeile der Tabelle „Aufgaben“, die noch nirgends in `docs/use-cases/use-cases.md` steht, ist ein Kandidat.

## 3. Jeden Kandidaten prüfen

Geh die Fragen der Reihe nach durch. Die erste, die zutrifft, entscheidet.

1. **Gehört die Aufgabe dazu?** Steht in der Spalte „Gehört dazu“ „nein“, wird sie kein Use Case. Sie kommt unter „Aufgaben ohne Use Case“ mit dem Grund. Steht dort „später“, wird sie ein Use Case am Ende der Liste.
2. **Beginnt jemand die Aufgabe?** Ein Use Case beginnt damit, dass eine Benutzergruppe etwas vom Produkt will. Diese Gruppe kann auch ein anderes Programm sein. Geschieht etwas von selbst, zu einer bestimmten Zeit oder als Folge von etwas anderem („am Monatsende wird …“), wird es kein Use Case. Es kommt unter „Aufgaben ohne Use Case“ mit dem Grund „niemand beginnt es“.
3. **Ist es ein Ziel oder nur ein Handgriff?** Am Ende eines Use Case hat die Gruppe etwas erreicht, das für sie einen Wert hat. „Kundennummer eingeben“ ist ein Handgriff; das Ziel steht dahinter. Ist dieses Ziel schon ein anderer Kandidat oder eine bestehende Zeile, gehört die Aufgabe zu diesem Use Case. Steht das Ziel nirgends auf dem Whiteboard, kommt die Aufgabe unter „Aufgaben ohne Use Case“ mit dem Grund „nur ein Handgriff, das Ziel dahinter ist nicht genannt“.
4. **Hat sie dasselbe Ziel wie eine andere?** Erreichen zwei Aufgaben dasselbe Ergebnis auf verschiedenen Wegen, sind sie ein Use Case: eine Zeile. Sind die Ergebnisse verschieden, sind es zwei Use Cases, auch wenn die Handgriffe sich ähneln.
5. **Tun zwei Gruppen dasselbe?** Dann ist es eine Zeile mit beiden Gruppen unter „Wer?“. Unterscheidet sich, was die Gruppen dabei dürfen oder bekommen, sind es zwei Zeilen.
6. **Ist sie zu groß?** Braucht die Aufgabe mehrere Sitzungen, oder handeln mehrere Gruppen nacheinander (eine stellt etwas, eine andere genehmigt es), teilst du sie: ein Use Case für jeden Teil, den eine Gruppe in einer Sitzung für sich erledigen kann und der ein eigenes Ergebnis hat.
7. **Sonst:** Die Aufgabe ist ein Use Case.

Die Probe für die Größe ist immer dieselbe: Kann die Gruppe genau das in einer eigenen Sitzung tun, ohne das andere, und hat sie danach etwas erreicht? Dann ist es ein eigener Use Case.

Lässt sich eine Frage aus dem Whiteboard nicht beantworten, entscheidest du nicht still: Du nimmst die einfachere Lesart (eine Aufgabe, ein Use Case) und nennst den Zweifel in der Meldung.

## 4. Gegenprüfen

Die Aufgaben kommen von den Rollen. Was niemand genannt hat, fehlt. Prüfe deshalb die fertige Liste noch einmal von der anderen Seite. Jeder Fund kommt in die Meldung. Verboten: für einen Fund selbst einen Use Case anlegen.

- Jede Benutzergruppe in `docs/idee.md`: Gibt es mindestens einen Use Case, den sie beginnt?
- Jede Sache, die in einem Use Case angelegt wird: Gibt es Use Cases, sie anzusehen, zu ändern und zu löschen, oder steht auf dem Whiteboard, dass das nicht gebraucht wird?

## 5. Die Zeile schreiben

| Spalte | Inhalt |
|---|---|
| Nr | die nächste freie Nummer `UC-NN` (die höchste in der Datei plus 1, zweistellig). Eine vergebene Nummer wird nie neu verwendet. Die Nummer sagt nichts über die Reihenfolge. |
| Use Case | Gegenstand und Tätigkeit, in den Wörtern der Benutzer: „Antrag stellen“, „Bestellung ansehen“. |
| Wer? | die Benutzergruppe oder die Gruppen, die den Use Case beginnen, mit dem Namen aus `docs/idee.md`. |
| Ziel | ein Satz: was die Gruppe danach erreicht hat, wortnah aus der Tabelle „Aufgaben“. |
| Aus | die Rollen, die die Aufgabe im Workshop genannt haben; „Person“, wenn sie aus einer Wahl der Person stammt. |
| Code | `–` |
| Status | 💡 |

Verboten im Namen: nur ein Gegenstand ohne Tätigkeit („Antrag“); ein Wort der Bedienung („Knopf“, „Maske“, „Fenster“); ein Wort aus der Technik.

## 6. Die Reihenfolge vorschlagen

Die Reihenfolge der Zeilen ist dein Vorschlag für die Reihenfolge des Bauens. Die Person kann sie ändern. Ordne nach diesen Punkten, der frühere geht vor:

1. Worauf andere aufbauen, steht vor ihnen (Spalte „Baut auf“): anlegen vor ändern, stellen vor genehmigen.
2. Was nach Frage 3 oder nach einer Wahl der Person zuerst gebraucht wird, steht vor dem Übrigen.
3. Was mit „später“ eingetragen ist, steht am Ende.

Bei Gleichstand gilt die Reihenfolge in der Tabelle „Aufgaben“. Fehlt eine Angabe auf dem Whiteboard, zählt der Punkt für diese Zeile nicht; du erfindest sie nicht.

## 7. Eintragen

- **Beim ersten Mal:** Die Musterzeile der Vorlage ersetzt du durch die Liste. Steht in der Überschrift noch der Platzhalter für den Namen der App, setzt du den Namen aus `docs/idee.md` ein.
- **Beim Ergänzen:** Eine neue Zeile fügst du an der Stelle ein, die Abschnitt 6 ergibt. Bestehende Zeilen verschiebst du nicht.
- **Bestehende Zeilen mit 💡:** Du änderst nur die Spalte „Aus“, und nur, um eine Rolle zu ergänzen.
- **Bestehende Zeilen mit 📄 oder ✅:** Du änderst nichts. Gehört eine neue Aufgabe zu einem solchen Use Case, trägst du sie nirgends ein und nennst sie in der Meldung: Die Person entscheidet, ob das Blatt geändert wird oder ein neuer Use Case entsteht.
- **Aufgaben ohne Use Case:** eine Zeile pro Aufgabe, in ihren Worten aus der Tabelle „Aufgaben“, mit dem Grund. Wird aus einer solchen Aufgabe später ein Use Case, entfernst du ihre Zeile dort.
- **Eine Änderung, die die Person im Aufruf nennt,** trägst du genau so ein, und nur an Zeilen mit 💡. Betrifft sie eine Zeile mit 📄 oder ✅: Stopp, melden.
