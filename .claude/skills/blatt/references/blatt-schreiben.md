# Das Blatt schreiben

Du schreibst das Blatt aus dem Whiteboard: die ganze Vorlage `assets/blatt.md`, als `docs/use-cases/ucNN-<slug>.md` (Slug aus dem Titel in `docs/use-cases/use-cases.md`).

## 1. Was du liest

1. das Whiteboard dieses Use Case, `docs/whiteboard/ucNN-<slug>.md`, ganz, mit jeder Wahl der Person
2. die Vorlage `assets/blatt.md`
3. `docs/idee.md` und `docs/use-cases/use-cases.md` vollständig, mit dem Regel-Register
4. die Abschnitte „Projekt“ und „Woher Muster kommen“ in `AGENTS.md`
5. die Spalte „Code“ der Use Cases in `docs/use-cases/use-cases.md`, auf die dieser aufbaut, und daraus nur die Dateien, die dieser Use Case benutzt. Alte Blätter liest du nicht, weil sie veraltet sein können; maßgeblich ist der gebaute Code.

Brauchst du Statuscodes oder Pfadnamen, lies ein bis zwei ähnliche Endpunkte nach „Woher Muster kommen“ Punkt 3.

## 2. Was vom Whiteboard gilt

- Was unter „Einig“ steht, gilt.
- Was die Person in ein Feld „Wahl (Person)“ geschrieben hat, gilt, in ihrem Wortlaut. Es geht den Antworten der Rollen vor.
- Schreibt die Person in ein Feld, dass etwas offen bleibt, wird die Stelle im Blatt ein offener Punkt, der die Nummer vom Whiteboard nennt.
- Was nur eine Rolle gesagt hat und nicht unter „Einig“ steht, ist ein Vorschlag. Im Blatt wird daraus eine Entscheidung oder ein offener Punkt.
- Was unter „Aus dem breiten Workshop“ steht, ist ein Hinweis. Ins Blatt kommt es nur, wenn es auch unter „Einig“ steht.
- Was unter „Vorgemerkt“ steht, kommt nicht ins Blatt.
- Nichts aus dem Gedächtnis: Jede Angabe im Blatt steht auf dem Whiteboard, in `docs/idee.md`, im Regel-Register oder im gelesenen Code.

**Bei Widerspruch:** Das Regel-Register, `docs/use-cases/use-cases.md` und die Wahl der Person gehen vor dem Code. Jeder Widerspruch zwischen zwei Quellen wird ein offener Punkt; nichts still angleichen.

## 3. Abschnitt für Abschnitt

| Abschnitt im Blatt | kommt aus |
|---|---|
| Kopf: Wer, Ziel, Vorher, Nachher, Bei Fehler | Frage 1, Zeile des Use Case |
| Ablauf | Frage 1 |
| Fälle | Fragen 2 und 3 |
| Regeln | Frage 4, Regel-Register |
| Entscheidungen | was keine Quelle festlegt |
| Schritte, „Nutzt“ im Kopf | Frage 5, gelesener Code |
| Offene Punkte | Wahl „bleibt offen“, Widersprüche zwischen Quellen |

### Wer und Ziel

Unter „Wer“ steht, was die Zeile des Use Case unter „Wer?“ nennt; mehrere Gruppen trennst du mit Komma. Prüfe: Jede dieser Gruppen steht in `docs/idee.md`, das Ziel passt zur Zeile des Use Case, und die Zielebene stimmt (siehe „Festlegungen“ in `SKILL.md`). Sonst: Stopp, melden.

### Ablauf

3 bis 9 Schritte, mit den Nummern vom Whiteboard. Jeder Satz beginnt mit dem Akteur oder „Das System“. Der Akteur heißt im Ablauf und in den Fällen wie seine Gruppe. Stehen unter „Wer“ mehrere Gruppen, heißt er „Der Akteur“, und gemeint ist jede dieser Gruppen für sich.

