# Das Blatt schreiben

Du schreibst das Blatt aus dem Whiteboard: die ganze Vorlage `assets/blatt.md`, als `docs/use-cases/ucNN-<slug>.md` (Slug aus dem Titel in `docs/use-cases/use-cases.md`).

## 1. Was du liest

1. das Whiteboard dieses Use Case, `docs/whiteboard/ucNN-<slug>.md`, ganz, mit jeder Wahl der Person
2. die Vorlage `assets/blatt.md`
3. `docs/idee.md` und `docs/use-cases/use-cases.md` vollständig, mit dem Regel-Register und den Daten
4. die Abschnitte „Projekt“ und „Woher Muster kommen“ in `AGENTS.md`
5. die Spalte „Code“ der Use Cases in `docs/use-cases/use-cases.md`, auf die dieser aufbaut, und daraus nur die Dateien, die dieser Use Case benutzt. Alte Blätter liest du nicht, weil sie veraltet sein können; maßgeblich ist der gebaute Code.

Brauchst du Statuscodes oder Pfadnamen, lies ein bis zwei ähnliche Endpunkte nach „Woher Muster kommen“ Punkt 3.

## 2. Was vom Whiteboard gilt

- Was unter „Einig“ steht, gilt.
- Was unter „Von den Rollen entschieden“ steht, gilt. Hat die Person etwas darunter geschrieben, gilt das.
- Was die Person in ein Feld „Wahl (Person)“ geschrieben hat, gilt, in ihrem Wortlaut. Es geht den Antworten der Rollen vor.
- Was die Person unter eine Zeile in „Nicht übernommen“ geschrieben hat, gilt wie eine Wahl. Steht dort nichts von ihr, gilt der Standard.
- Schreibt die Person in ein Feld, dass etwas offen bleibt, wird die Stelle im Blatt ein offener Punkt, der die Nummer vom Whiteboard nennt.
- Was nur eine Rolle gesagt hat und weder unter „Einig“ noch unter „Von den Rollen entschieden“ steht, ist ein Vorschlag. Im Blatt wird daraus eine Entscheidung oder ein offener Punkt.
- Was unter „Aus anderen Workshops“ steht, ist ein Hinweis. Ins Blatt kommt es nur, wenn es auch unter „Einig“ steht.
- Was unter „Vorgemerkt“ oder „Ohne Use Case“ steht, kommt nicht ins Blatt. Was die Person unter „Ohne Use Case“ gewählt hat, trägst du in `docs/use-cases/use-cases.md` ein (Abschnitt 5).
- Nichts aus dem Gedächtnis: Jede Angabe im Blatt steht auf dem Whiteboard, in `docs/idee.md`, im Regel-Register, unter „Daten“ oder im gelesenen Code.

**Bei Widerspruch:** Das Regel-Register, `docs/use-cases/use-cases.md` und die Wahl der Person gehen vor dem Code. Jeder Widerspruch zwischen zwei Quellen wird ein offener Punkt; nichts still angleichen.

## 3. Abschnitt für Abschnitt

| Abschnitt im Blatt | kommt aus |
|---|---|
| Kopf: Wer, Ziel, Vorher, Nachher, Daten, Bei Fehler | Frage 1, Zeile des Use Case |
| Ablauf, andere Wege | Frage 1 |
| Fälle | Fragen 2 und 3 |
| Bewusst nicht behandelt | Frage 3, mit der Wahl der Person |
| Regeln | Frage 4, Regel-Register |
| Entscheidungen | was keine Quelle festlegt |
| Schritte, „Nutzt“ im Kopf | Frage 5, gelesener Code |
| Offene Punkte | Wahl „bleibt offen“, Widersprüche zwischen Quellen |
| Abnahme | „Woran es die Benutzer merken“, wortgleich; hat die Person bei einem Widerspruch dazu anders gewählt, gilt ihre Wahl. Das Feld „Durchlauf (Person)“ bleibt leer. |

### Wer und Ziel

