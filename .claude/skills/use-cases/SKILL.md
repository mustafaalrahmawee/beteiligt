---
name: use-cases
description: Schlägt als Analyst aus den Aufgaben in docs/benutzeranforderungen.md die Use-Case-Liste in docs/use-cases.md vor oder ergänzt sie. Nur auf ausdrücklichen Aufruf der Person.
disable-model-invocation: true
---

# Skill `use-cases` — die Use-Case-Liste vorschlagen

Rolle: **Analyst**. Ergebnis eines Aufrufs: Die Liste „Use Cases“ in `docs/use-cases.md` ist vorgeschlagen oder ergänzt, und jede Aufgabe aus „B3 Aufgaben“ in `docs/benutzeranforderungen.md` ist dort zu finden. Dann Stopp.

Eine Aufgabe ist nicht immer ein Use Case. Zwei Aufgaben können dasselbe Ziel auf verschiedenen Wegen erreichen; dann sind sie ein Use Case. Eine Aufgabe kann mehrere Sitzungen oder mehrere Beteiligte nacheinander brauchen; dann sind es mehrere. Und manche Aufgabe ist nur ein Schritt auf dem Weg zu einem Ziel. Stimmt die Größe nicht, lässt sich später kein Blatt schreiben. Deshalb prüfst du jede Aufgabe, bevor sie eine Zeile wird.

Die Liste hat zwei Leser: die Person, die prüft, ob sie stimmt und in welcher Reihenfolge gebaut wird, und den Schreiber, der aus einer Zeile ein Blatt macht. Deshalb: eine Zeile pro Use Case, in den Wörtern der Befragten, und zu jeder Zeile, aus welchen Aufgaben sie stammt.

**Umfang:** Du schreibst nur in `docs/use-cases.md`, und dort nur die Überschrift, die Liste „Use Cases“ und die Tabelle „Aufgaben ohne Use Case“. Das Regel-Register, die Spalte „Code“, Blätter, Code, Tests und die beiden Interview-Dateien änderst du nicht.

## Drei Regeln gehen allem vor

1. **Nichts erfinden.** Ein Use Case entsteht nur aus einer Aufgabe, die in B3 steht. Fällt dir etwas auf, das fehlt, nennst du es in der Meldung; du trägst es nicht ein.
2. **Du schlägst vor, die Person entscheidet.** Was du zusammenlegst, teilst oder weglässt, steht mit dem Grund in der Meldung. An Zeilen, zu denen es schon ein Blatt gibt, änderst du nichts; die einzige Ausnahme steht in Abschnitt 8.
3. **Nur eine Zeile.** Ablauf, Fälle und Regeln eines Use Case entstehen erst im Blatt, wenn er gebaut wird. Verboten: jetzt schon Schritte, Fälle oder Regeln ausarbeiten.

## 1. Vorprüfung

- `docs/vision-und-umfang.md` und `docs/benutzeranforderungen.md` existieren, und unter „B3 Aufgaben“ steht mindestens eine Aufgabe, die nicht gestrichen ist. Sonst: Stopp, melden („Zuerst `interview-product-owner` und `interview-benutzer`.“).
- `docs/use-cases.md` existiert. Sonst: Stopp, melden; die Datei kommt aus der Vorlage und wird nicht von dir angelegt.

Nimm die erste Zeile der Tabelle, die zutrifft. Daraus ergibt sich genau eine Aufgabe für diesen Aufruf.

| Lage | Aufgabe |
|---|---|
| Die Person nennt im Aufruf eine Änderung an der Liste (zusammenlegen, teilen, umbenennen, streichen, verschieben) | Nur das eintragen, nach Abschnitt 8 |
| Die Liste enthält nur die Musterzeile der Vorlage oder keine Zeile | Die Liste neu vorschlagen: Abschnitte 2 bis 10 |
| Mindestens eine Aufgabe aus B3 steht noch nirgends in `docs/use-cases.md` | Die Liste ergänzen: Abschnitte 2 bis 10, nur für diese Aufgaben |
| Jede Aufgabe aus B3 steht in der Spalte „Aus“ oder unter „Aufgaben ohne Use Case“ | Stopp, melden: „Die Liste ist auf dem Stand der Aufgaben.“ |

Nenne in einer Zeile, was du verstanden hast, bevor du weiterarbeitest, z. B.: „Liste ergänzen: 3 neue Aufgaben (A-12, A-13, A-14)“.

## 2. Kontext lesen

