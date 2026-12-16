# Was dieses Projekt zeigt

Stand: 16. Dezember 2026

Beteiligt ist eine REST-API für die Bauaufsicht: Ein Bauantrag geht an mehrere Fachstellen
gleichzeitig zur Prüfung. Das Besondere ist nicht die App, sondern **der Ablauf, mit dem sie
entsteht**: KI-Agenten befragen, schreiben, bauen und prüfen in kleinen Schritten, und zwischen den
Schritten entscheide ich.

Diese Seite ist für eine Person, die das Repo in zehn Minuten beurteilen will. Jede Behauptung über
dieses Repo steht mit der Stelle, an der man sie prüfen kann. Das Projekt ist noch am Anfang; was
fehlt, steht unter „Stand und Grenzen“.

## Warum ich diesen Ablauf gebaut habe

Mein früheres Projekt [PermitFlow](https://github.com/mustafaalrahmawee/PermitFlow) ist auch mit
einem KI-Agenten gebaut, aber andersherum: Zuerst wurde alles beschrieben, dann gebaut. Schon im
ersten Commit lagen sieben Domänen-Dateien mit rund 15.700 Wörtern: Projektrahmen, Miniwelt,
Geschäftsregeln, 14 Use Cases, Datenmodell und Systementwurf. Code gab es da noch keinen.

Die Dateien waren ordentlich, aber für mich schwer zu verstehen. Ich musste das ganze Projekt auf
einmal im Kopf haben, bevor irgendetwas davon lief. Die Texte waren fertig, also gab es für mich
wenig zu entscheiden, und damit ging auch das Interesse verloren. Einen Agenten, dessen Vorgaben ich
selbst nicht ganz verstehe, kann ich nicht gut steuern.

Richtig klar wurde mir das erst bei meinem nächsten Projekt,
[job-match](https://github.com/mustafaalrahmawee/job-match).

Daraus habe ich den neuen Ablauf gebaut. Er dreht die Reihenfolge um:

| | PermitFlow | Beteiligt |
| --- | --- | --- |
| Am Anfang steht | die ganze Beschreibung | ein Whiteboard mit Fragen, Antworten, Widersprüchen und offenen Punkten |
| Alle Use Cases | vorab ausgeschrieben | eine Zeile je Use Case in einer Liste |
| Ein einzelner Use Case | war schon beschrieben | wird erst genau geklärt, wenn er gebaut wird |
| Geschäftsregeln | vorab in einer Datei | kommen mit jedem Use Case dazu |
| Gebaut wird | ein ganzer Use Case je Aufruf | ein REST-Endpunkt je Aufruf |
| Meine Rolle | Ergebnis durchsehen | zwischen den Schritten entscheiden |

Es entsteht dabei nicht weniger Text. Aber jeder Text handelt von dem, was als Nächstes gebaut wird,
und er endet mit Fragen an mich. So verstehe ich das Projekt Stück für Stück, und der Agent baut,
was ich entschieden habe, statt zu raten.

## Wer macht was

KI-Agenten schreiben die Whiteboards, die Anforderungen und den meisten Code. Die Entscheidungen
treffe ich:

- **Die Methode.** Der Ablauf, die Rollen und die Skills sind mein eigenes Workflow-Kit, aufgebaut
  nach Fachbüchern: Cockburn, _Writing Effective Use Cases_, und Wiegers/Beatty, _Software
  Requirements_. Beteiligt ist das Projekt, in dem ich es benutze und verbessere.
- **Der Ausgangspunkt.** [idee.md](idee.md) und das Wissen über jede Benutzergruppe stehen fest,
  bevor ein Workshop beginnt. Ich gebe sie frei, auch wo ein Agent den Entwurf geschrieben hat.
- **Jeder Widerspruch und jede offene Frage.** Sind sich die Rollen nicht einig oder weiß es keine,
  rät niemand. Der Punkt kommt auf das Whiteboard, und ich entscheide.
- **Alles, was man von außen sieht.** Pfade, Feldnamen, Antwortform und Statuscodes sind Vorschläge
  mit Folgen; ich wähle. Passt keiner, kommt im Gespräch eine weitere Variante dazu.
- **Jeder nächste Schritt.** Kein Skill startet von selbst. Nach jedem Aufruf ist Stopp.
- **Abnahme und Commit.** Kein Agent committet von selbst oder füllt von selbst ein Feld „Wahl
  (Person)“ aus. Er tut es nur auf meine ausdrückliche Anweisung und trägt meine Wahl wörtlich ein.

Bauen und Prüfen machen zwei verschiedene Agenten. Welches Modell welche Rolle hat, steht absichtlich
weder im Blatt noch im Code: Jeder soll nur gegen das Anforderungsblatt urteilen, nicht danach, wer
etwas geschrieben hat.

## In zehn Minuten prüfen

| Behauptung | Wo nachlesen | Was man dort sieht |
| --- | --- | --- |
| Der Mensch entscheidet vor dem Code | [Whiteboard](whiteboard/whiteboard.md), [Whiteboard UC-01](whiteboard/uc01-am-produkt-anmelden.md), [Blatt UC-01](use-cases/uc01-am-produkt-anmelden.md) | 16 ausgefüllte Felder „Wahl (Person)“ (3, 9 und 4), bevor der erste Endpunkt gebaut wurde |
| Der Agent darf ohne diese Entscheidungen nicht bauen | [Skill `bauen`](../.claude/skills/bauen/SKILL.md), Abschnitt 1 | Stopp, solange das Blatt nicht entschieden ist oder eine Wahl fehlt |
| Ein Aufruf baut genau einen Endpunkt | [Skill `bauen`](../.claude/skills/bauen/SKILL.md), Abschnitte 2, 4 und 6 | nur der nächste Schritt, nichts aus späteren Schritten, dann Meldung und Stopp |
| Geprüft wird gegen das Blatt, nicht gegen den Code | [Skill `pruefen`](../.agents/skills/pruefen/SKILL.md), Abschnitte 3 und 4 | die Tests entstehen aus dem Blatt und rufen den Endpunkt über HTTP auf; ein Fund zählt nur mit Datei und Zeile |
| Die Prüfung findet echte Fehler | [Prüfprotokoll zu S1](use-cases/uc01-am-produkt-anmelden-s1-pruefung.md) | Runde 1 ROT mit drei Funden, Runde 2 GRÜN; zu jedem Fund Ursache, Behebung und Bestätigung |
| Jeder Test gehört zu einem Fall im Blatt | [S1Test.php](../api/tests/Feature/Uc01/S1Test.php) | 14 Tests; der Name nennt Schritt, Regel und Fall, zum Beispiel `S1 / BR-010 / 2h` |
| Rollen und Rechte der Agenten sind getrennt | [AGENTS.md](../AGENTS.md), „Wer darf was schreiben“ | der Bauer schreibt keine Tests, der Prüfer keinen Anwendungscode, die Teammitglieder im Workshop gar keine Datei |
| Widersprüche werden gezeigt, nicht geglättet | [Whiteboard UC-01](whiteboard/uc01-am-produkt-anmelden.md), W3.1 und W4.1 | wer was sagt, mit welchem Grund und welcher Folge, und meine Wahl |
| Jede Regel hat eine Herkunft | [use-cases.md](use-cases/use-cases.md), Regel-Register | 17 Regeln mit Grund und Herkunft; 6 davon kommen aus meinen Entscheidungen |
| Regeln sind im Code auffindbar | [AuthController.php](../api/app/Http/Controllers/AuthController.php), [FailedLoginCounter.php](../api/app/Services/FailedLoginCounter.php) | an der Stelle, an der eine Regel geprüft wird, steht ihre Nummer mit ihrem Satz |
| Was sich ändern kann, steht nicht fest im Code | [beteiligt.php](../api/config/beteiligt.php) | fünf Versuche, 15 Minuten, 12 Stunden und die Anlaufstellen als Einstellungen |
| Aufgaben werden auch bewusst weggelassen | [use-cases.md](use-cases/use-cases.md), „Aufgaben ohne Use Case“ | sechs Aufgaben, jede mit Grund |

## Wie ein Use Case entsteht

Am Beispiel UC-01, am Produkt anmelden:

1. **Breiter Workshop.** Ein Analyst befragt die anderen Rollen: Product Owner, UX Designer,
   Fachexperte, Data Analyst, Entwickler und je einen Vertreter für Bauaufsicht, Entwurfsverfasser
   und Fachstelle. Alle Rollen spielt die KI; jeder Vertreter kennt nur den Alltag seiner Gruppe. Das
   Ergebnis ist das [Whiteboard](whiteboard/whiteboard.md) mit 38 Aufgaben und drei offenen Punkten
   für mich.
2. **Liste.** Nach meinen Antworten entsteht die [Liste der Use Cases](use-cases/use-cases.md), in
   der Reihenfolge, in der gebaut werden soll. UC-01 ist dort eine einzige Zeile.
3. **Kleiner Workshop.** Dieselben Rollen und dazu ein Vertreter der Administration gehen nur UC-01
   durch: Ablauf, was schiefgehen kann, wie das System antwortet, welche Regeln gelten, welche
   Endpunkte es braucht. Auf dem [Whiteboard](whiteboard/uc01-am-produkt-anmelden.md) blieben zwei
   Widersprüche und sieben offene Punkte für mich.
4. **Blatt.** Aus dem entschiedenen Whiteboard entsteht das
   [Blatt](use-cases/uc01-am-produkt-anmelden.md): 18 Fälle, 17 Regeln, drei Schritte und noch vier
   Entscheidungen über das, was man von außen sieht.
5. **Bauen.** Mit dem Skill [`bauen`](../.claude/skills/bauen/SKILL.md) setzt ein Agent genau einen
   Schritt um, hier S1, `POST /api/logins`. Tests schreibt er nicht. Danach ist Stopp, damit ich den
   Code lesen kann.
6. **Prüfen.** Mit dem Skill [`pruefen`](../.agents/skills/pruefen/SKILL.md) schreibt ein anderer
   Agent aus dem Blatt die Tests und meldet seine Funde. Bei ROT behebt `bauen` die Funde, dann prüft
   `pruefen` wieder. Nach höchstens drei Runden entscheide ich.

## Der erste Schritt: bauen, prüfen, beheben

S1 ist der erste Schritt, der den heutigen Ablauf vom Whiteboard bis GRÜN durchlaufen hat. Es
brauchte zwei Runden. Alles steht im [Prüfprotokoll](use-cases/uc01-am-produkt-anmelden-s1-pruefung.md).

**Runde 1: ROT.** Der Prüfer schrieb [14 Tests](../api/tests/Feature/Uc01/S1Test.php): einen für jeden
der zehn Fälle von S1 und einen Erfolgstest für jede der vier Benutzergruppen. 13 waren grün, einer
war rot. Dazu kamen zwei Funde, die kein Test gezeigt hat:

| Fund | Was falsch war | Was geändert wurde |
| --- | --- | --- |
| P1, Fall 2b | Das Hash-Verfahren bcrypt beachtet nur die ersten 72 Bytes. Bei einem Passwort mit 72 Zeichen kam man deshalb auch mit einem Leerzeichen zu viel hinein. Im Blatt steht aber: Jedes Zeichen zählt. | Ein längeres Passwort gilt beim Anmelden als falsch, in [AuthController.php](../api/app/Http/Controllers/AuthController.php), und lässt sich nicht speichern, in [hashing.php](../api/config/hashing.php) |
| P2, Fall 2f | Nach dem Leeren des Caches dauerte die erste Antwort ohne Konto etwa doppelt so lange wie mit Konto (341 statt 169 ms). Daran konnte ein Fremder erkennen, ob es ein Konto gibt. | Der Vergleichswert wird jetzt immer geholt, mit und ohne Konto. Danach maß der Prüfer bei leerem Cache 473 ms mit und 476 ms ohne Konto |
| P3, BR-006 | Am eindeutigen Index für die E-Mail-Adresse fehlte der Kommentar mit der Regel. | Kommentar in der [Migration](../api/database/migrations/0001_01_01_000000_create_users_table.php) ergänzt |

**Runde 2: GRÜN.** Der Prüfer ließ dieselben 14 Tests unverändert noch einmal laufen und bestätigte
jeden Fund einzeln. Kein neuer Fund.

P1 und P2 fallen beim Ausprobieren von Hand kaum auf. Gefunden wurden sie, weil das Blatt zwei
genaue Sätze enthält: „beim Passwort zählt jedes Zeichen“ und kein Unterschied „deutlich an der
Antwortzeit“.

**Je genauer das Blatt, desto mehr kann die Prüfung finden.** Das ist auch meine Erfahrung aus zwei
Jahren Arbeit mit KI, zuerst im Chat, später mit Agenten: Je genauer ich der KI sage, was ich will,
desto besser ist ihr Ergebnis. Genauer heißt dabei nicht alles auf einmal, sondern genau das, was sie
für den nächsten Schritt braucht.

## Wie meine Entscheidungen den Code steuern

Das ist für mich der größte Unterschied zu früher. Jede Zeile lässt sich von der Frage bis in den
Code verfolgen:

| Frage | Meine Wahl | Was daraus im Code wurde |
| --- | --- | --- |
| Woran werden falsche Versuche gezählt? Die Rollen waren sich nicht einig (W3.1) | je E-Mail-Adresse, nicht zusätzlich je Netzadresse | der Schlüssel in [FailedLoginCounter.php](../api/app/Services/FailedLoginCounter.php) |
| Ab wann laufen die 15 Minuten Wartezeit? (O3.2) | ab dem fünften falschen Versuch, immer volle 15 Minuten; der vorhandene Zähler des Frameworks zählt ab dem ersten | ein eigener Zähler mit BR-010 und BR-011 statt des vorhandenen |
| Wird eine beendete Anmeldung aufbewahrt? (W4.1) | nein, löschen; „Im Produkt wird nichts gelöscht“ meint den Inhalt der Verfahren | `deleteEndedLogins` in [AuthController.php](../api/app/Http/Controllers/AuthController.php) mit BR-017 |
| An wen wendet sich, wer nicht hineinkommt? (O3.1) | beide Stellen nennen, für alle gleich, damit die Antwort nichts über das Konto verrät | der Hilfetext `$contact` in `login` in derselben Datei, die Adressen in [beteiligt.php](../api/config/beteiligt.php) |
| Wie erkennt ein Client den Fehler? (E3) | Text und feste Kennung, mit englischen Kennungen passend zu den Feldnamen; im Blatt standen zuerst nur deutsche, die englische Variante schlug der Agent im Gespräch vor | `code` in [RejectedException.php](../api/app/Exceptions/RejectedException.php), zum Beispiel `invalid_credentials` |
| Welche Konten gibt es am Anfang? (O5.1) | sieben Testkonten, nie im echten Betrieb | [TestAccountSeeder.php](../api/database/seeders/TestAccountSeeder.php) bricht außerhalb von `local` und `testing` ab |

Eine Wahl kann auch die Liste ändern. Weil ich entschieden habe, dass Briefe und E-Mails der
Fachstellen weiter kommen, gibt es UC-08, „Eingegangene Stellungnahme festhalten“. UC-29, „Eigenes
Passwort ändern“, kam erst durch den kleinen Workshop zu UC-01 dazu.

## Was ich beim Bauen gelernt habe

**Eine Lücke am Anfang sieht später niemand mehr.** UC-01 war schon einmal fertig gebaut, geprüft
und abgenommen, mit einer früheren Fassung des Ablaufs. Das Blatt war sauber geschrieben. Trotzdem
fehlten eine Grenze für falsche Versuche und ein Ende der Anmeldung nach Zeit, und in der Liste
fehlten Abmelden und „Passwort vergessen“. Die Prüfung konnte das nicht finden, denn sie vergleicht
den Code nur mit dem Blatt. Ich habe den Code entfernt, den Ablauf umgebaut und neu begonnen. Beide
Fassungen lassen sich vergleichen:

| | Erste Fassung (1. Dezember) | Heute |
| --- | --- | --- |
| Blatt | `git show 997b133:docs/blaetter/uc01-anmelden.md` | [uc01-am-produkt-anmelden.md](use-cases/uc01-am-produkt-anmelden.md) |
| Fälle, Regeln, Endpunkte | 5, 2, 1 | 18, 17, 3 |
| Zu viele falsche Versuche | fehlt | Fälle 2e und 2h, Antwort 429 |
| Ende der Anmeldung nach Zeit | fehlt | Fall 6c, nach 12 Stunden ohne Nutzung |
| Abmelden | fehlt | Schritt S3 |
| Passwort vergessen | fehlt | zugeordnet: neu vergeben in UC-18, selbst ändern in UC-29 |

Gefunden hat das nicht eine bessere Liste. Im Whiteboard des breiten Workshops kommt das Wort
„Abmelden“ bis heute nicht vor. Gefunden hat es der kleine Workshop, in dem mehrere Rollen einen
einzigen Ablauf Schritt für Schritt durchgehen.

**Eine gespielte Rolle weiß nur, was man ihr gibt.** In einer früheren Fassung mit Interviews
antwortete der gespielte Product Owner oft „Das weiß ich nicht“, weil sein Wissen noch nicht
vollständig war; eine ganze Runde musste ich wiederholen. Heute hat jede Benutzergruppe eine eigene
Wissens-Datei, die vor dem Workshop fertig ist, zum Beispiel
[wissen-bauaufsicht.md](rollen/wissen-bauaufsicht.md).

## Stand und Grenzen

- **Gebaut und geprüft ist ein Endpunkt:** `POST /api/logins` (UC-01, S1). `GET /api/user` (S2) und
  `DELETE /api/logins/current` (S3) sind entschieden, aber noch nicht gebaut. Erst mit ihnen endet
  eine Anmeldung nach 12 Stunden oder durch Abmelden. Die übrigen 28 Use Cases sind eine Zeile in der
  Liste.
- **Die Antwortzeit (P2) ist nur von Hand gemessen.** Ein automatischer Test dafür fehlt. Die Tests
  laufen gegen SQLite im Speicher, nicht gegen MySQL.
- **Runde 1 steht nur im Prüfprotokoll.** Der Commit zu S1 enthält schon den Stand nach Runde 2.
- **Den ganzen Ablauf bis zur Abnahme** hat in der heutigen Fassung noch kein Use Case durchlaufen.
- **Behörde, Zahlen und Benutzer sind ausgedacht.** Die Regeln aus dem bayerischen Baurecht sind im
  Gesetz nachgelesen und mit Quelle in [idee.md](idee.md) genannt. Mit einer echten Behörde habe ich
  nicht gesprochen.
- **Gespielte Rollen ersetzen keine echten Benutzer.** Sie helfen, Fragen zu finden. Ob die Antworten
  stimmen, müssten echte Sachbearbeiter sagen.
- **Der Vorteil ist nicht gemessen.** Dass ich das Projekt so besser verstehe und besser steuern
  kann, ist meine Erfahrung aus zwei Projekten, kein Vergleich mit Zahlen.
- **Der Ablauf kostet Zeit.** Vor dem ersten Endpunkt standen zwei Workshops und 16 Entscheidungen,
  danach zwei Runden Prüfung.
  Für eine kleine App wäre das zu viel.
- **Keine Oberfläche.** Das Projekt ist nur ein Backend.

## Leseweg für 15 Minuten

1. [idee.md](idee.md), Abschnitte 1 bis 3: worum es geht und wer damit arbeitet.
2. [whiteboard/uc01-am-produkt-anmelden.md](whiteboard/uc01-am-produkt-anmelden.md), Frage 3: wie die
   Rollen antworten, wo sie sich widersprechen und was ich entschieden habe.
3. [use-cases/uc01-am-produkt-anmelden.md](use-cases/uc01-am-produkt-anmelden.md): das Blatt mit
   Ablauf, Fällen, Regeln, Entscheidungen und Schritten.
4. [AuthController.php](../api/app/Http/Controllers/AuthController.php) und
   [FailedLoginCounter.php](../api/app/Services/FailedLoginCounter.php): der Code zu S1; die Nummern
   der Regeln führen zurück zum Blatt.
5. [Prüfprotokoll zu S1](use-cases/uc01-am-produkt-anmelden-s1-pruefung.md) und
   [S1Test.php](../api/tests/Feature/Uc01/S1Test.php): was die Prüfung gefunden hat und wie es behoben
   wurde.
6. [AGENTS.md](../AGENTS.md), Abschnitt „Workflow“: die Regeln, an die sich alle Agenten halten.