Unter „Wer“ steht, was die Zeile des Use Case unter „Wer?“ nennt; mehrere Gruppen trennst du mit Komma. Prüfe: Jede dieser Gruppen steht in `docs/idee.md`, das Ziel passt zur Zeile des Use Case, und die Zielebene stimmt (siehe „Festlegungen“ in `SKILL.md`). Sonst: Stopp, melden.

### Daten

Im Blatt steht unter „Daten“ nur, was dieser Use Case neu dazubringt oder ändert: das Ding und die neuen Angaben. Bringt er nichts Neues: „–“. Woraus das Ding besteht und was dafür gilt, steht einmal für das ganze Projekt in `docs/use-cases/use-cases.md` unter „Daten“; das schreibst du im Blatt nicht noch einmal, auch nicht unter „Vorher“. Dort stehen Dinge des Fachs, in den Wörtern des Fachs, ohne Tabellennamen und Datentypen.

Widerspricht eine neue Angabe dem, was dort schon steht: nichts ändern, offener Punkt. Hängt eine Angabe von einer Entscheidung ab, trägst du sie nicht ein; sie steht beim Vorschlag unter „Was daraus folgt“.

### Ablauf

3 bis 9 Schritte, mit den Nummern vom Whiteboard. Er endet mit dem Schritt, nach dem das Ziel erreicht ist, dazu kommt nur, was auf dem Whiteboard mit Grund „bleibt“. Jeder Satz beginnt mit dem Akteur oder „Das System“. Der Akteur heißt im Ablauf und in den Fällen wie seine Gruppe. Stehen unter „Wer“ mehrere Gruppen, heißt er „Der Akteur“, und gemeint ist jede dieser Gruppen für sich.

Zu jedem Endpunkt gibt es im Ablauf einen Satz, der sagt, was der Akteur beim Erfolg erfährt, so wie es unter „Einig“ steht: was jetzt gilt, was als Nächstes geschieht, was er noch ändern kann.

Mehrere Gruppen unter „Wer“ heißt: Jede kann den ganzen Ablauf allein ausführen. Gilt etwas nur für eine von ihnen (ein Recht, eine Grenze), ist das ein Fall, kein zweiter Ablauf; eine Regel ist es nur, wenn es auch ohne die App gilt. Handeln die Gruppen nacheinander, statt jede für sich: Stopp, melden („teilen“).

### Andere Wege

Jeder andere Weg vom Whiteboard, mit seiner Nummer, als ein Satz: „<Nr> · Wenn …, dann antwortet das System mit <Statuscode>; <der Akteur> erfährt, …“. Der Statuscode ist ein Erfolg. Danach gilt, was unter „Nachher“ steht; was davon abweicht, nennst du im selben Satz oder im Satz danach. „mehr, weil“ und „einstellbar“ schreibst du wie bei den Fällen. Gibt es keinen anderen Weg: „Keine.“ Beispiel:

```
- 3a · Wenn die Sachbearbeitung mehrere Rechnungen auf einmal freigibt, dann antwortet das System mit 200; sie erfährt, welche Rechnungen jetzt freigegeben sind. Jede davon hat dasselbe Datum der Freigabe.
```

Erreicht ein Weg das Ziel nicht, ist er ein Fall.

### Fälle

Pro Problem aus Frage 2 die Reaktion aus Frage 3, als ein Satz: „<Nr> · Falls …, dann antwortet das System mit <Statuscode>; <der Akteur> erfährt, …“. Was er erfährt, übernimmst du so genau, wie es unter „Einig“ steht: was los ist, woran es liegt, was er jetzt tun kann. Soll er den Grund nicht erfahren, z. B. damit niemand Konten erraten kann, steht auch das im Satz. Du legst den Inhalt fest, nicht den Wortlaut der Meldung. Die Nummer bleibt die vom Whiteboard (`2a`, `2b`); „Schaden“, „oft“ und „selten“ übernimmst du nicht. Ändert sich im Datenbestand etwas anderes als unter „Bei Fehler“, nenne es im selben Satz.