Zu jedem Endpunkt gibt es im Ablauf einen Satz, der sagt, was der Akteur beim Erfolg erfährt, so wie es unter „Einig“ steht: was jetzt gilt, was als Nächstes geschieht, was er noch ändern kann.

Mehrere Gruppen unter „Wer“ heißt: Jede kann den ganzen Ablauf allein ausführen. Gilt etwas nur für eine von ihnen (ein Recht, eine Grenze), ist das eine Regel mit einem Fall, kein zweiter Ablauf. Handeln die Gruppen nacheinander, statt jede für sich: Stopp, melden („teilen“).

### Fälle

Pro Problem aus Frage 2 die Reaktion aus Frage 3, als ein Satz: „<Nr> · Falls …, dann antwortet das System mit <Statuscode>; <der Akteur> erfährt, …“. Was er erfährt, übernimmst du so genau, wie es unter „Einig“ steht: was los ist, woran es liegt, was er jetzt tun kann. Soll er den Grund nicht erfahren, z. B. damit niemand Konten erraten kann, steht auch das im Satz. Du legst den Inhalt fest, nicht den Wortlaut der Meldung. Die Nummer bleibt die vom Whiteboard (`2a`, `2b`). Ändert sich im Datenbestand etwas anderes als unter „Bei Fehler“, nenne es im selben Satz.

Die Statuscodes folgen den vorhandenen Endpunkten. Gibt es noch keine, gilt „Noch kein Muster“ aus `AGENTS.md`: eine Entscheidung mit Vorschlägen. Gleichen sich mindestens drei Fälle (z. B. Eingabeprüfungen), darfst du sie als Tabelle schreiben: `| Nr | Falls … | dann antwortet das System mit | der Akteur erfährt |`; die Nummern bleiben gleich.

### Regeln

Jede Regel aus Frage 4 schreibst du nach „Regeln schreiben“ (Abschnitt 4) und prüfst sie gegen das Regel-Register:

- Bekannte Regel: dieselbe ID, derselbe Satz, nicht umformulieren, weil nur wortgleiche Sätze per `grep` gefunden werden, wenn eine Regel ersetzt wird.
- Neue Regel: die nächste freie ID (höchste `BR-NNN` in `docs/use-cases/use-cases.md` plus 1, per `grep`), mit Herkunft:
  - `Idee`: Sie steht in `docs/idee.md`.
  - `Workshop`: Sie steht unter „Einig“; nenne die Rolle, von der sie kam, z. B. `Workshop (Fachexperte)`.
  - `Person`: Sie stammt aus einer Wahl der Person.
  - `Code`: Der vorhandene Code setzt sie um.
  - `Vorschlag`: Sie hat keine dieser Quellen, oder nur eine Rolle hat sie genannt.
- Widerspricht sie einer bestehenden Regel: nichts ersetzen, offener Punkt.
- Setzt der vorhandene Code eine Regel um, die keinen Kommentar `BR-NNN` hat: nicht still übernehmen, sondern als neue Regel mit Herkunft „Code“.
- Was setzt die Regel voraus (z. B. Anmeldung, Rollen, Besitzer)? Gibt es das schon im Code: in „Vorher“. Gibt es das noch nicht: Entscheidung.
- Wird die Regel durch die Zeit statt durch einen Aufruf ausgelöst (z. B. „am Monatsende …“, „wenn die Frist abläuft, benachrichtige …“): offener Punkt; keinen Endpunkt und keinen Zeitplan erfinden. Ein Zustand, der von der Zeit abhängt („gilt als inaktiv“), ist erlaubt; er wird in der Antwort sichtbar.

Verboten: eine bestehende Regel ändern oder ersetzen.

### Entscheidungen

