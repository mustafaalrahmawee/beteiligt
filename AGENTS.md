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

## Vor jeder Arbeit

- **Arbeit an einem Use Case:** es gilt der Abschnitt „Workflow“ unten. Die drei Skills `blatt`, `bauen`, `pruefen` werden nur ausgeführt, wenn die Person sie ausdrücklich aufruft.
- **Code schreiben oder prüfen:** Muster (Benennung, Ordner, Antwortform, Statuscodes, Berechtigungen) aus dem vorhandenen Code übernehmen, wie unter „Woher Muster kommen“ beschrieben.

## Immer

- Nicht raten. Was weder im Blatt, in dieser Datei noch im gelesenen Code steht, als offenen Punkt melden und stoppen.
- Felder mit „(Person)“ nie selbst ausfüllen.
- Nicht committen. Keine Hinweise auf Werkzeuge oder Modelle in Dateien, Kommentaren, Tests oder Commit-Vorschlägen.
- Wer Code, Tests oder Blätter geschrieben hat, ist unbekannt und unerheblich; Maßstab ist allein das Blatt.

## Workflow

Gilt für die Skills `blatt`, `bauen` und `pruefen`.

### Idee

Ein Projekt wird nicht vorab komplett spezifiziert. Es gibt eine Ideen-Datei mit der Liste aller Use Cases. Pro Use Case entsteht erst dann ein Blatt, wenn er gebaut wird, und gebaut wird er Schritt für Schritt (ein Schritt ist genau ein REST-Endpunkt). Nach jedem Skill-Aufruf wird gestoppt; die Person entscheidet, was als Nächstes passiert.

Der Ablauf gilt für ein Backend mit REST-API. Eine Oberfläche gehört nicht dazu; der Akteur eines Use Case nutzt die API über einen beliebigen Client.

### Rollen

| Rolle | Wer | Aufgabe |
|---|---|---|
| Person | der Mensch | wählt bei Entscheidungen, liest Code und Funde, ruft die Skills auf, nimmt ab, committet |
| Schreiber | wer `blatt` ausführt | schreibt das Use-Case-Blatt |
| Bauer | wer `bauen` ausführt | setzt einen Schritt um oder behebt Funde |
| Prüfer | wer `pruefen` ausführt | prüft den Code gegen das Blatt, schreibt und führt Tests aus, meldet Funde |

Wer welche Rolle hat, ist unbekannt und unerheblich. Beurteile Arbeit nur gegen das Blatt, nie danach, wer sie gemacht hat. Schreibe in keine Datei, welches Werkzeug oder Modell du bist, auch nicht in Kommentare, Tests oder Commit-Vorschläge.

### Dateien

| Datei | Inhalt |
|---|---|
| `docs/idee.md` | Pitch, Akteure, Use-Case-Liste mit Status, Regel-Register, Glossar |
| `AGENTS.md`, Abschnitt „Projekt“ | Technologie, Backend-Ordner, Test- und Lint-Befehle |
| `docs/blaetter/ucNN-<slug>.md` | das Blatt eines Use Case (Anforderung, Schritte, Entscheidungen) |
| `docs/blaetter/ucNN-<slug>-pruefung.md` | das Prüfprotokoll eines Use Case (Runden, Tests, Funde) |
| `docs/blatt.md`, `docs/pruefung.md` | Vorlagen für Blatt und Prüfprotokoll |

### Der Loop

```
blatt UC-NN     → Blatt, Stopp            → Person füllt alle „Wahl (Person)“ → Status: Entschieden
bauen UC-NN     → ein Schritt gebaut, Stopp → Person liest den Code
pruefen UC-NN   → Tests + Funde, Stopp      → Person liest die Funde
  ROT   → wieder bauen (Runde 2, 3) → wieder pruefen
  GRÜN  → nächster Schritt mit bauen
alle Schritte GRÜN → Person nimmt ab → fertig
```

### Status

**Kopf des Blatts:** `Blatt` → `Entschieden` → `In Arbeit (k/n)` → `Abnahme` → `fertig`

- `Entschieden`: setzt die Person, wenn alle Wahl-Felder gefüllt sind.
- `In Arbeit (k/n)`: k Schritte von n sind GRÜN.
- `Abnahme`: alle Schritte GRÜN; die Person ruft die Endpunkte selbst auf und spielt den normalen Ablauf und einige Fälle durch.
- `fertig`: setzt die Person nach der Abnahme, zusammen mit ✅ in `docs/idee.md`.

**Spalte „Status“ eines Schritts:** `offen` → `gebaut` → `ROT (Runde r/3)` | `GRÜN` | `Eskalation`

### Wer darf was schreiben