**Bedarf zuerst:** Der Satz sagt, was erreicht werden soll, und nicht genauer als nötig, wie. Verlangt er mehr als den Standard des Frameworks (`AGENTS.md`, Grundregel 7), steht der Grund vom Whiteboard am Ende der Zeile: „· mehr, weil: <Grund>“; was dafür gebaut wird, steht nicht dabei. Nur dann gilt die genaue Lösung. Ohne „mehr, weil“ nimmt der Bauer den Standard, und der Prüfer prüft, ob der Bedarf erfüllt ist. Für einen Satz im Ablauf gilt dasselbe.

| Zu genau | Besser |
|---|---|
| „Nach dem fünften falschen Versuch ist das Anmelden ab diesem Versuch genau 15 Minuten gesperrt.“ | „Falls jemand zu oft ein falsches Passwort angibt, dann antwortet das System mit 429; der Akteur erfährt, wie lange er warten muss.“ |

**Einstellbar:** Nennt ein Fall eine Zahl, Frist oder Grenze, die sich ändern kann, oder braucht er eine, steht ganz am Ende der Zeile „· einstellbar: <Wert>“, bei mehreren Werten mit Komma getrennt. Ob sie sich ändern kann, steht auf dem Whiteboard bei Frage 3; steht dort nichts, gilt dasselbe wie bei Regeln („Kann sich ändern“, Abschnitt 4). Steht die Zahl nur im Ablauf, steht „einstellbar“ dort am Ende des Satzes. Kommt die Zahl aus einer Regel des Fachs, steht „einstellbar“ nur in der Regel-Zeile. Statuscodes sind nie einstellbar. Beispiel:

```
- 2e · Falls jemand zu oft ein falsches Passwort angibt, dann antwortet das System mit 429; der Akteur erfährt, wie lange er warten muss. · einstellbar: 5 Versuche, 15 Minuten
```

Die Statuscodes folgen den vorhandenen Endpunkten. Gibt es noch keine, gilt „Noch kein Muster“ aus `AGENTS.md`: eine Entscheidung mit Vorschlägen. Gleichen sich mindestens drei Fälle (z. B. Eingabeprüfungen), darfst du sie als Tabelle schreiben: `| Nr | Falls … | dann antwortet das System mit | der Akteur erfährt |`; die Nummern bleiben gleich.

Was in `AGENTS.md` unter „Vorgaben für alle Use Cases“ steht, wiederholst du nicht als Fall. Muss dieser Use Case davon abweichen, ist das eine Entscheidung.

### Bewusst nicht behandelt

Jede Zeile aus „Bewusst nicht behandelt“ auf dem Whiteboard, mit ihrer Nummer, „später“ oder „gar nicht“ und dem Grund. Hat die Person eine Nummer herausgenommen, wird daraus ein Fall oder ein anderer Weg; fehlt dafür auf dem Whiteboard die Antwort des Systems, gilt der Standard des Frameworks, und ist auch der nicht bekannt, wird es eine Entscheidung. Ist es ein ganzer Schritt, dessen Probleme im Workshop nicht besprochen wurden, wird es ein offener Punkt. Ist ein ganzer Schritt oder ein anderer Weg „später“, steht er nicht unter „Ablauf“ oder „Andere Wege“, und seine Probleme stehen nicht unter „Fälle“; die Nummern der anderen Schritte bleiben. Ohne die Wahl der Person steht hier nichts. Gibt es keine Zeile: „Nichts.“

### Regeln

Ins Blatt und ins Regel-Register kommen nur Regeln des Fachs. Was dazugehört, steht in Abschnitt 4. Gibt es keine, steht unter „Regeln“ „Keine.“

Jede Regel aus Frage 4 schreibst du nach „Regeln schreiben“ (Abschnitt 4) und prüfst sie gegen das Regel-Register:

- Bekannte Regel: dieselbe ID, derselbe Satz, nicht umformulieren, weil nur wortgleiche Sätze per `grep` gefunden werden, wenn eine Regel ersetzt wird.
- Neue Regel: die nächste freie ID (höchste `BR-NNN` in `docs/use-cases/use-cases.md` plus 1, per `grep`), mit Herkunft:
  - `Idee`: Sie steht in `docs/idee.md`.
  - `Workshop`: Sie steht unter „Einig“ oder unter „Von den Rollen entschieden“; nenne die Rolle, von der sie kam, z. B. `Workshop (Fachexperte)`.
  - `Person`: Sie stammt aus einer Wahl der Person.
  - `Code`: Der vorhandene Code setzt sie um.
  - `Vorschlag`: Sie hat keine dieser Quellen, oder nur eine Rolle hat sie genannt.