Was du nicht aus dem Whiteboard, `docs/idee.md`, dem Register oder dem gelesenen Code ableiten kannst und was nach außen sichtbar ist (Ablauf, Fälle, Regeln, Statuscodes), wird eine Entscheidung mit 2 (höchstens 3) Vorschlägen und ihren Folgen. Das gilt auch, wenn sich eine Regel auf mehrere Arten durchsetzen lässt, die man von außen sieht (z. B. ablehnen, zurückstellen, jemanden benachrichtigen). Verboten: so etwas selbst entscheiden, weil die Person festlegt, was nach außen sichtbar ist.

- **Echte Wahl:** Die Vorschläge unterscheiden sich in dem, was man von außen sieht (Antwort, Statuscode, was gespeichert wird). Zwei Vorschläge mit denselben Folgen sind einer. Jeder Vorschlag lässt sich mit der Technologie aus „Projekt“ und dem vorhandenen Code bauen; braucht er etwas, das es noch nicht gibt, steht das unter „Was daraus folgt“.
- **Abhängige Stellen markieren:** Hängt eine Stelle im Blatt von einer Entscheidung ab (z. B. „Nachher“, der Statuscode eines Falls, Endpunkt oder Erfolg eines Schritts), steht dort nur die Markierung `[En]`, nie „A oder B“ und nie „gemäß En“.
- Jeder Vorschlag nennt in „Was gebaut würde“ für jede Markierung seiner Entscheidung den Wert, Stelle für Stelle: `[E1] S1 · Endpunkt: POST /api/login · [E1] S1 · Erfolg: 200`. Wer die Wahl einträgt, ersetzt damit jede Markierung, ohne etwas neu zu formulieren.
- Was ein Vorschlag sonst ändern würde und sich nicht als Markierung schreiben lässt (z. B. eine neue Regel, ein neuer Fall, ein weiterer Use Case), steht unter „Was daraus folgt“.

### Schritte

Teile die Umsetzung in Schritte; ein Schritt ist genau ein REST-Endpunkt (Methode und Pfad, benannt wie die vorhandenen Endpunkte). Geh von Frage 5 aus. Ordne die Schritte so, dass jeder nur auf früheren aufbaut. Ordne jedem Schritt seinen Erfolgs-Statuscode und seine Fälle zu.

Trage unter „Nutzt“ die vorhandenen Klassen und Methoden ein, die die Schritte benutzen, mit Pfad. Nur, was du selbst in den Dateien gelesen hast; gibt es nichts: „nichts“. Was der Entwickler im Workshop genannt hat, liest du nach, bevor du es einträgst. Fehlt etwas, das ein noch nicht gebauter Use Case liefern müsste: Stopp, melden.

## 4. Regeln schreiben

Eine Regel ist eine Vorgabe des Fachs. Sie gilt auch ohne die App. Was die App daraufhin tut (Statuscode, Datenänderung), steht im Fall, nie in der Regel.

**Was keine Regel ist:**

- Technische Vorgaben (z. B. „Passwörter werden verschlüsselt gespeichert“, „Antworten sind JSON“). Sie stehen im Abschnitt „Projekt“ von `AGENTS.md` oder kommen aus dem Code.
- Begriffe. Sie stehen unter „Begriffe“ in `docs/idee.md`. Fehlt dort ein Begriff, den das Blatt braucht: offener Punkt.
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
- Keine Technik: keine Statuscodes, Klassen, Endpunkte, Tabellennamen oder Variablen. Keine Fachwörter aus der Regel-Lehre.
- Nur Wörter aus „Begriffe“ in `docs/idee.md` oder der Alltagssprache.
- Schwellen mit „mehr als“, „mindestens“, „höchstens“ oder „weniger als“, nie mit „innerhalb von“, weil dabei offen bleibt, ob die Grenze selbst dazugehört.
- Berechnungen als Formel in Worten, z. B. „Gesamtpreis = Summe aller Positionen − Rabatt + Versandkosten.“ Einheit und Rundung nennen, wenn sie wichtig sind („gerundet auf ganze Cent“).
- Bereiche als kleine Tabelle, im Blatt direkt unter der Regel-Zeile, mit einer ID für die ganze Tabelle. Die Grenzen schließen lückenlos an („1–5, 6–10, mehr als 10“); keine Zahl gehört zu zwei Bereichen. Ebenso eine Entscheidungstabelle, wenn sich ein Auslöser nicht in einfache Regeln teilen lässt.
- „Warum“: ein Satz Alltagssprache. Findest du für das Warum keine Quelle, ist die Regel ein Vorschlag.