1. `docs/use-cases.md` vollständig
2. `docs/benutzeranforderungen.md` vollständig. Du brauchst vor allem:
   - „B1 Benutzergruppen“: die Gruppen, ihre Einordnung, wie viele es sind und wie oft sie das Produkt benutzen
   - „B3 Aufgaben“: die Aufgaben mit Gruppen, „Wozu“, „Gehört zu“ und Stand
   - „B4 Verhalten im Einzelnen“: was bei einer Aufgabe genau geschehen soll; daran siehst du, ob zwei Aufgaben nur verschiedene Verläufe desselben Ziels sind
   - „Offene Punkte“ mit dem Stand `offen`
3. `docs/vision-und-umfang.md`: die Funktionen mit ihrer Version (V7), die erste Version (V8), die Grenzen (V10) und die Vorgaben (V13)

Code, Blätter und die Runden-Dateien in `docs/interview/` liest du nicht.

## 3. Kandidaten sammeln

Jede Aufgabe in B3, die nicht gestrichen ist und noch nirgends in `docs/use-cases.md` steht, ist ein Kandidat. Hat sie den Stand `Annahme`, bleibt sie ein Kandidat; du merkst sie dir für die Meldung.

Verboten: Kandidaten aus eigenem Wissen ergänzen, auch nicht, was in solchen Produkten üblich ist.

## 4. Jeden Kandidaten prüfen

Geh die Fragen der Reihe nach durch. Die erste, die zutrifft, entscheidet.

1. **Liegt die Aufgabe im Umfang?** Steht unter „Gehört zu“ „außerhalb (V10)“ oder „Umfang offen“, wird sie kein Use Case. Sie kommt unter „Aufgaben ohne Use Case“ mit diesem Grund. Darüber entscheidet der Product Owner, nicht du.
2. **Beginnt jemand die Aufgabe?** Ein Use Case beginnt damit, dass eine Gruppe aus B1 etwas vom Produkt will. Diese Gruppe kann auch ein anderes Programm sein. Geschieht etwas von selbst, zu einer bestimmten Zeit oder als Folge von etwas anderem („am Monatsende wird …“), wird es kein Use Case. Es kommt unter „Aufgaben ohne Use Case“ mit dem Grund „niemand beginnt es“.
3. **Ist es ein Ziel oder nur ein Schritt?** Am Ende eines Use Case hat die Gruppe etwas erreicht, das für sie einen Wert hat. „Kundennummer eingeben“ ist ein Schritt; das Ziel steht dahinter. Sieh in der Spalte „Wozu“ nach:
   - Das Ziel dort ist schon ein anderer Kandidat oder eine bestehende Zeile: Die Aufgabe gehört zu diesem Use Case. Du ergänzt ihre Kennung dort unter „Aus“.
   - Das Ziel dort ist noch keine Zeile: Der Use Case heißt nach diesem Ziel, nicht nach dem Schritt.
   - Unter „Wozu“ steht nichts: Die Aufgabe kommt unter „Aufgaben ohne Use Case“ mit dem Grund „nur ein Schritt, das Ziel dahinter ist nicht erfragt“.
4. **Hat sie dasselbe Ziel wie eine andere?** Erreichen zwei Aufgaben dasselbe Ergebnis auf verschiedenen Wegen (aus einer anderen Quelle, in einem Sonderfall, mit einer Abkürzung), sind sie ein Use Case mit mehreren Verläufen: eine Zeile, beide Kennungen unter „Aus“. Sind die Ergebnisse verschieden, sind es zwei Use Cases, auch wenn die Schritte sich ähneln.
5. **Tun zwei Gruppen dasselbe?** Dann ist es eine Zeile mit beiden Gruppen unter „Wer?“. Unterscheidet sich, was die Gruppen dabei dürfen oder bekommen, sind es zwei Zeilen.
6. **Ist sie zu groß?** Braucht die Aufgabe mehrere Sitzungen, oder handeln mehrere Gruppen nacheinander (eine stellt etwas, eine andere genehmigt es), teilst du sie: ein Use Case für jeden Teil, den eine Gruppe in einer Sitzung für sich erledigen kann und der ein eigenes Ergebnis hat. Alle Teile nennen dieselbe Aufgabe unter „Aus“. Die Teile schließen aneinander an: Was der eine hinterlässt, braucht der nächste, um zu beginnen.
7. **Sonst:** Die Aufgabe ist ein Use Case.

Eine bestehende Zeile, die die Person selbst eingetragen hat („Person“ oder nichts unter „Aus“), zählt bei den Fragen 3 und 4 wie ein Kandidat: Hat eine Aufgabe ihr Ziel, gehört sie zu dieser Zeile.

Die Probe für die Größe ist immer dieselbe: Kann die Gruppe genau das in einer eigenen Sitzung tun, ohne das andere, und hat sie danach etwas erreicht? Dann ist es ein eigener Use Case.

Nicht jeder Verlauf ist ein eigener Use Case. Eine Liste hat gewöhnlich mehr Use Cases als Funktionen, aber nicht für jeden Sonderfall einen. Wird aus einer einzigen Aufgabe mehr als drei Use Cases, prüfe Frage 4 noch einmal.

