---
name: blatt
description: Schreibt das Use-Case-Blatt für einen Use Case aus docs/use-cases.md, ersetzt eine Regel im Register und in allen Blättern oder vergleicht ein bestehendes Blatt mit den Interview-Dateien und ändert es danach. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "UC-NN"
disable-model-invocation: true
---

# Skill `blatt` — ein Use-Case-Blatt schreiben

Rolle: **Schreiber**. Ergebnis: genau ein neues Blatt `docs/blaetter/ucNN-<slug>.md` nach `docs/blatt.md`. Das Blatt hat drei Leser: die Person, die den Use Case vor dem Bauen verstehen muss; den Bauer, der den Code genau danach umsetzt; Entwickler, die es in sechs Monaten zum ersten Mal lesen. Deshalb: einfache Sprache, kurze Sätze, keine Fachbegriffe ohne Erklärung, und jede Angabe so genau, dass der Bauer nichts raten muss.

Der Use Case steht in der Anfrage der Person (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts. Sagt die Person stattdessen, dass eine Regel ersetzt wird, gilt nur Abschnitt 7. Sagt sie, dass ein bestehendes Blatt verglichen oder geändert wird (z. B. „UC-07 vergleichen“, „UC-07: O4 übernehmen“), gilt nur Abschnitt 8.

**Umfang:** Du schreibst nur, was in `AGENTS.md` unter „Wer darf was schreiben“ beim Schreiber steht. Code, Tests und Prüfung gehören nicht dazu.

## Festlegungen für jedes Blatt

- **Zweck:** Das Blatt beschreibt, was die API für einen Akteur tut. Kein Geschäftsprozess, kein internes Design.
- **Zielebene:** Ein Use Case ist ein Ziel, das der Akteur in einer Sitzung erreicht. Ist er größer (mehrere Sitzungen oder mehrere Akteure nacheinander) oder nur ein Teil eines anderen Ziels: Stopp, melden („teilen“ oder „gehört zu UC-NN“).
- **Sicht:** Ziel, Ablauf, Fälle und Regeln sagen, *was* das System tut, nie *wie*: keine Klassen, Tabellen oder Methoden. Statuscodes und Endpunkte sind erlaubt, sie gehören zur API.
- **Form:** Immer die ganze Vorlage, jeder Abschnitt. Die Tiefe ergibt sich aus dem Inhalt, nicht aus einer Einschätzung: Findet Stufe 3 wirklich keinen Fall, steht unter „Fälle“ „Keine.“
- **Stopp:** Melde, welche Prüfung nicht bestanden ist, mit Datei und Stelle, und was die Person tun kann.

## 1. Vorprüfung

- `docs/use-cases.md` existiert und der genannte Use Case steht in der Liste. Sonst: Stopp, melden.
- `docs/vision-und-umfang.md` und `docs/benutzeranforderungen.md` existieren. Sonst: Stopp, melden („Zuerst `interview-product-owner` und `interview-benutzer`.“). Akteure und Begriffe stehen nur dort.
- Es gibt noch kein Blatt für diesen Use Case. Sonst: Stopp, melden. Ein bestehendes Blatt wird nur geändert, wenn die Person es ausdrücklich sagt, und dann nur an den genannten Stellen (Abschnitte 7 und 8).
- Nenne in einer Zeile, was du verstanden hast, bevor du weiterarbeitest: „Blatt für UC-NN · <Titel aus `use-cases.md`>“.

## 2. Kontext lesen

1. Abschnitt „Workflow“ in `AGENTS.md`, die Vorlage `docs/blatt.md`
2. `docs/use-cases.md` vollständig, die ganze Datei von oben bis unten: alle Use Cases (auch die späteren) und das Regel-Register. Nicht nur einzelne Abschnitte oder Zeilen.
3. `docs/vision-und-umfang.md` und `docs/benutzeranforderungen.md` vollständig. Daraus kommt:
   - was das Produkt ist und erreichen soll: Vision, Ziele, Funktionen, Grenzen und Vorgaben in `docs/vision-und-umfang.md`
   - die Akteure: die Gruppen unter „B1 Benutzergruppen“ in `docs/benutzeranforderungen.md`
   - die Begriffe: „B11 Begriffe“ in `docs/benutzeranforderungen.md`
   - was die Gruppen zu diesem Use Case gesagt haben. Beginne bei der Spalte „Aus“ in der Zeile des Use Case: Dort stehen die Aufgaben (`A-N`) aus „B3 Aufgaben“, aus denen er stammt. Zu ihnen gehören die Zeilen in „B4 Verhalten im Einzelnen“ und die Erwartungen in „B6 Qualität“, die eine dieser Aufgaben oder „allgemein“ nennen. Aus Regeln, Daten, Verbindungen nach außen und Einschränkungen (B5, B7, B8, B9) nimmst du, was diese Aufgaben betrifft.
   - was noch ungeklärt ist: die Tabelle „Offene Punkte“ am Ende beider Dateien

   Jede Angabe dort hat einen Stand. `Annahme` heißt: nicht bestätigt. Stützt sich eine Stelle im Blatt nur auf eine Annahme, wird sie ein offener Punkt oder eine Entscheidung. Lösungsideen (B10) sind keine Anforderungen; du übernimmst sie nicht ins Blatt, außer als Vorschlag in einer Entscheidung.

   Die Angaben dort haben Kennungen: Ziele `Z-N`, Funktionen `F-N`, Vorgaben `V13-N`, Gruppen `G-N`, Aufgaben `A-N`, Erwartungen an die Qualität `Q-N` und die Zeilen in B4, B5, B7, B8 und B9 (z. B. `B4-3`). Merke dir zu jeder Angabe, die du für dieses Blatt verwendest, ihre Kennung.

   **Die Spalte „Aus“:**
   - Nennt sie eine Aufgabe, die es in B3 nicht gibt oder die dort gestrichen ist: Stopp, melden.
   - Steht eine Aufgabe auch unter „Aus“ eines anderen Use Case, wurde sie geteilt. Du nimmst nur den Teil, der zum Ziel dieses Use Case gehört.
   - Steht dort „Person“ oder nichts, stammt der Use Case nicht aus einer Aufgabe. Dann suchst du in B3 bis B9, was zu seinem Ziel gehört. Findest du nichts, stützt sich das Blatt nur auf die Zeile der Liste; was dir fehlt, wird ein offener Punkt oder eine Entscheidung.
   - Verwendest du eine Aufgabe, die nicht unter „Aus“ steht, nennst du sie in der Meldung. Die Spalte „Aus“ änderst du nicht.

   **Offene Punkte dort:** Hat ein Punkt den Stand `offen` und nennt er unter „Betrifft“ eine Angabe, die du für dieses Blatt verwendest, oder eine Gruppe unter „Wer?“, ist diese Stelle nicht geklärt. Du schließt die Lücke nicht selbst und lässt die Stelle nicht still weg: Sie wird im Blatt ein offener Punkt, der die Datei, die Nummer des Punkts und die betroffene Kennung nennt, z. B. „Offener Punkt 4 in `docs/benutzeranforderungen.md` (betrifft A-3): …“. Punkte mit `geklärt` beachtest du nicht. Punkte mit „allgemein“ nennst du nur in der Meldung.
4. Abschnitte „Projekt“ und „Woher Muster kommen“ in `AGENTS.md`
5. Die Spalte „Code“ der Use Cases in `docs/use-cases.md`, auf die dieser aufbaut (aus der Liste „Use Cases“ oder aus „Vorher“ ableitbar), und daraus nur die Dateien, die dieser Use Case benutzt. Alte Blätter liest du nicht, weil sie veraltet sein können; maßgeblich ist der gebaute Code. Steht bei einem dieser Use Cases in der Spalte „Code“ noch „–“: Stopp, melden („UC-NN ist noch nicht gebaut“).

**Bei Bedarf:** Braucht Stufe 4, 6 oder 7 Statuscodes oder Pfadnamen, lies 1–2 ähnliche Endpunkte nach „Woher Muster kommen“ Punkt 3.

**Bei Widerspruch:** Das Register, `use-cases.md` und die beiden Interview-Dateien gehen vor dem Code. Jeder Widerspruch zwischen zwei Quellen wird ein offener Punkt; nichts still angleichen.

## 3. Stufen (nicht ausgeben)

Arbeite die Stufen nacheinander ab. Schreibe nicht alles auf einmal: Wer früh löst, hört auf, nach Problemen zu suchen. Jede Stufe hat ein Verbot; halte es ein.

0. **Geschichte:** eine konkrete Person mit Namen, eine konkrete Situation, ihr Motiv, das Ende. 3–4 Sätze, keine Fachbegriffe. Was sie aufdeckt (Motiv, Situation, versteckte Bedürfnisse), wird in den späteren Stufen zu Fällen, Regeln oder Entscheidungen. Verboten: die Geschichte ins Blatt schreiben, weil sie erfunden ist; ins Blatt gehört nur, was gilt.
1. **Wer und Ziel:** Wer, Ziel, Vorher, Nachher, Bei Fehler (siehe Vorlage). Unter „Wer“ steht, was die Zeile des Use Case unter „Wer?“ nennt; mehrere Gruppen trennst du mit Komma. Prüfe danach: Jede dieser Gruppen steht unter „B1 Benutzergruppen“ in `docs/benutzeranforderungen.md` und ist dort nicht `unerwünscht`, das Ziel passt zur Zeile des Use Case in `docs/use-cases.md`, und die Zielebene stimmt (siehe „Festlegungen“). Sonst: Stopp, melden. Verboten: schon Schritte schreiben.
2. **Ablauf:** 3–9 Schritte. Jeder Satz beginnt mit dem Akteur oder „Das System“. Der Akteur heißt im Ablauf und in den Fällen wie seine Gruppe. Stehen unter „Wer“ mehrere Gruppen, heißt er „Der Akteur“, und gemeint ist jede dieser Gruppen für sich. Lege den Ablauf fest, bevor du weitermachst. Verboten: Fehler und Sonderfälle.
   - Mehrere Gruppen unter „Wer“ heißt: Jede kann den ganzen Ablauf allein ausführen. Gilt etwas nur für eine von ihnen (ein Recht, eine Grenze), ist das eine Regel mit einem Fall, kein zweiter Ablauf. Handeln die Gruppen nacheinander, statt jede für sich: Stopp, melden („teilen“).
3. **Fälle sammeln:** Gehe jeden Schritt des Ablaufs durch und liste nur Probleme. Nutze dazu diese acht Fragen:
   - Warum machen wir das so? (Richtlinie)
   - Was verlangt ein Gesetz oder eine Vorschrift? (Vorschrift)
   - Wie wird diese Zahl berechnet? (Berechnung)
   - Wie hängen diese Daten zusammen? (Daten)
   - Was darf der Benutzer als Nächstes tun? (Benutzerentscheidung)
   - Was muss passieren, was darf nie passieren? (Ereignis)
   - Woher weiß das System, was es als Nächstes tun soll? (Systementscheidung)
   - Was ändert den Zustand eines Objekts? (Lebenszyklus)

   Denke dabei auch an die fünf Arten von Regeln (siehe „Regeln schreiben“): Was ist so? Was ist verboten oder beschränkt? Was löst etwas aus? Was wird gefolgert? Was wird berechnet?

   Verboten: schon Lösungen schreiben.
4. **Fälle behandeln:** Erst jetzt pro Problem die Reaktion des Systems, als ein Satz: „<Nr> · Falls …, dann antwortet das System mit <Statuscode>.“ Die Nummer ist der Schritt im Ablauf plus Buchstabe (`2a`, `2b`). Ändert sich im Datenbestand etwas anderes als unter „Bei Fehler“, nenne es im selben Satz. Die Statuscodes folgen den vorhandenen Endpunkten. Gibt es noch keine, gilt „Noch kein Muster“ aus `AGENTS.md`: eine Entscheidung mit Vorschlägen. Gleichen sich mindestens drei Fälle (z. B. Eingabeprüfungen), darfst du sie als Tabelle schreiben: `| Nr | Falls … | dann antwortet das System mit |`; die Nummern bleiben gleich.
5. **Regeln:** Jede Regel, die in Stufe 3–4 sichtbar wurde, schreibst du nach „Regeln schreiben“ (Abschnitt 4) und prüfst sie gegen das Regel-Register:
   - Bekannte Regel: dieselbe ID, derselbe Satz, nicht umformulieren, weil nur wortgleiche Sätze per `grep` gefunden werden, wenn eine Regel ersetzt wird.
   - Neue Regel: die nächste freie ID (höchste `BR-NNN` in `docs/use-cases.md` plus 1, per `grep`), mit Herkunft: `use-cases.md`, Interview, Person, Code oder Vorschlag (keine Quelle). „Interview“ heißt: Die Regel steht im Wortlaut unter „B5 Regeln“ in `docs/benutzeranforderungen.md` oder unter „V13 Vorgaben“ in `docs/vision-und-umfang.md`; nenne die Kennung ihrer Zeile dazu (z. B. `Interview B5-3` oder `Interview V13-1`). Hat sie dort den Stand `Annahme`, ist sie ein Vorschlag.
   - Widerspricht sie einer bestehenden Regel: nichts ersetzen, offener Punkt.
   - Setzt der vorhandene Code eine Regel um, die keinen Kommentar `BR-NNN` hat: nicht still übernehmen, sondern als neue Regel mit Herkunft „Code“.
   - Was setzt die Regel voraus (z. B. Anmeldung, Rollen, Besitzer)? Gibt es das schon im Code: in „Vorher“. Gibt es das noch nicht: Entscheidung.
   - Wird die Regel durch die Zeit statt durch einen Aufruf ausgelöst (z. B. „am Monatsende …“, „wenn die Frist abläuft, benachrichtige …“): offener Punkt; keinen Endpunkt und keinen Zeitplan erfinden. Ein Zustand, der von der Zeit abhängt („gilt als inaktiv“), ist erlaubt; er wird in der Antwort sichtbar.

   Verboten: eine bestehende Regel ändern oder ersetzen.
6. **Entscheidungen:** Was du nicht aus `use-cases.md`, den Interview-Dateien, dem Register oder dem gelesenen Code (Spalte „Code“ in `use-cases.md`, ähnliche Endpunkte) ableiten kannst und was nach außen sichtbar ist (Ablauf, Fälle, Regeln, Statuscodes), wird eine Entscheidung mit 2 (höchstens 3) Vorschlägen und ihren Folgen. Das gilt auch, wenn sich eine Regel auf mehrere Arten durchsetzen lässt, die man von außen sieht (z. B. ablehnen, zurückstellen, jemanden benachrichtigen). Verboten: so etwas selbst entscheiden, weil die Person festlegt, was nach außen sichtbar ist.
   - **Echte Wahl:** Die Vorschläge unterscheiden sich in dem, was man von außen sieht (Antwort, Statuscode, was gespeichert wird). Zwei Vorschläge mit denselben Folgen sind einer. Jeder Vorschlag lässt sich mit der Technologie aus „Projekt“ und dem vorhandenen Code bauen; braucht er etwas, das es noch nicht gibt, steht das unter „Was daraus folgt“.
   - **Abhängige Stellen markieren:** Hängt eine Stelle im Blatt von einer Entscheidung ab (z. B. „Nachher“, der Statuscode eines Falls, Endpunkt oder Erfolg eines Schritts), steht dort nur die Markierung `[En]`, nie „A oder B“ und nie „gemäß En“.
   - Jeder Vorschlag nennt in „Was gebaut würde“ für jede Markierung seiner Entscheidung den Wert, Stelle für Stelle: `[E1] S1 · Endpunkt: POST /api/login · [E1] S1 · Erfolg: 200`. Wer die Wahl einträgt, ersetzt damit jede Markierung, ohne etwas neu zu formulieren.
   - Was ein Vorschlag sonst ändern würde und sich nicht als Markierung schreiben lässt (z. B. eine neue Regel, ein neuer Fall, ein weiterer Use Case), steht unter „Was daraus folgt“.
7. **Schritte:** Teile die Umsetzung in Schritte; ein Schritt ist genau ein REST-Endpunkt (Methode und Pfad, benannt wie die vorhandenen Endpunkte). Ordne die Schritte so, dass jeder nur auf früheren aufbaut. Ordne jedem Schritt seinen Erfolgs-Statuscode und seine Fälle zu. Trage unter „Nutzt“ die vorhandenen Klassen und Methoden ein, die die Schritte benutzen, mit Pfad. Nur, was du in den Dateien aus Kontext-Punkt 5 gelesen hast; gibt es nichts: „nichts“. Fehlt etwas, das ein noch nicht gebauter Use Case liefern müsste: Stopp, melden.

## 4. Schreiben

Erst jetzt schreibst du das Blatt: die ganze Vorlage `docs/blatt.md`, gefüllt mit dem Ergebnis der Stufen, als `docs/blaetter/ucNN-<slug>.md` (Slug aus dem Titel in `use-cases.md`). Regeln schreibst du dabei nach „Regeln schreiben“.

### Regeln schreiben

Eine Regel ist eine Vorgabe des Fachs. Sie gilt auch ohne die App. Was die App daraufhin tut (Statuscode, Datenänderung), steht im Fall, nie in der Regel.

**Was keine Regel ist:**
- Technische Vorgaben (z. B. „Passwörter werden verschlüsselt gespeichert“, „Antworten sind JSON“). Sie stehen im Abschnitt „Projekt“ von `AGENTS.md` oder kommen aus dem Code.
- Begriffe. Sie stehen unter „B11 Begriffe“ in `docs/benutzeranforderungen.md`. Fehlt dort ein Begriff, den das Blatt braucht: offener Punkt.
- Bloße Datenfelder („Ein Projekt hat einen Namen“). Ein Fakt wird nur eine Regel, wenn er etwas nicht Offensichtliches festlegt: eindeutig, genau einer, höchstens, immer, nie.

**Satzform:** Wähle eine dieser Formen. Die Form zeigt, welche Art von Regel es ist; die Art selbst schreibst du nicht hin.

| Form | wird im Blatt sichtbar als |
|---|---|
| „Jedes … hat …“ / „… ist …“ | ein Fall, wenn sie verletzt würde (z. B. „schon vergeben“), sonst in „Nachher“ |
| „Nur … darf …“ / „… darf nicht …“ / „… muss …“ | ein Fall mit Ablehnung |
| „Wenn …, dann <Handlung>.“ | ein Satz im Ablauf oder in „Nachher“ |
| „Wenn …, dann gilt … als …“ | ein Zustand in „Nachher“ oder in der Antwort |
| „… = …“ oder eine kleine Tabelle | ein Wert in „Nachher“ oder in der Antwort |

**Klar und einfach:**
- Eine Regel, eine Aussage. Steht „oder“ im Wenn-Teil oder „und“ im Dann-Teil, teile sie in mehrere Regeln.
- Keine Technik: keine Statuscodes, Klassen, Endpunkte, Tabellennamen oder Variablen. Keine Fachwörter aus der Regel-Lehre (Constraint, Inference, Action Enabler).
- Nur Wörter aus „B11 Begriffe“ oder der Alltagssprache.
- Schwellen mit „mehr als“, „mindestens“, „höchstens“ oder „weniger als“, nie mit „innerhalb von“, weil dabei offen bleibt, ob die Grenze selbst dazugehört.
- Berechnungen als Formel in Worten, z. B. „Gesamtpreis = Summe aller Positionen − Rabatt + Versandkosten.“ Einheit und Rundung nennen, wenn sie wichtig sind („gerundet auf ganze Cent“).
- Bereiche als kleine Tabelle, im Blatt direkt unter der Regel-Zeile (im Register siehe „Danach in `docs/use-cases.md`“), mit einer ID für die ganze Tabelle. Die Grenzen schließen lückenlos an („1–5, 6–10, mehr als 10“); keine Zahl gehört zu zwei Bereichen. Ebenso eine Entscheidungstabelle, wenn sich ein Auslöser nicht in einfache Regeln teilen lässt.
- „Warum“: ein Satz Alltagssprache. Findest du für das Warum keine Quelle, ist die Regel ein Vorschlag.

**Kann sich ändern:** Zahlen, Fristen, Grenzwerte und Prozentsätze meist ja. Wer etwas darf, was eindeutig ist und was zusammengehört meist nein. Im Zweifel ja. Bei „ja“ steht in der Regel-Zeile im Blatt „einstellbar“; der Bauer legt den Wert dann in die Einstellungen statt fest in den Code.

**Beispiel:**

```
- BR-007 · Nur der Besitzer darf ein Projekt löschen. · S1 · Fall 2a
- BR-012 · Wenn ein Projekt seit mehr als 90 Tagen nicht geändert wurde, dann gilt es als inaktiv. · einstellbar · S3 · –
```

### Danach in `docs/use-cases.md`

- Status des Use Case auf 📄
- Neue Regeln als Zeile ins Regel-Register: ID, Satz, Warum, Herkunft (`use-cases.md`, Interview mit der Kennung der Zeile, Person, Code, Vorschlag), Kann sich ändern (`ja` / `nein`). Hat die Regel eine Tabelle: in der Zeile „(Tabelle unten)“, die Tabelle selbst nach dem Register unter `### BR-NNN · <Kurzname>`. Im Blatt steht dieselbe Tabelle direkt unter der Regel-Zeile. „Ersetzt durch“ trägst du nur ein, wenn die Person es sagt.

## 5. Selbstprüfung vor dem Stopp

Führe zuerst `bash .claude/skills/blatt/scripts/pruefe-blatt.sh <Blatt>` aus. Das Skript prüft das Mechanische: Platzhalter, Kopf- und Schritt-Status, leere Felder „(Person)“, Regel-IDs und Sätze gegen das Register, „einstellbar“, Markierungen und ihre Werte, Nennung eines Werkzeugs. Es nennt auch die nächste freie ID, Anzahlen und „Ohne Fall“ für die Meldung. Behebe jeden Befund und lass es erneut laufen. Was das Skript nicht prüft, prüfst du mit einem Befehl statt aus dem Gedächtnis (z. B. Pfade unter „Nutzt“ mit `ls`) oder mit Urteil (Punkte unten).

- Unter „Wer“ stehen genau die Gruppen aus der Zeile des Use Case, und jede steht unter „B1 Benutzergruppen“ in `docs/benutzeranforderungen.md`; Ziel ist ein Satz; Nachher und Bei Fehler sind ausgefüllt.
- Bei mehreren Gruppen unter „Wer“ beginnt kein Satz im Ablauf mit dem Namen nur einer Gruppe.
- Jede Aufgabe unter „Aus“ in der Zeile des Use Case gibt es in B3, und sie ist dort nicht gestrichen. Prüfe es per `grep`.
- Ziel, Ablauf, Fälle und Regeln nennen keine Klassen, Tabellen oder Methoden.
- Jeder Fall nennt einen Statuscode und steht bei genau einem Schritt.
- Jeder Schritt ist genau ein Endpunkt mit Erfolgs-Statuscode.
- Jede Regel ist im Blatt sichtbar: in einem Fall, einem Satz im Ablauf oder in „Nachher“.
- Jede Regel-ID im Blatt steht im Register, mit genau demselben Satz.
- Jede neue Regel mit Herkunft „Interview“ nennt eine Kennung `B5-N` oder `V13-N`, die es in der Datei gibt. Prüfe es per `grep`.
- Jeder offene Punkt mit dem Stand `offen` in den beiden Interview-Dateien, der eine verwendete Angabe oder eine Gruppe unter „Wer“ betrifft, steht im Blatt unter „Offene Punkte“. Prüfe es durch Nachlesen der beiden Tabellen.
- Jede Regel ist eine Aussage, ohne Technik und ohne Wörter aus der Regel-Lehre; ein Entwickler versteht sie beim ersten Lesen.
- Bei jedem Bereich schließen die Grenzen lückenlos an; keine Zahl gehört zu zwei Bereichen.
- Alle Felder „Wahl (Person)“ sind leer.
- Außerhalb von „Entscheidungen“ steht kein „A oder B“ für offene Entscheidungen, nur Markierungen `[En]`. Jede Markierung hat in jedem Vorschlag ihrer Entscheidung einen Wert, und jeder Wert in einem Vorschlag hat eine Markierung.
- Kopf-Status ist `Blatt`, alle Schritte sind `offen`.
- Keine erfundenen Klassen oder Pfade; jeder Eintrag unter „Nutzt“ wurde im Code gelesen.
- Kein Platzhalter `<…>` und kein Mustertext aus der Vorlage steht mehr im Blatt. Fehlt dir ein Wert: offener Punkt.

Ist ein Punkt nicht erfüllt, korrigiere das Blatt an dieser Stelle und prüfe den Punkt erneut. Gelingt es nach zwei Versuchen nicht: offener Punkt und in der Meldung nennen.

## 6. Meldung und Stopp

Melde in wenigen Zeilen:
- Pfad des Blatts
- die Geschichte aus Stufe 0, damit die Person prüft, ob der Use Case richtig verstanden ist
- die Aufgaben, auf die sich das Blatt stützt: die aus der Spalte „Aus“ und jede weitere, die du verwendet hast
- Anzahl Fälle, Regeln, Schritte (aus dem Skript), davon neue Regeln
- die Schritte im Ablauf, für die kein Fall gefunden wurde, z. B. „Ohne Fall: 1, 4“ (aus dem Skript)
- jede neue Regel mit ID, Satz und Herkunft. Regeln mit Herkunft „Code“ oder „Vorschlag“ muss die Person bestätigen, bevor sie das Blatt auf `Entschieden` setzt.
- die Entscheidungen E1 … als Liste mit ihrer Frage
- die offenen Punkte aus den Interview-Dateien, die dieses Blatt betreffen, mit Datei, Nummer und wer sie klärt; dazu die Punkte mit „allgemein“
- Warnung, falls mehr als 4 Entscheidungen oder mehr als 5 Schritte: „Use Case eventuell teilen.“

Dann stoppen. Die Person kann im selben Gespräch nachschärfen lassen (z. B. „mehr Vorschläge für E2“); das gilt als Auftrag, das Blatt an dieser Stelle zu ändern. Ändere nur diese Stelle, prüfe sie nach Abschnitt 5, melde in einem Satz, was sich geändert hat, und stoppe wieder.

## 7. Regel ersetzen

Eigener Aufruf, nur auf Anweisung der Person, z. B. „BR-003 wird ersetzt: Ein Passwort hat mindestens 10 Zeichen.“ Die Abschnitte 1–6 gelten dann nicht, außer „Regeln schreiben“ in Abschnitt 4.

1. **Kontext lesen:** `docs/use-cases.md` (Regel-Register), „B11 Begriffe“ in `docs/benutzeranforderungen.md` und „Regeln schreiben“ in Abschnitt 4. Die Blätter erst in Schritt 4.
2. **Vorprüfung:** Die alte Regel steht im Register und hat noch kein „Ersetzt durch“. Die Person hat den neuen Satz genannt (bei einer Tabelle auch die neue Tabelle). Sonst: nachfragen und sonst nichts tun. Nenne dann in einer Zeile, was du verstanden hast, bevor du weiterarbeitest: „BR-NNN wird ersetzt durch: <neuer Satz>“.
3. **Register:** Die neue Regel kommt als neue Zeile mit der nächsten freien ID ins Register, geschrieben nach „Regeln schreiben“, Herkunft Person. Bei der alten Regel trägst du unter „Ersetzt durch“ die neue ID ein. Den Satz der alten Regel änderst du nicht.
4. **Blätter finden:** `grep -l <alte ID> docs/blaetter/*.md`, ohne die Prüfungsdateien.
5. **In jedem dieser Blätter:**
   - In der Regel-Zeile alte ID und Satz durch neue ID und Satz ersetzen, wortgleich aus dem Register. „einstellbar“, Schritte und Fälle der Zeile bleiben. Eine Tabelle unter der Zeile ebenso ersetzen.
   - Ändert die neue Regel mehr als diese Zeile (z. B. einen Fall, einen Statuscode oder „Nachher“): nicht selbst ändern. Neuer Eintrag unter „Offene Punkte“ mit dem Vermerk „Person entscheidet“.
   - Die Schritte aus der Regel-Zeile auf `offen` setzen.
   - Kopf-Status auf `In Arbeit (k/n)` (k = Zahl der GRÜNEN Schritte), auch wenn er `Abnahme` oder `fertig` war.
   - Steht der Use Case in `docs/use-cases.md` auf ✅: zurück auf 📄.
6. **Meldung und Stopp:** neue Regel mit ID und Satz; pro Blatt die Schritte, die wieder `offen` sind; neue offene Punkte. Dann stoppen. Danach ruft die Person für jedes betroffene Blatt `bauen` auf.

## 8. Ein bestehendes Blatt vergleichen und ändern

Eigener Aufruf, nur auf Anweisung der Person. Ein Blatt gilt für den Stand, zu dem es geschrieben wurde. Sagt eine Gruppe später etwas anderes oder etwas Neues, erfährt das Blatt davon nichts. Dieser Abschnitt bringt es nach: zuerst vergleichen, dann entscheidet die Person, dann ändern. Die Abschnitte 1–6 gelten dann nicht, außer „Kontext lesen“ (Abschnitt 2, Punkte 1 bis 3) und „Regeln schreiben“ in Abschnitt 4.

**Vorprüfung:** Das Blatt des genannten Use Case existiert. Sonst: Stopp, melden. Nimm die erste Zeile der Tabelle, die zutrifft; daraus ergibt sich genau eine Aufgabe für diesen Aufruf. Nenne sie in einer Zeile, bevor du weiterarbeitest.

| Lage | Aufgabe |
|---|---|
| Die Person nennt im Aufruf, was mit Abweichungen geschieht (z. B. „O4 übernehmen, O5 nicht“), oder im Blatt steht eine Abweichung mit Wahl, aber ohne „Eingearbeitet“ | Ändern, nur diese Punkte |
| sonst | Vergleichen |

### Vergleichen

1. Lies das Blatt ganz und den Kontext nach Abschnitt 2, Punkte 1 bis 3. Code liest du nicht.
2. Vergleiche Vorher, Nachher, Bei Fehler, Ablauf, Fälle und Regeln mit dem, was die Gruppen zu den Aufgaben unter „Aus“ gesagt haben (B3 bis B9). Eine Abweichung ist:
   - **Widerspruch:** Das Blatt sagt etwas, dem eine Angabe widerspricht.
   - **Fehlt:** Eine Angabe nennt ein Verhalten, einen Fall oder eine Regel, die im Blatt nicht vorkommt.

   Keine Abweichung ist: was im Blatt steht und in den Angaben nicht (es kommt aus einer Entscheidung der Person oder aus dem Code); eine Lösungsidee (B10); eine andere Wortwahl bei gleichem Inhalt.
3. Angaben mit dem Stand `Annahme` und Angaben, die ein offener Punkt mit dem Stand `offen` betrifft, sind nicht geklärt. Daraus wird keine Abweichung; du nennst sie in der Meldung.
4. „Wer“ und „Ziel“ folgen der Zeile des Use Case in `docs/use-cases.md`. Sagt eine Gruppe dazu etwas anderes, als dort steht, nennst du es in der Meldung; die Person ändert zuerst die Liste.
5. Jede Abweichung wird ein neuer Eintrag unter „Offene Punkte“ im Blatt, mit leerer Wahl:

   ```
   - O<n> · S<n> · <Fälle> | – · Abweichung · Blatt: <was das Blatt sagt, oder „nichts“>. Angabe: <was dort steht> (<Kennungen>). Vorschlag: <welche Stelle wie lauten würde>.
     **Wahl (Person):**
   ```

   Der Vorschlag nennt jede Stelle, die sich ändern würde, mit ihrem neuen Wortlaut. Würde sich der Satz einer bestehenden Regel ändern, heißt der Vorschlag „BR-NNN ersetzen durch: <neuer Satz>“. Lässt sich eine Stelle nicht aus der Angabe schreiben, weil etwas nach außen Sichtbares offen bleibt (z. B. ein Statuscode), nennt der Vorschlag das als Frage.
6. Sonst änderst du am Blatt nichts: keine Stelle, keinen Status. Gibt es zu einer Abweichung schon einen offenen Punkt, auch einen mit „nicht übernehmen“, schreibst du sie nicht noch einmal.
7. **Meldung und Stopp:** jede Abweichung mit ihrer Nummer in einem Satz, oder „Das Blatt stimmt mit den Angaben überein.“; was nicht geklärt ist (Punkt 3); was die Liste betrifft (Punkt 4). Als Nächstes füllt die Person bei jeder Abweichung die Wahl („übernehmen“, „nicht übernehmen: <Grund>“ oder ihren eigenen Wortlaut) und ruft `blatt` für diesen Use Case wieder auf. Solange eine Wahl leer ist, wird an diesem Blatt nicht weitergebaut.

### Ändern

1. Lies das Blatt ganz, `docs/use-cases.md` (Regel-Register) und die Angaben, die die Punkte nennen. Nennt die Person ihre Wahl im Aufruf, trägst du sie zuerst wortgleich ins Feld „Wahl (Person)“ ein.
2. Für jeden Punkt mit einer Wahl, die nicht mit „nicht übernehmen“ beginnt:
   - Ändere genau die Stellen, die der Vorschlag nennt. Nennt die Wahl einen eigenen Wortlaut, gilt dieser.
   - Ein neuer Fall bekommt den nächsten freien Buchstaben seines Schritts im Ablauf und steht in der Schritt-Tabelle bei genau einem Schritt.
   - Eine neue Regel schreibst du nach „Regeln schreiben“, mit der nächsten freien ID und der Herkunft „Interview“ mit der Kennung der Zeile oder „Person“, und trägst sie ins Regel-Register ein.
   - Heißt der Vorschlag „BR-NNN ersetzen durch …“, ersetzt du die Regel nach Abschnitt 7, in allen Blättern.
   - Braucht die Änderung einen weiteren Endpunkt, kommt ein neuer Schritt mit der nächsten Nummer ans Ende der Tabelle, Status `offen`.
   - Verboten: mehr ändern, als der Punkt nennt. Reicht das nicht, weil etwas nach außen Sichtbares offen bleibt, das weder die Wahl noch die Angabe festlegt: Du arbeitest den Punkt nicht ein und nennst in der Meldung, was fehlt.
   - Passt der Use Case danach nicht mehr auf die Zielebene (siehe „Festlegungen“): Du arbeitest den Punkt nicht ein. Stopp, melden („teilen“).
3. Unter jeden eingearbeiteten Punkt schreibst du, was geändert ist:

   ```
     **Eingearbeitet (Schreiber):** <geänderte Stellen> · wieder offen: S<n> | –
   ```
4. **Status:** Jeder Schritt, dessen Endpunkt, Erfolg, Fälle oder Regeln sich geändert haben und der nicht `offen` ist, steht wieder auf `offen`. Ist dadurch ein Schritt zurückgesetzt oder ein neuer dazugekommen und war der Kopf-Status `In Arbeit (k/n)`, `Abnahme` oder `fertig`: Kopf-Status `In Arbeit (k/n)` (k = Zahl der GRÜNEN Schritte); steht der Use Case in `docs/use-cases.md` auf ✅: zurück auf 📄. War der Kopf-Status `Blatt` oder `Entschieden`, bleibt er.
5. **Selbstprüfung:** Führe das Prüfskript aus Abschnitt 5 aus. Seine Befunde zu Kopf-Status, Schritt-Status und ausgefüllten Feldern „(Person)“ gelten für ein bestehendes Blatt nicht; jeden anderen behebst du. Prüfe danach: Jede geänderte Stelle steht in einem Punkt mit „Eingearbeitet“; kein Punkt mit „nicht übernehmen“ hat etwas geändert; jeder Fall steht bei genau einem Schritt; jede Regel-ID steht mit demselben Satz im Register.
6. **Meldung und Stopp:** pro Punkt, was geändert ist; die Schritte, die wieder `offen` sind; neue Regeln mit ID und Satz; Punkte, die du nicht einarbeiten konntest, mit dem, was fehlt. Dann stoppen. Danach ruft die Person `bauen` auf.