**Kann sich ändern:** Zahlen, Fristen, Grenzwerte und Prozentsätze meist ja. Wer etwas darf, was eindeutig ist und was zusammengehört meist nein. Im Zweifel ja. Bei „ja“ steht in der Regel-Zeile im Blatt „einstellbar“; der Bauer legt den Wert dann in die Einstellungen statt fest in den Code.

**Beispiel:**

```
- BR-007 · Nur der Besitzer darf ein Projekt löschen. · S1 · Fall 2a
- BR-012 · Wenn ein Projekt seit mehr als 90 Tagen nicht geändert wurde, dann gilt es als inaktiv. · einstellbar · S3 · –
```

## 5. Danach in `docs/use-cases/use-cases.md`

- Status des Use Case auf 📄
- Neue Regeln als Zeile ins Regel-Register: ID, Satz, Warum, Herkunft, Kann sich ändern (`ja` / `nein`). Hat die Regel eine Tabelle: in der Zeile „(Tabelle unten)“, die Tabelle selbst nach dem Register unter `### BR-NNN · <Kurzname>`. Im Blatt steht dieselbe Tabelle direkt unter der Regel-Zeile. „Ersetzt durch“ trägst du nur ein, wenn die Person es sagt.

## 6. Prüfen

Das Prüfskript läuft zuerst (siehe Schritt 6 in `SKILL.md`). Was es nicht prüft, prüfst du mit einem Befehl statt aus dem Gedächtnis (z. B. Pfade unter „Nutzt“ mit `ls`) oder mit Urteil:

- Unter „Wer“ stehen genau die Gruppen aus der Zeile des Use Case, und jede steht in `docs/idee.md`; Ziel ist ein Satz; Nachher und Bei Fehler sind ausgefüllt.
- Bei mehreren Gruppen unter „Wer“ beginnt kein Satz im Ablauf mit dem Namen nur einer Gruppe.
- Ziel, Ablauf, Fälle und Regeln nennen keine Klassen, Tabellen oder Methoden.
- Jeder Fall nennt einen Statuscode und was der Akteur erfährt, und er steht bei genau einem Schritt.
- Zu jedem Endpunkt steht im Ablauf, was der Akteur beim Erfolg erfährt.
- Kein Satz verlangt etwas, das nur eine Oberfläche erfüllen kann.
- Jeder Schritt ist genau ein Endpunkt mit Erfolgs-Statuscode.
- Jede Regel ist im Blatt sichtbar: in einem Fall, einem Satz im Ablauf oder in „Nachher“.
- Jede Regel ist eine Aussage, ohne Technik; ein Entwickler versteht sie beim ersten Lesen.
- Bei jedem Bereich schließen die Grenzen lückenlos an; keine Zahl gehört zu zwei Bereichen.
- Jedes Problem aus Frage 2 steht im Blatt als Fall oder als offener Punkt.
- Jede Wahl der Person vom Whiteboard steht im Blatt an ihrer Stelle, oder als offener Punkt, wenn sie „bleibt offen“ sagt. Prüfe es durch Nachlesen des Whiteboards.
- Außerhalb von „Entscheidungen“ steht kein „A oder B“ für offene Entscheidungen, nur Markierungen `[En]`.
- Keine erfundenen Klassen oder Pfade; jeder Eintrag unter „Nutzt“ wurde im Code gelesen.
- Fehlt dir ein Wert: offener Punkt, kein Platzhalter.