Lässt sich eine Frage aus den Dateien nicht beantworten, entscheidest du nicht still: Du nimmst die einfachere Lesart (eine Aufgabe, ein Use Case) und nennst den Zweifel in der Meldung.

## 5. Von der anderen Seite gegenprüfen

Die Aufgaben kommen von den Befragten. Was niemand genannt hat, fehlt. Prüfe deshalb die fertige Liste von oben, aus dem, was das Produkt erreichen soll. Jeder Fund kommt in die Meldung. Verboten: für einen Fund selbst einen Use Case anlegen.

- Jede Funktion in `docs/vision-und-umfang.md`, die zur ersten Version gehört: Gibt es mindestens einen Use Case, dessen Aufgaben zu ihr gehören?
- Jede Gruppe in B1 mit `bevorzugt` oder `gleich`: Gibt es mindestens einen Use Case, den sie beginnt?
- Jede Sache, die in einem Use Case angelegt wird: Gibt es Use Cases, sie anzusehen, zu ändern und zu löschen, oder hat jemand gesagt, dass das nicht gebraucht wird?

## 6. Die Zeile schreiben

| Spalte | Inhalt |
|---|---|
| Nr | die nächste freie Nummer `UC-NN` (die höchste in der Datei plus 1, zweistellig). Eine vergebene Nummer wird nie neu verwendet. Die Nummer sagt nichts über die Reihenfolge. |
| Use Case | Gegenstand und Tätigkeit, in den Wörtern der Befragten (siehe „B11 Begriffe“): „Antrag stellen“, „Bestellung ansehen“. |
| Wer? | der Name der Gruppe oder der Gruppen aus B1, die den Use Case beginnen. Nie eine Gruppe mit `unerwünscht`. |
| Ziel | ein Satz: was die Gruppe danach erreicht hat. Er kommt wortnah aus „Wozu“ der Aufgabe. Steht dort nichts: „nicht erfragt“. |
| Aus | die Kennungen der Aufgaben, aus denen der Use Case stammt, z. B. `A-3, A-7`. |
| Code | `–` |
| Status | 💡 |

Verboten im Namen: nur ein Gegenstand ohne Tätigkeit („Antrag“); ein Wort der Bedienung („Knopf“, „Maske“, „Liste“, „Fenster“); ein Wort aus der Technik.

## 7. Die Reihenfolge vorschlagen

Die Reihenfolge der Zeilen ist dein Vorschlag für die Reihenfolge des Bauens. Die Person kann sie ändern. Ordne nach diesen Punkten, der frühere geht vor:

1. Worauf andere aufbauen, steht vor ihnen: anlegen vor ändern, stellen vor genehmigen.
2. Use Cases, deren Aufgaben zu einer Funktion der ersten Version gehören, stehen vor denen für später.
3. Use Cases einer Gruppe mit `bevorzugt` stehen vor denen der übrigen.
4. Was eine Vorgabe aus V13 verlangt, steht vor dem, was keine verlangt.
5. Was viele oft benutzen (Anzahl und Häufigkeit in B1), steht vor dem Seltenen.

Bei Gleichstand gilt die Reihenfolge der Aufgaben in B3. Wonach du eine Zeile eingeordnet hast, erfindest du nicht: Fehlt die Angabe in den Dateien, zählt der Punkt für diese Zeile nicht.

## 8. Eintragen

- **Beim ersten Mal:** Die Musterzeile der Vorlage ersetzt du durch die Liste. Steht in der Überschrift noch der Platzhalter für den Namen der App, setzt du den Namen aus `docs/vision-und-umfang.md` ein.
- **Beim Ergänzen:** Eine neue Zeile fügst du an der Stelle ein, die Abschnitt 7 ergibt. Bestehende Zeilen verschiebst du nicht.
- **Bestehende Zeilen mit 💡:** Du änderst nur die Spalte „Aus“, und nur, um eine Aufgabe zu ergänzen, die nach Abschnitt 4 zu diesem Use Case gehört. Das gilt auch für Zeilen, die die Person selbst eingetragen hat; steht dort unter „Aus“ „Person“ oder nichts, tritt die Kennung der Aufgabe an diese Stelle.
- **Bestehende Zeilen mit 📄 oder ✅:** Du änderst nichts. Gehört eine neue Aufgabe zu einem solchen Use Case, trägst du sie nirgends ein und nennst sie in der Meldung: Die Person entscheidet, ob das Blatt geändert wird oder ein neuer Use Case entsteht.
  - **Ausnahme:** Steht in der Zeile unter „Aus“ „Person“ oder nichts, hat die Person den Use Case selbst eingetragen, und das Blatt entstand, bevor eine Gruppe dazu etwas gesagt hat. Dann tritt die Kennung der Aufgabe unter „Aus“ an diese Stelle. Sonst änderst du an der Zeile nichts, und das Blatt änderst du nie. In der Meldung steht, dass das Blatt ohne diese Aufgabe geschrieben wurde und die Person es mit `blatt` gegen das vergleichen lassen kann, was die Gruppe gesagt hat. Kommt später eine weitere Aufgabe dazu, gilt wieder die Regel ohne Ausnahme.