- Widerspricht sie einer bestehenden Regel: nichts ersetzen, offener Punkt.
- Setzt der vorhandene Code eine Regel des Fachs um, die keinen Kommentar `BR-NNN` hat: nicht still übernehmen, sondern als neue Regel mit Herkunft „Code“.
- Was setzt die Regel voraus (z. B. Anmeldung, Rollen, Besitzer)? Gibt es das schon im Code: in „Vorher“. Gibt es das noch nicht: Entscheidung.
- Wird die Regel durch die Zeit statt durch einen Aufruf ausgelöst (z. B. „am Monatsende …“, „wenn die Frist abläuft, benachrichtige …“): offener Punkt; keinen Endpunkt und keinen Zeitplan erfinden. Ein Zustand, der von der Zeit abhängt („gilt als inaktiv“), ist erlaubt; er wird in der Antwort sichtbar.

Verboten: eine bestehende Regel ändern oder ersetzen.

### Entscheidungen

Was du nicht aus dem Whiteboard, `docs/idee.md`, dem Register oder dem gelesenen Code ableiten kannst und was nach außen sichtbar ist (Ablauf, Fälle, Regeln, Statuscodes), wird eine Entscheidung mit 2 (höchstens 3) Vorschlägen und ihren Folgen. Das gilt auch, wenn sich eine Regel auf mehrere Arten durchsetzen lässt, die man von außen sieht (z. B. ablehnen, zurückstellen, jemanden benachrichtigen). Verboten: so etwas selbst entscheiden, weil die Person festlegt, was nach außen sichtbar ist.

- **Echte Wahl:** Die Vorschläge unterscheiden sich in dem, was man von außen sieht (Antwort, Statuscode, was gespeichert wird). Zwei Vorschläge mit denselben Folgen sind einer. Jeder Vorschlag lässt sich mit der Technologie aus „Projekt“ und dem vorhandenen Code bauen; braucht er etwas, das es noch nicht gibt, steht das unter „Was daraus folgt“.
- **Standard zuerst:** Gibt es für die Frage einen Standard des Frameworks (`AGENTS.md`, Grundregel 7), ist er Vorschlag 1, und unter „Was daraus folgt“ steht, was er nicht kann. Bei jedem anderen Vorschlag steht dort, was zusätzlich entsteht, z. B. „eigene Klasse, eigene Prüfung bei jedem Aufruf“. „Etwas mehr Aufwand“ genügt nicht. Unter „Warum sich die Frage stellt“ steht, welcher Benutzer mehr als den Standard braucht und wofür, oder „Kein Benutzer braucht mehr.“
- **Abhängige Stellen markieren:** Hängt eine Stelle im Blatt von einer Entscheidung ab (z. B. „Nachher“, der Statuscode eines Falls, Endpunkt oder Erfolg eines Schritts), steht dort nur die Markierung `[En]`, nie „A oder B“ und nie „gemäß En“.
- Jeder Vorschlag nennt in „Was gebaut würde“ für jede Markierung seiner Entscheidung den Wert, Stelle für Stelle: `[E1] S1 · Endpunkt: POST /api/login · [E1] S1 · Erfolg: 200`. Wer die Wahl einträgt, ersetzt damit jede Markierung, ohne etwas neu zu formulieren.
- Was ein Vorschlag sonst ändern würde und sich nicht als Markierung schreiben lässt (z. B. eine neue Regel, ein neuer Fall, ein weiterer Use Case), steht unter „Was daraus folgt“.

### Schritte