| Rolle | darf schreiben | darf nicht schreiben |
|---|---|---|
| Schreiber | neues Blatt; in `idee.md` den Status dieses Use Case und neue Zeilen im Regel-Register | Code, Tests, Prüfung |
| Bauer | Anwendungscode; im Blatt nur Kopf-Status, Kopf-Code, „Geprüft in“, Schritt-Status `gebaut`, neue Zeilen unter „Offene Punkte“; in der Prüfung nur die Felder „Behoben“ | Tests, Anforderungen im Blatt, „Bestätigt“ |
| Prüfer | Tests; die Prüfungsdatei außer „Behoben“; im Blatt nur Schritt-Status, Kopf-Status, neue Zeilen unter „Offene Punkte“ | Anwendungscode, Anforderungen im Blatt, „Behoben“ |
| Person | alle Felder „Wahl (Person)“, „Durchlauf (Person)“, Kopf-Status `Entschieden` und `fertig`, ✅ in `idee.md` | – |

Felder mit „(Person)“ füllt nie ein Agent. Sagt die Person im Gespräch ihre Wahl, trägst du sie wortgleich ein.

### Grundregeln

1. **Nicht raten.** Was du brauchst und weder im Blatt, im Abschnitt „Projekt“ von `AGENTS.md` noch im gelesenen Code steht, schreibst du als offenen Punkt auf und stoppst. Erfinde keine Klassen, Pfade, Felder oder Regeln.
2. **Gezielt lesen.** Kontext kommt aus: dem Blatt, dem Abschnitt „Projekt“ von `AGENTS.md`, den Blättern unter „Baut auf“ und den Pfaden in deren Zeile „Code“, den Pfaden der schon gebauten Schritte, und den Mustern nach „Woher Muster kommen“. Den Rest des Repos liest du nur, wenn diese Quellen auf ihn verweisen.
3. **Ein Aufruf, eine Aufgabe.** `bauen` baut genau einen Schritt oder behebt die Funde genau eines Schritts. `pruefen` prüft genau einen Schritt.
4. **Stopp am Ende.** Jeder Skill endet mit einer kurzen Meldung an die Person und macht nichts weiter.
5. **Kein Commit.** Agenten committen nicht. Commit-Nachrichten enthalten keinen Hinweis auf Werkzeuge oder Modelle.
6. **Regeln im Code wiederfinden.** An der Stelle, an der eine Regel geprüft wird, steht ein einzeiliger Kommentar mit ihrer ID und ihrem Satz. Code mit einem solchen Kommentar änderst du nur, nachdem du die Regelkarte im Blatt gelesen hast; widerspricht die Änderung der Regel, ist das ein offener Punkt.

### Woher Muster kommen

Benennung von Endpunkten, Ordner, Antwortform, Statuscodes, Fehlerform, Berechtigungen und Transaktionen werden nicht in einer eigenen Datei festgelegt, sondern aus dem Code übernommen. Reihenfolge:

1. **Abschnitt „Projekt“ oben:** Technologie, Backend-Ordner, Befehle. Das gilt immer.
2. **Code der Vorgänger:** die Pfade unter „Code“ in den Blättern aus „Baut auf“.
3. **Ähnlicher Code im Backend-Ordner:** Verschaffe dir einen Überblick über die Ordnerstruktur und lies ein bis zwei vorhandene Endpunkte, die dem aktuellen Schritt am ähnlichsten sind. Übernimm ihre Muster.
4. **Noch kein Muster** (z. B. beim ersten Use Case): Der Schreiber legt das Muster im Blatt fest. Was das Verhalten nach außen bestimmt (Antwortform, Statuscodes, Benennung der Pfade), wird eine Entscheidung mit „Wahl (Person)“; reine Interna kommen in „Vom Schreiber entschieden“. Der so gebaute Code ist danach das Muster für alle weiteren Use Cases.

Widersprechen sich zwei vorhandene Muster, nimm keines eigenmächtig: offener Punkt. Widerspricht das Blatt dem vorhandenen Code, gilt das Blatt.

### Nummern und Namen

- **Fälle:** `<Schritt im normalen Ablauf><Buchstabe>`, z. B. `3a` = erstes Problem bei Schritt 3, `3b` = zweites.
- **Regeln:** `BR-NNN`, fortlaufend über das ganze Projekt, vergeben im Regel-Register von `idee.md`.
- **Schritte:** `S1`, `S2`, … pro Blatt.
- **Entscheidungen:** `E1`, `E2`, … pro Blatt.
- **Offene Punkte:** `O1`, `O2`, … pro Blatt.
- **Funde:** `P1`, `P2`, … pro Prüfungsdatei, fortlaufend über alle Runden.
- **Testnamen:** `<Schritt> / <BR-NNN> / <Fall>: <Beschreibung>`; was fehlt, entfällt (z. B. `S2 / 3a: …` ohne Regel, `S1 / BR-009: …` beim Erfolgsfall). Ein Beispiel im Blatt ist genau ein Test.