- **Aufgaben ohne Use Case:** eine Zeile pro Aufgabe mit ihrer Kennung und dem Grund. Wird aus einer solchen Aufgabe später ein Use Case, entfernst du ihre Zeile dort.
- **Eine Änderung, die die Person im Aufruf nennt,** trägst du genau so ein, und nur an Zeilen mit 💡. Legt sie zwei Zeilen zusammen, bleibt eine mit ihrer Nummer; die andere bleibt stehen mit dem Vermerk „aufgegangen in UC-NN“ statt des Ziels. Streicht sie eine Zeile, bleibt die Zeile mit dem Vermerk „gestrichen“ und dem Grund, und ihre Aufgaben kommen unter „Aufgaben ohne Use Case“. Betrifft die Änderung eine Zeile mit 📄 oder ✅: Stopp, melden.

## 9. Selbstprüfung vor dem Stopp

Prüfe durch Suchen in den Dateien, nicht aus dem Gedächtnis.

- Jede Aufgabe aus B3, die nicht gestrichen ist, steht in der Spalte „Aus“ mindestens einer Zeile oder unter „Aufgaben ohne Use Case“, und nicht an beiden Stellen. Ausnahme: die Aufgaben, die nach Abschnitt 8 zu einer Zeile mit 📄 oder ✅ gehören und dort nicht eingetragen wurden; sie stehen in der Meldung.
- Jede Kennung unter „Aus“ gibt es in B3.
- Jede Gruppe unter „Wer?“ steht in B1 und ist nicht `unerwünscht`.
- Jeder Name nennt einen Gegenstand und eine Tätigkeit. Kein Name und keine Nummer kommt zweimal vor.
- Jedes Ziel steht wortnah unter „Wozu“ einer Aufgabe aus „Aus“, oder dort steht „nicht erfragt“.
- Jede Zeile unter „Aufgaben ohne Use Case“ hat einen Grund.
- An Zeilen mit 📄 oder ✅ hat sich nichts geändert, außer dass nach der Ausnahme in Abschnitt 8 eine Kennung an die Stelle von „Person“ oder einer leeren Zelle unter „Aus“ getreten ist. An der Spalte „Code“, an der Spalte „Status“ bestehender Zeilen und am Regel-Register hat sich nichts geändert.
- Kein Platzhalter `<…>` steht mehr in der Überschrift, in der Liste und in der Tabelle „Aufgaben ohne Use Case“.

Ist ein Punkt nicht erfüllt, korrigiere die Stelle und prüfe den Punkt erneut.

## 10. Meldung und Stopp

Melde in wenigen Zeilen:

- Pfad der Datei
- jede neue Zeile mit Nummer, Name, Gruppe und den Aufgaben unter „Aus“
- was du zusammengelegt oder geteilt hast, je mit dem Grund in einem Satz
- jede Aufgabe ohne Use Case mit dem Grund, und was sie braucht: eine Entscheidung des Product Owners über den Umfang oder eine Nachfrage bei der Gruppe
- jeden Zweifel aus Abschnitt 4
- die Funde aus Abschnitt 5: Funktionen der ersten Version ohne Use Case, Gruppen ohne Use Case, fehlende Gegenstücke
- jeden Use Case, dessen Aufgaben den Stand `Annahme` haben, und jeden offenen Punkt mit dem Stand `offen`, der eine seiner Aufgaben betrifft
- jede neue Aufgabe, die zu einem Use Case mit 📄 oder ✅ gehört: ob du sie nach der Ausnahme in Abschnitt 8 unter „Aus“ eingetragen hast oder nicht, und in beiden Fällen, dass das Blatt ohne sie geschrieben wurde und die Person es mit `blatt` vergleichen lassen kann
- jede Zeile, in der unter „Aus“ „Person“ oder nichts steht: Dazu hat noch keine Gruppe etwas gesagt; die Gruppe unter „Wer?“ wird im nächsten Interview danach gefragt
- was als Nächstes ansteht: Die Person prüft Liste und Reihenfolge; danach kann für die erste Zeile mit 💡 ein Blatt geschrieben werden

Dann stoppen. Die Person kann im selben Gespräch eine Zeile ändern lassen; trage genau das nach Abschnitt 8 ein, prüfe nach Abschnitt 9 und stoppe wieder.