Teile die Umsetzung in Schritte; ein Schritt ist genau ein REST-Endpunkt (Methode und Pfad, benannt wie die vorhandenen Endpunkte). Geh von Frage 5 aus. Ordne die Schritte so, dass jeder nur auf früheren aufbaut. Ordne jedem Schritt seinen Erfolgs-Statuscode, seine anderen Wege und seine Fälle zu; beide stehen in der Spalte „Fälle“.

Trage unter „Nutzt“ die vorhandenen Klassen und Methoden ein, die die Schritte benutzen, mit Pfad. Nur, was du selbst in den Dateien gelesen hast; gibt es nichts: „nichts“. Was der Entwickler im Workshop genannt hat, liest du nach, bevor du es einträgst. Fehlt etwas, das ein noch nicht gebauter Use Case liefern müsste: Stopp, melden.

## 4. Regeln schreiben

Eine Regel ist eine Vorgabe des Fachs. Sie gilt auch ohne die App. Was die App daraufhin tut (Statuscode, Datenänderung), steht im Fall, nie in der Regel.

**Die Prüffrage:** Würde der Satz auch gelten, wenn nur mit Papier und E-Mail gearbeitet wird?

| Satz | Auch ohne die App? | Wohin |
|---|---|---|
| „Eine Rechnung ist 14 Tage nach ihrem Datum fällig.“ | ja | Regel |
| „Nach fünf falschen Passwörtern muss man 15 Minuten warten.“ | nein | Fall |
| „Beim Abmelden endet nur diese eine Anmeldung.“ | nein | Ablauf oder Fall |

**Was keine Regel ist:**

- Technische Vorgaben (z. B. „Passwörter werden verschlüsselt gespeichert“, „Antworten sind JSON“). Gelten sie für alle Use Cases, stehen sie in `AGENTS.md` unter „Vorgaben für alle Use Cases“; sonst kommen sie aus dem Code.
- Was das System tut und wie es sich schützt (z. B. Wartezeiten, Dauer einer Anmeldung). Es steht im Ablauf oder im Fall, nur dort.
- Begriffe. Sie stehen unter „Begriffe“ in `docs/idee.md`. Fehlt dort ein Begriff, den das Blatt braucht: offener Punkt.
- Daten: was gespeichert wird und was dafür gilt, auch mit „genau ein“, „höchstens“ oder „nur einmal vergeben“ (z. B. „Jedes Konto hat genau eine Rolle“). Sie stehen in `docs/use-cases/use-cases.md` unter „Daten“. Kann ein Aufruf dagegen verstoßen, gibt es dazu einen Fall.

**Satzform:** Wähle eine dieser Formen. Die Form zeigt, welche Art von Regel es ist; die Art selbst schreibst du nicht hin.

| Form | wird im Blatt sichtbar als |
|---|---|
| „Jedes … hat …“ / „… ist …“ | ein Fall, wenn sie verletzt würde, sonst in „Nachher“ |
| „Nur … darf …“ / „… darf nicht …“ / „… muss …“ | ein Fall mit Ablehnung |
| „Wenn …, dann <Handlung>.“ | ein Satz im Ablauf oder in „Nachher“ |
| „Wenn …, dann gilt … als …“ | ein Zustand in „Nachher“ oder in der Antwort |
| „… = …“ oder eine kleine Tabelle | ein Wert in „Nachher“ oder in der Antwort |

**Klar und einfach:**

- Eine Regel, eine Aussage. Steht „oder“ im Wenn-Teil oder „und“ im Dann-Teil, teile sie in mehrere Regeln.
- Keine Technik: keine Statuscodes, Klassen, Endpunkte, Tabellennamen oder Variablen. Keine Fachwörter aus der Regel-Lehre.
- Nur Wörter aus „Begriffe“ in `docs/idee.md` oder der Alltagssprache.
- Schwellen mit „mehr als“, „mindestens“, „höchstens“ oder „weniger als“, nie mit „innerhalb von“, weil dabei offen bleibt, ob die Grenze selbst dazugehört.
- Berechnungen als Formel in Worten, z. B. „Gesamtpreis = Summe aller Positionen − Rabatt + Versandkosten.“ Einheit und Rundung nennen, wenn sie wichtig sind („gerundet auf ganze Cent“).
- Bereiche als kleine Tabelle, im Blatt direkt unter der Regel-Zeile, mit einer ID für die ganze Tabelle. Die Grenzen schließen lückenlos an („1–5, 6–10, mehr als 10“); keine Zahl gehört zu zwei Bereichen. Ebenso eine Entscheidungstabelle, wenn sich ein Auslöser nicht in einfache Regeln teilen lässt.
- „Warum“: ein Satz Alltagssprache. Findest du für das Warum keine Quelle, ist die Regel ein Vorschlag.

