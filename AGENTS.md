# Projektanweisungen

## Projekt

<!-- Einmal beim Projektstart ausfüllen. Nur das, was sich aus dem Code nicht sicher ablesen lässt. -->

- **Was:** Beteiligt — REST-API für die digitale Beteiligung von Fachstellen im Bauantragsverfahren. Details in `docs/idee.md`.
- **Technologie:** PHP 8.4, Laravel 13 (reine JSON-API, keine Views), MySQL 8.4, Authentifizierung über Laravel Sanctum mit Bearer-Token, Tests mit Pest (Tests laufen gegen SQLite im Speicher, nicht gegen MySQL).
- **Lokale Umgebung:** `docker compose up -d` im Projektordner startet `api` (http://localhost:8000/api) und `mysql` (localhost:3306, Datenbank `beteiligt`). Schreibende Datenbank-Befehle laufen im Container: `docker compose exec api php artisan <befehl>`.
- **Backend-Ordner:** `api/` — die Befehle unten von dort aus ausführen (Host-PHP genügt, Docker ist dafür nicht nötig). Endpunkte stehen in `api/routes/api.php` (Präfix `/api`).
- **Tests eines Use Case:** `php artisan test tests/Feature/UcNN` · Ordner: `api/tests/Feature/UcNN/` (z. B. `Uc01`), eine Testdatei pro Schritt (`S1Test.php`, `S2Test.php`, …)
- **Ganze Test-Suite:** `php artisan test`
- **Linter / Formatierer:** prüfen mit `vendor/bin/pint --test`, formatieren mit `vendor/bin/pint`
- **Datenbank neu aufsetzen:** `docker compose exec api php artisan migrate:fresh` (im Projektordner)

### Vorgaben für alle Use Cases

<!-- Was das System in jedem Use Case tut und was keine Regel des Fachs ist. Eine Zeile je Vorgabe, mit ihren Ausnahmen und dem Use Case, aus dem sie kommt.
Beispiel: - Ohne gültige Anmeldung antwortet jeder Endpunkt mit 401, außer dem Anmelden. (UC-01)
Neue Zeilen trägt der Analyst ein, wenn er ein Blatt schreibt. Spätere Blätter wiederholen sie nicht. -->

### Gelernt

<!-- Technisches, das sich beim Bauen gezeigt hat und für die nächsten Use Cases gilt. Die Person trägt es nach einer Abnahme ein, ein Satz je Zeile, mit dem Use Case in Klammern.
Beispiel: „Für Anmeldung und Sperren zuerst nehmen, was das Framework mitbringt. (UC-01)“ -->

## Vor jeder Arbeit

- **Arbeit an den Anforderungen oder an einem Use Case:** es gilt der Abschnitt „Workflow“ unten. Die Skills `workshop`, `blatt`, `bauen` und `pruefen` werden nur ausgeführt, wenn die Person sie ausdrücklich aufruft.
- **Code schreiben oder prüfen:** Muster (Benennung, Ordner, Antwortform, Statuscodes, Berechtigungen) aus dem vorhandenen Code übernehmen, wie unter „Woher Muster kommen“ beschrieben.

## Immer

- Nicht raten. Was weder im Blatt, in dieser Datei noch im gelesenen Code steht, als offenen Punkt melden und stoppen.
- Felder mit „(Person)“ nie selbst ausfüllen.
- Nicht committen. Keine Hinweise auf Werkzeuge oder Modelle in Dateien, Kommentaren, Tests oder Commit-Vorschlägen.
- Wer Code, Tests oder Blätter geschrieben hat, ist unbekannt und unerheblich; Maßstab ist allein das Blatt.

## Workflow

Gilt für die Workshops und für alle Skills. Was für die Workshops gilt, steht unter „Die Workshops“. „Status“, „Grundregeln“ 1 bis 3, 6 und 7 und „Woher Muster kommen“ betreffen das Schreiben des Blatts, `bauen` und `pruefen`.

### Idee

Ein Projekt wird nicht vorab komplett spezifiziert. Es gibt eine Datei mit der Liste aller Use Cases (`docs/use-cases/use-cases.md`). Pro Use Case entsteht erst dann ein Blatt, wenn er gebaut wird, und gebaut wird er Schritt für Schritt (ein Schritt ist genau ein REST-Endpunkt). Nach jedem Workshop und nach jedem Skill-Aufruf wird gestoppt; die Person entscheidet, was als Nächstes passiert.

Dafür gibt es zwei Arten von Workshop. Der breite Workshop am Anfang klärt nur, welche Aufgaben die Benutzergruppen haben, in welcher Reihenfolge sie gebaut werden und was nicht dazugehört; daraus entsteht die Liste. Vor jedem Use Case klärt ein kleiner Workshop genau diesen einen Use Case; daraus entsteht sein Blatt.

Der Ablauf gilt für ein Backend mit REST-API. Eine Oberfläche gehört nicht dazu; der Akteur eines Use Case nutzt die API über einen beliebigen Client.

### Rollen

| Rolle | Wer | Aufgabe |
|---|---|---|
| Person | der Mensch | schreibt oder prüft `docs/idee.md` und die Wissens-Dateien, startet die Workshops, entscheidet, was auf dem Whiteboard als Widerspruch oder als offen steht, und ändert, was die Rollen entschieden haben, wenn es ihr nicht passt, bestätigt die Use-Case-Liste, wählt bei Entscheidungen, liest Code und Funde, ruft die Skills auf, nimmt ab, committet |
| Analyst | wer einen Workshop leitet | stellt den anderen Rollen im Workshop Fragen, hält ihre Antworten auf dem Whiteboard fest und zeigt, worin sie einig sind, wo sie sich widersprechen und was offen bleibt; schreibt danach aus dem, was die Person entschieden hat, die Use-Case-Liste oder das Blatt |
| Product Owner, Vertreter der Benutzer, UX Designer, Fachexperte, Data Analyst, Entwickler | die Teammitglieder im Workshop | antworten dem Analysten aus ihrer Rolle und lesen das Whiteboard; jede Rolle ist in einer Datei unter `docs/rollen/` beschrieben |
| Bauer | wer `bauen` ausführt | setzt einen Schritt um oder behebt Funde |
| Prüfer | wer `pruefen` ausführt | sieht das neue Blatt vor dem Bauen einmal durch; prüft den Code gegen das Blatt, schreibt und führt Tests aus, meldet Funde |

Wer welche Rolle hat, ist unbekannt und unerheblich. Beurteile Arbeit nur gegen das Blatt, nie danach, wer sie gemacht hat. Schreibe in keine Datei, welches Werkzeug oder Modell du bist, auch nicht in Kommentare, Tests oder Commit-Vorschläge.

### Dateien

| Datei | Inhalt |
|---|---|
| `docs/idee.md` | der Ausgangspunkt: Idee, Anlass, Benutzergruppen, Regeln im Fach, Begriffe, was feststeht |
| `docs/rollen/` | die sieben Rollen im Workshop, eine Datei pro Rolle |
| `docs/rollen/wissen-bauaufsicht.md`, `wissen-fachstelle.md`, `wissen-entwurfsverfasser.md`, `wissen-administration.md` | der Alltag einer Benutzergruppe, eine Datei pro Gruppe; nur der Vertreter dieser Gruppe liest sie. `wissen-vertreter-der-benutzer.md` ist die leere Vorlage dafür |
| `docs/whiteboard/whiteboard.md` | das Haupt-Whiteboard, das Whiteboard des breiten Workshops: die Fragen, die Antworten der Rollen, worin sie einig sind, wo sie sich widersprechen, was offen bleibt |
| `docs/whiteboard/ucNN-<slug>.md` | das Whiteboard des kleinen Workshops zu einem Use Case, in derselben Form; es heißt wie das Blatt dieses Use Case |
| `docs/use-cases/use-cases.md` | Use-Case-Liste mit den Rollen, von denen jeder Use Case kam, mit Code und Status; Aufgaben ohne Use Case; Regel-Register; Daten: jedes Ding, mit dem das Produkt arbeitet, einmal beschrieben |
| `AGENTS.md`, Abschnitt „Projekt“ | Technologie, Backend-Ordner, Test- und Lint-Befehle; Vorgaben für alle Use Cases; was beim Bauen gelernt wurde |
| `docs/use-cases/ucNN-<slug>.md` | das Blatt eines Use Case (Anforderung, Schritte, Entscheidungen) |
| `docs/use-cases/ucNN-<slug>-sN-pruefung.md` | das Prüfprotokoll eines Schritts (Runden, Tests, Funde) |
| `.claude/skills/blatt/assets/blatt.md` | Vorlage für ein Blatt; sie gehört zum Skill `blatt` |
| `docs/pruefung.md` | Vorlage für ein Prüfprotokoll |

### Die Workshops

Einen Workshop leitet der Analyst. Product Owner, Vertreter der Benutzer, UX Designer, Fachexperte, Data Analyst und Entwickler sind die Teammitglieder. Den Vertreter der Benutzer gibt es je Benutzergruppe einmal: im breiten Workshop für jede Gruppe mit einer Wissens-Datei oder nur für die Gruppen, die die Person im Aufruf nennt; im kleinen Workshop für jede Gruppe, die beim Use Case unter „Wer?“ steht.

| | Breiter Workshop | Kleiner Workshop |
|---|---|---|
| Aufruf | Skill `workshop` | Skill `blatt UC-NN` |
| Wann | einmal am Anfang; wieder, wenn später Aufgaben dazukommen | vor jedem Use Case, der als Nächstes gebaut wird |
| Worum es geht | welche Aufgaben jede Benutzergruppe hat, in welcher Reihenfolge sie gebaut werden und was nicht dazugehört | genau ein Use Case: sein Ablauf, die anderen Wege zum Ziel, seine Fälle, seine Regeln und was das Blatt sonst braucht |
| Wie genau | nur so genau, dass die Reihenfolge feststeht; Einzelheiten gehören in den kleinen Workshop | so genau, dass danach gebaut werden kann |
| Ergebnis | die Liste in `docs/use-cases/use-cases.md` | das Blatt des Use Case |

Für beide gilt:

- **Was jede Rolle liest:** zuerst ihre Datei unter `docs/rollen/`, danach `docs/idee.md`. Jeder Vertreter der Benutzer liest zusätzlich die Wissens-Datei seiner Benutzergruppe; die anderen Rollen und die Vertreter der anderen Gruppen lesen sie nicht. Im kleinen Workshop lesen alle dazu in `docs/use-cases/use-cases.md` die Zeile des Use Case, die Tabelle „Aufgaben ohne Use Case“, das Regel-Register und die Daten, dazu in `AGENTS.md` die „Vorgaben für alle Use Cases“. Was dort entschieden ist, macht keine Rolle neu auf.
- **Die Whiteboards:** Jeder Workshop hat sein eigenes Whiteboard im Ordner `docs/whiteboard/`. Das Haupt-Whiteboard `whiteboard.md` gehört dem breiten Workshop. Der kleine Workshop zu einem Use Case schreibt in `ucNN-<slug>.md`; die Datei heißt wie das Blatt dieses Use Case. Nur der Analyst schreibt und ändert die Whiteboards. Die Teammitglieder lesen das Whiteboard ihres Workshops und schreiben keine Datei. Ein neuer Workshop beginnt erst, wenn aus dem Whiteboard des vorigen die Liste oder das Blatt entstanden ist. Läuft ein Workshop noch einmal, beginnt der Analyst nur dessen Whiteboard neu; die anderen bleiben, wie sie sind. Was auf einem Whiteboard für einen anderen Use Case vorgemerkt ist, übernimmt der Analyst in dessen Whiteboard, wenn sein kleiner Workshop beginnt. Beginnt er ein Whiteboard neu, nimmt er das Vorgemerkte mit.
- **Die Fragen:** Der Analyst schreibt zuerst seine Fragen auf das Whiteboard, höchstens fünf. Im breiten Workshop stellt er jede Frage jedem Teammitglied einzeln; im kleinen Workshop nur den Rollen, die im Skill `blatt` bei dieser Frage stehen. Er hält die Antworten fest und zeigt, worin die Rollen einig sind, wo sie sich widersprechen und was offen bleibt. Im breiten Workshop liest danach jede gefragte Rolle das Whiteboard und sagt ihm, was sie anders sieht; im kleinen fragt er nur dort noch einmal nach, wo es nach dem Skill `blatt` nötig ist. Am Ende des kleinen Workshops liest jedes Teammitglied einmal alles und nennt, was falsch ist oder fehlt.
- **Wer entscheidet:** Bleibt nach zwei Runden ein Widerspruch, gilt die erste Zeile der Tabelle, die zutrifft. Was nicht die Person entscheidet, steht mit Entscheidung, Rolle und Grund unter „Von den Rollen entschieden“ auf dem Whiteboard. Es gilt, solange die Person nichts anderes darunter schreibt.

  | Worum es geht | Wer entscheidet |
  |---|---|
  | Ziel, Umfang, Vorschriften, ein möglicher Schaden (jemand kann fremde Daten sehen oder ändern, oder Daten gehen verloren) | die Person |
  | eine technische Einzelheit, die kein Benutzer braucht | der Standard des Frameworks gilt (Grundregel 7) |
  | nur eine Benutzergruppe ist betroffen | der Vertreter dieser Gruppe |
  | zwei Benutzergruppen widersprechen sich | die Gruppe, die nach `docs/idee.md` vorgeht; steht dort keine, die Person |
  | übrige Fragen zum Produkt | der Product Owner |

  Ist unklar, welche Zeile zutrifft, entscheidet die Person.
- **Das Ende:** Zu jeder Frage gibt es höchstens zwei Runden. Was danach die Person entscheiden muss, steht als „Widerspruch, entscheidet die Person“ auf dem Whiteboard. Kann keine Rolle eine Frage beantworten, steht sie als „Offen, klärt die Person“ dort; niemand rät. Der Workshop endet, wenn jede Frage dran war, der kleine erst, wenn danach jedes Teammitglied einmal alles gelesen hat.

Was auf dem Whiteboard steht, gilt erst, wenn die Person es bestätigt. Die Liste und das Blatt schreibt der Analyst erst, wenn die Person es sagt.

### Vor dem Loop

```
docs/idee.md, Wissens-Dateien (Person) → breiter Workshop → docs/whiteboard/whiteboard.md, Stopp → Person entscheidet Widersprüche und Offenes
Analyst schreibt die Liste             → docs/use-cases/use-cases.md, Stopp → Person prüft Liste und Reihenfolge
```

Kommen später Aufgaben dazu, läuft der breite Workshop wieder, und der Analyst ergänzt danach die Liste.

### Der Loop

```
kleiner Workshop UC-NN     → docs/whiteboard/ucNN-<slug>.md, Stopp → Person entscheidet Widersprüche und Offenes
Analyst schreibt das Blatt → Blatt, Stopp             → Person liest es
pruefen UC-NN   → Durchsicht: offene Punkte, Stopp → Person füllt alle „Wahl (Person)“
  etwas übernommen → Analyst ändert das Blatt, Stopp
Person          → Status: Entschieden
bauen UC-NN     → ein Schritt gebaut, Stopp → Person liest den Code
  braucht etwas Eigenes ohne Grund im Blatt → nicht gebaut, offener Punkt mit zwei Wegen, Stopp → Person wählt → bauen
pruefen UC-NN   → Tests + Funde, Stopp      → Person liest die Funde
  ROT   → wieder bauen (Runde 2, 3) → wieder pruefen
  GRÜN  → nächster Schritt mit bauen
alle Schritte GRÜN → Person nimmt ab → fertig → Person hält fest, was gelernt wurde → nächster kleiner Workshop

Regel ersetzt → Analyst ersetzt die Regel → betroffene Schritte offen → bauen → pruefen
Gruppe sagt später etwas anderes → kleiner Workshop zu diesem Use Case → Analyst schreibt die Abweichungen ins Blatt
                                 → Person wählt je Abweichung → Analyst ändert das Blatt
                                 → betroffene Schritte offen → bauen → pruefen
```

### Status

**Kopf des Blatts:** `Blatt` → `Entschieden` → `In Arbeit (k/n)` → `Abnahme` → `fertig`

- `Blatt`: Der Prüfer sieht das Blatt einmal durch und schreibt, was unklar, widersprüchlich oder zu streng ist, als offene Punkte. Im Kopf steht danach unter „Durchsicht“ `erledigt`. Will die Person keine Durchsicht, schreibt sie dort `entfällt`.
- `Entschieden`: setzt die Person, wenn alle Wahl-Felder gefüllt sind.
- `In Arbeit (k/n)`: k Schritte von n sind GRÜN.
- `Abnahme`: alle Schritte GRÜN; die Person ruft die Endpunkte selbst auf und spielt durch, was im Blatt unter „Woran es die Benutzer merken“ steht, dazu den normalen Ablauf, die anderen Wege und einige Fälle.
- `fertig`: setzt die Person nach der Abnahme, zusammen mit ✅ in `docs/use-cases/use-cases.md`.

**Nach der Abnahme** beantwortet die Person eine Frage: Was haben wir gelernt, das für die nächsten Use Cases gilt? Fachliches trägt sie in `docs/idee.md` unter „Was feststeht“ ein, das alle Rollen im Workshop lesen. Technisches trägt sie oben unter „Gelernt“ ein, das Entwickler, Bauer und Prüfer lesen. Gibt es nichts, schreibt sie nichts.

**Spalte „Status“ eines Schritts:** `offen` → `gebaut` → `ROT (Runde r/3)` | `GRÜN` | `Eskalation`

**Regel ersetzt:** Der Analyst setzt in jedem Blatt mit der alten Regel die Schritte dieser Regel zurück auf `offen` und den Kopf-Status auf `In Arbeit (k/n)`, auch aus `Abnahme` oder `fertig` (in `use-cases.md` dann 📄 statt ✅). In der Prüfungsdatei beginnt danach ein Abschnitt „Neu wegen BR-NNN“, und die Runden zählen wieder ab 1.

**Blatt geändert:** Nach einem kleinen Workshop zu einem Use Case, der schon ein Blatt hat, vergleicht der Analyst das Blatt mit dem Whiteboard und schreibt jede Abweichung als offenen Punkt mit leerer Wahl; sonst ändert er nichts. Hat die Person gewählt, ändert er genau die genannten Stellen, vermerkt sie unter dem Punkt („Eingearbeitet“) und setzt die betroffenen Schritte und den Kopf-Status zurück wie bei einer ersetzten Regel. In der Prüfungsdatei beginnt danach ein Abschnitt „Neu wegen O<n>“.

### Wer darf was schreiben

| Rolle | darf schreiben | darf nicht schreiben |
|---|---|---|
| Analyst | die Whiteboards unter `docs/whiteboard/`; nach dem breiten Workshop in `use-cases.md` die Überschrift, neue Zeilen in der Liste „Use Cases“, die Spalte „Aus“ in Zeilen mit 💡, die Tabelle „Aufgaben ohne Use Case“ und, nur auf Anweisung der Person, andere Änderungen an Zeilen mit 💡; nach dem kleinen Workshop das neue Blatt, in `use-cases.md` den Status dieses Use Case und neue Zeilen im Regel-Register, „Ersetzt durch“ nur auf Anweisung der Person, im Abschnitt „Daten“ neue Dinge und neue Angaben, Bestehendes nur nach einer Wahl der Person, nach einer Wahl der Person auch eine neue Zeile mit 💡 in der Liste oder unter „Aufgaben ohne Use Case“, in `AGENTS.md` neue Zeilen unter „Vorgaben für alle Use Cases“, bestehende Zeilen nur nach einer Wahl der Person; bei einer Ersetzung in bestehenden Blättern nur Regel-Zeile, Schritt-Status `offen`, Kopf-Status, neue Zeilen unter „Offene Punkte“; beim Vergleichen eines bestehenden Blatts nur neue Zeilen unter „Offene Punkte“; beim Ändern danach, auch nach der Durchsicht, nur die Stellen, die ein Punkt mit Wahl der Person nennt, dazu „Eingearbeitet“, Schritt-Status `offen` und Kopf-Status | Code, Tests, Prüfung; `docs/idee.md`, die Wissens-Dateien und die Dateien unter `docs/rollen/`; in `use-cases.md` die Spalte „Code“ |
| Product Owner, Vertreter der Benutzer, UX Designer, Fachexperte, Data Analyst, Entwickler | – | jede Datei |
| Bauer | Anwendungscode; im Blatt nur Kopf-Status, Schritt-Status `gebaut`, neue Zeilen unter „Offene Punkte“; in `use-cases.md` nur die Spalte „Code“ seines Use Case; in der Prüfung nur die Felder „Behoben“ | Tests, Anforderungen im Blatt, „Bestätigt“ |
| Prüfer | Tests; die Prüfungsdatei des Schritts außer „Behoben“; im Blatt nur Schritt-Status, Kopf-Status, „Durchsicht“ im Kopf, neue Zeilen unter „Offene Punkte“ | Anwendungscode, Anforderungen im Blatt, „Behoben“ |
| Person | alle Felder „Wahl (Person)“ (dabei die Zeilen nicht gewählter Vorschläge löschen und die Markierungen `[En]` ersetzen), „Durchlauf (Person)“, Kopf-Status `Entschieden` und `fertig`, „Durchsicht“ `entfällt`, ✅ in `use-cases.md`; `docs/idee.md` und die Wissens-Dateien; „Gelernt“ in `AGENTS.md`; jede Änderung an Zeilen und Reihenfolge der Use-Case-Liste | – |

Felder mit „(Person)“ füllt nie ein Agent. Sagt die Person im Gespräch ihre Wahl, trägst du sie wortgleich ein. Wer eine Wahl einträgt, löscht in derselben Entscheidung die Zeilen der nicht gewählten Vorschläge und ersetzt im ganzen Blatt jede Markierung `[En]` dieser Entscheidung durch den Wert, den der gewählte Vorschlag für diese Stelle nennt; sonst ändert er am Blatt nichts. Sagt die Person im Gespräch, was sie gelernt hat, trägst du es ebenso wortgleich an der Stelle ein, die unter „Nach der Abnahme“ steht.

### Grundregeln

1. **Nicht raten.** Was du brauchst und weder im Blatt, im Abschnitt „Projekt“ von `AGENTS.md`, unter „Daten“ in `docs/use-cases/use-cases.md` noch im gelesenen Code steht, schreibst du als offenen Punkt auf und stoppst. Erfinde keine Klassen, Pfade, Felder oder Regeln.
2. **Gezielt lesen.** Kontext kommt aus: dem Blatt, dem Abschnitt „Projekt“ von `AGENTS.md`, den Dateien unter „Nutzt“ im Kopf des Blatts (beim Schreiben des Blatts: der Spalte „Code“ in `docs/use-cases/use-cases.md`, dazu `docs/idee.md` und dem Whiteboard dieses Use Case unter `docs/whiteboard/`), den Pfaden der schon gebauten Schritte, dem Abschnitt „Daten“ in `docs/use-cases/use-cases.md`, und den Mustern nach „Woher Muster kommen“. Den Rest des Repos liest du nur, wenn diese Quellen auf ihn verweisen.
3. **Ein Aufruf, eine Aufgabe.** Der kleine Workshop behandelt genau einen Use Case. `bauen` baut genau einen Schritt oder behebt die Funde genau eines Schritts. `pruefen` sieht genau ein Blatt durch oder prüft genau einen Schritt.
4. **Stopp am Ende.** Jeder Workshop und jeder Skill endet mit einer kurzen Meldung an die Person und macht nichts weiter.
5. **Kein Commit.** Agenten committen nicht. Commit-Nachrichten enthalten keinen Hinweis auf Werkzeuge oder Modelle.
6. **Regeln im Code wiederfinden.** An der Stelle, an der eine Regel geprüft wird, steht ein einzeiliger Kommentar mit ihrer ID und ihrem Satz. Code mit einem solchen Kommentar änderst du nur, nachdem du ihre Zeile im Regel-Register von `docs/use-cases/use-cases.md` gelesen hast; widerspricht die Änderung der Regel, ist das ein offener Punkt.
7. **Standard zuerst.** Standard ist, was das Framework aus dem Abschnitt „Projekt“ mit seinen eigenen Mitteln und Einstellungen tut. Was man in diesem Framework für jeden Endpunkt schreibt (z. B. Route, Controller, Eingabeprüfung, Modell, Migration, Einstellung), gehört dazu. Etwas Eigenes ist ein Bauteil, das den Standard ersetzt oder erweitert, z. B. ein eigener Zähler oder eine eigene Prüfung bei jedem Aufruf. Es entsteht nur mit einem Grund: einer Regel des Fachs, einer Vorgabe für alle Use Cases, einer Wahl der Person oder „mehr, weil“ in der Zeile des Falls oder im Ablauf.

### Woher Muster kommen

Benennung von Endpunkten, Ordner, Antwortform, Statuscodes, Fehlerform, Berechtigungen und Transaktionen werden nicht in einer eigenen Datei festgelegt, sondern aus dem Code übernommen. Reihenfolge:

1. **Abschnitt „Projekt“ oben:** Technologie, Backend-Ordner, Befehle, Vorgaben für alle Use Cases, Gelerntes. Das gilt immer.
2. **Genutzter Code:** die Dateien unter „Nutzt“ im Kopf des Blatts.
3. **Ähnlicher Code im Backend-Ordner:** Verschaffe dir einen Überblick über die Ordnerstruktur und lies ein bis zwei vorhandene Endpunkte, die dem aktuellen Schritt am ähnlichsten sind. Übernimm ihre Muster.
4. **Noch kein Muster** (z. B. beim ersten Use Case): Der Analyst legt das Muster im Blatt fest. Was das Verhalten nach außen bestimmt (Antwortform, Statuscodes, Benennung der Pfade), wird eine Entscheidung mit „Wahl (Person)“; reine Interna stehen nicht im Blatt; der Bauer legt sie fest und nennt sie in seiner Meldung. Der so gebaute Code ist danach das Muster für alle weiteren Use Cases.

Widersprechen sich zwei vorhandene Muster, nimm keines eigenmächtig: offener Punkt. Widerspricht das Blatt dem vorhandenen Code, gilt das Blatt.

### Nummern und Namen

- **Fälle:** `<Schritt im normalen Ablauf><Buchstabe>`, z. B. `3a` = erstes Problem bei Schritt 3, `3b` = zweites. Andere Wege zum Ziel bekommen Nummern derselben Reihe; jede kommt im Blatt nur einmal vor.
- **Regeln:** `BR-NNN`, fortlaufend über das ganze Projekt, vergeben im Regel-Register von `use-cases.md`.
- **Schritte:** `S1`, `S2`, … pro Blatt.
- **Entscheidungen:** `E1`, `E2`, … pro Blatt.
- **Offene Punkte:** `O1`, `O2`, … pro Blatt.
- **Funde:** `P1`, `P2`, … pro Prüfungsdatei (also pro Schritt), fortlaufend über alle Runden.
- **Testnamen:** `<Schritt> / <BR-NNN> / <Fall>: <Beschreibung>`; was fehlt, entfällt (z. B. `S2 / 3a: …` ohne Regel, `S1 / BR-009: …` beim Erfolgsfall). Ein Test zu einer Vorgabe für alle Use Cases heißt `S1 / Vorgabe: …`. Ein Test zu einem anderen Weg heißt wie einer zu einem Fall. Der Erfolg, jeder andere Weg und jeder Fall eines Schritts sind je genau ein Test; stehen im Kopf des Blatts unter „Wer“ mehrere Gruppen, gibt es für den Erfolg einen Test pro Gruppe, und die Beschreibung nennt die Gruppe; dazu pro Grenze einer Bereichstabelle ein Test, z. B. `S1 / BR-006 / Grenze 3/4: …`.