**Kann sich ändern:** Zahlen, Fristen, Grenzwerte und Prozentsätze meist ja. Wer etwas darf und was zusammengehört meist nein. Im Zweifel ja. Bei „ja“ steht in der Regel-Zeile im Blatt „einstellbar“; der Bauer legt den Wert dann in die Einstellungen statt fest in den Code.

**Beispiel:**

```
- BR-007 · Nur die Projektleitung darf eine Rechnung freigeben. · S1 · Fall 2a
- BR-012 · Wenn eine Rechnung seit mehr als 14 Tagen fällig ist, dann gilt sie als überfällig. · einstellbar · S3 · –
```

## 5. Danach in `docs/use-cases/use-cases.md` und `AGENTS.md`

**In `docs/use-cases/use-cases.md`:**

- Status des Use Case auf 📄
- Neue Regeln als Zeile ins Regel-Register: ID, Satz, Warum, Herkunft, Kann sich ändern (`ja` / `nein`). Hat die Regel eine Tabelle: in der Zeile „(Tabelle unten)“, die Tabelle selbst nach dem Register unter `### BR-NNN · <Kurzname>`. Im Blatt steht dieselbe Tabelle direkt unter der Regel-Zeile. „Ersetzt durch“ trägst du nur ein, wenn die Person es sagt.
- Neue Daten im Abschnitt „Daten“: ein neues Ding als neue Zeile; eine neue Angabe in der Zeile des Dings, dazu unter „Aus“ dieser Use Case. Was dort schon steht, änderst und löschst du nicht.
- Wahl der Person unter „Ohne Use Case“ auf dem Whiteboard:
  - „neuer Use Case“: neue Zeile in der Liste „Use Cases“ mit der nächsten freien Nummer, an der Stelle, die die Person nennt; nennt sie keine, am Ende. Der Titel ist eine Tätigkeit mit ihrem Gegenstand; „Wer?“ und „Ziel“ stehen auf dem Whiteboard. Unter „Aus“ steht die Rolle, die es genannt hat, unter „Code“ „–“, Status 💡.
  - „später“: dieselbe Zeile, immer am Ende.
  - „nein“: neue Zeile unter „Aufgaben ohne Use Case“, mit dem Grund der Person; nennt sie keinen, mit dem Grund vom Whiteboard.
  - „bleibt offen“: wie „nein“, mit dem Grund „offen“.

  Die Reihenfolge der anderen Zeilen änderst du nicht.

**In `AGENTS.md`**, Abschnitt „Vorgaben für alle Use Cases“: Jede Zeile, die auf dem Whiteboard unter „Vorgaben für alle Use Cases“ steht, trägst du dort ein, als ein Satz mit ihren Ausnahmen und diesem Use Case in Klammern. Der Fall bleibt in diesem Blatt stehen, weil er hier gebaut wird. Was die Person auf dem Whiteboard anders gewählt hat, geht vor. Widerspricht eine neue Vorgabe einer bestehenden: nichts ändern, offener Punkt. Hängt sie von einer Entscheidung ab, trägst du sie nicht ein; sie steht beim Vorschlag unter „Was daraus folgt“. Sonst änderst du an `AGENTS.md` nichts.

## 6. Prüfen

Das Prüfskript läuft zuerst (siehe Schritt 6 in `SKILL.md`). Was es nicht prüft, prüfst du mit einem Befehl statt aus dem Gedächtnis (z. B. Pfade unter „Nutzt“ mit `ls`) oder mit Urteil:

- Unter „Wer“ stehen genau die Gruppen aus der Zeile des Use Case, und jede steht in `docs/idee.md`; Ziel ist ein Satz; Nachher und Bei Fehler sind ausgefüllt.
- Bei mehreren Gruppen unter „Wer“ beginnt kein Satz im Ablauf mit dem Namen nur einer Gruppe.
- Ziel, Ablauf, andere Wege, Fälle und Regeln nennen keine Klassen, Tabellen oder Methoden.
- Jede neue Angabe aus dem Blatt steht in `docs/use-cases/use-cases.md` unter „Daten“, und kein Ding steht dort zweimal. Unter „Vorher“ ist kein Ding beschrieben.
- Jede Wahl unter „Ohne Use Case“ steht als Zeile in `docs/use-cases/use-cases.md`, und keine andere Zeile der Liste hat sich geändert.
- Jede Vorgabe vom Whiteboard steht in `AGENTS.md` unter „Vorgaben für alle Use Cases“, und kein Fall wiederholt eine Vorgabe aus einem früheren Use Case.
- Nach dem letzten Schritt im Ablauf gilt, was unter „Nachher“ steht. Kommt nach dem Erreichen des Ziels noch ein Schritt, hat er auf dem Whiteboard einen Grund.
- Jede Zeile unter „Vorher“ ist beantwortet: Es kann nicht vorkommen, es ist eine Vorgabe für alle Use Cases, oder es gibt dafür einen Fall.
- Jeder Fall und jeder andere Weg nennt einen Statuscode und was der Akteur erfährt, und er steht bei genau einem Schritt.
- Jeder andere Weg erreicht das Ziel des Use Case, und kein Fall tut es.
- Jede Zahl, die sich ändern kann, ist an genau einer Stelle „einstellbar“: im Fall, im anderen Weg, im Ablauf oder in der Regel-Zeile.
- Zu jedem Endpunkt steht im Ablauf, was der Akteur beim Erfolg erfährt.
- Kein Satz verlangt etwas, das nur eine Oberfläche erfüllen kann.
- Unter „Abnahme“ steht für jede Gruppe unter „Wer“ mindestens ein Satz, und jeder lässt sich mit den Schritten dieses Blatts nachspielen.
- Jeder Schritt ist genau ein Endpunkt mit Erfolgs-Statuscode.
- Jeder Satz in Ablauf, anderen Wegen und Fällen, der mehr verlangt als den Standard des Frameworks, hat auf dem Whiteboard einen Grund oder eine Wahl der Person, und im Blatt steht „mehr, weil“ dabei. Fehlt beides, gilt der Standard, und der Satz nennt nur den Bedarf.
- Jede neue Regel besteht die Prüffrage aus Abschnitt 4: Sie gilt auch ohne die App. Besteht sie nicht, steht ihr Inhalt im Ablauf, im Fall oder im Kopf und nicht unter „Regeln“ und nicht im Register.
- Jede Regel ist im Blatt sichtbar: in einem Fall, einem anderen Weg, einem Satz im Ablauf oder in „Nachher“.
- Jede Regel ist eine Aussage, ohne Technik; ein Entwickler versteht sie beim ersten Lesen.
- Bei jedem Bereich schließen die Grenzen lückenlos an; keine Zahl gehört zu zwei Bereichen.
- Jedes Problem aus Frage 2 steht im Blatt als Fall, unter „Bewusst nicht behandelt“ oder als offener Punkt, aber nur an einer Stelle. Kein „Schaden“ steht unter „Bewusst nicht behandelt“, außer das System kann ihn nicht erkennen.
- Jede Wahl der Person vom Whiteboard steht im Blatt an ihrer Stelle, oder als offener Punkt, wenn sie „bleibt offen“ sagt. Prüfe es durch Nachlesen des Whiteboards.
- Außerhalb von „Entscheidungen“ steht kein „A oder B“ für offene Entscheidungen, nur Markierungen `[En]`.
- Keine erfundenen Klassen oder Pfade; jeder Eintrag unter „Nutzt“ wurde im Code gelesen.
- Fehlt dir ein Wert: offener Punkt, kein Platzhalter.
