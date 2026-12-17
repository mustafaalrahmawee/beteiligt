# Was dieses Projekt zeigt

Stand: 17. Dezember 2026

Beteiligt ist eine REST-API für die Bauaufsicht: Ein Bauantrag geht an mehrere Fachstellen
gleichzeitig zur Prüfung. Das Besondere ist nicht die App, sondern **der Ablauf, mit dem sie
entsteht**: KI-Agenten befragen, schreiben, bauen und prüfen in kleinen Schritten, und zwischen den
Schritten entscheide ich.

Diese Seite ist für eine Person, die das Repo in zehn Minuten beurteilen will. Jede Behauptung über
dieses Repo steht mit der Stelle, an der man sie prüfen kann.

## Wo das Projekt gerade steht

Der erste Use Case, UC-01 „Am Produkt anmelden“, war gebaut und geprüft: drei Endpunkte, alle Tests
grün. Trotzdem war ich mit dem Ergebnis nicht zufrieden. Für ein Anmelden war der Code zu aufwendig,
und im Blatt standen zu viele Regeln.

Den Fehler habe ich nicht im Code gesucht, sondern im Ablauf, der zu diesem Code geführt hat. Ich habe
meine Skills verbessert und UC-01 zurückgesetzt. Als Nächstes läuft UC-01 noch einmal, damit ich beide
Ergebnisse vergleichen kann.

Der erste Durchlauf ist vollständig erhalten, im [Commit 9bcf785][r1]. Links mit dem Zusatz „erster
Durchlauf“ führen dorthin. Was schiefging und was ich geändert habe, steht unter
[„Was am ersten Durchlauf nicht gut war“](#was-am-ersten-durchlauf-nicht-gut-war).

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
- **Was wichtig ist und was offen bleibt.** Geht es um Ziel, Umfang, Vorschriften oder einen möglichen
  Schaden, entscheide ich. Weiß keine Rolle eine Antwort, rät niemand, und die Frage kommt zu mir.
  Kleine Fragen entscheiden seit dem 17. Dezember die Rollen, mit Grund auf dem Whiteboard; passt mir
  etwas nicht, ändere ich es.
- **Alles, was man von außen sieht.** Pfade, Feldnamen, Antwortform und Statuscodes sind Vorschläge
  mit Folgen; ich wähle. Passt keiner, kommt im Gespräch eine weitere Variante dazu.
- **Jeder nächste Schritt.** Kein Skill startet von selbst. Nach jedem Aufruf ist Stopp.
- **Abnahme und Commit.** Kein Agent committet von selbst oder füllt von selbst ein Feld „Wahl
  (Person)“ aus. Er tut es nur auf meine ausdrückliche Anweisung und trägt meine Wahl wörtlich ein.

Bauen und Prüfen machen zwei verschiedene Agenten. Welches Modell welche Rolle hat, steht absichtlich
weder im Blatt noch im Code: Jeder soll nur gegen das Anforderungsblatt urteilen, nicht danach, wer
etwas geschrieben hat.

## In zehn Minuten prüfen

**So arbeitet der Ablauf heute:**

| Behauptung | Wo nachlesen | Was man dort sieht |
| --- | --- | --- |
| Der Agent darf ohne meine Entscheidungen nicht bauen | [Skill `bauen`](../.claude/skills/bauen/SKILL.md), Abschnitt 1 | Stopp, solange das Blatt nicht entschieden ist oder eine Wahl fehlt |
| Ein Aufruf baut genau einen Endpunkt | [Skill `bauen`](../.claude/skills/bauen/SKILL.md), Abschnitte 2, 4 und 6 | nur der nächste Schritt, nichts aus späteren Schritten, dann Meldung und Stopp |
| Geprüft wird gegen das Blatt, nicht gegen den Code | [Skill `pruefen`](../.agents/skills/pruefen/SKILL.md), Abschnitte 3 und 4 | die Tests entstehen aus dem Blatt und rufen den Endpunkt über HTTP auf; ein Fund zählt nur mit Datei und Zeile |
| Rollen und Rechte der Agenten sind getrennt | [AGENTS.md](../AGENTS.md), „Wer darf was schreiben“ | der Bauer schreibt keine Tests, der Prüfer keinen Anwendungscode, die Teammitglieder im Workshop gar keine Datei |
| Mehr als das Framework mitbringt, braucht einen Grund | [AGENTS.md](../AGENTS.md), Grundregel 7 | „Standard zuerst“: ein eigenes Bauteil entsteht nur mit einem Grund |
| Aufgaben werden auch bewusst weggelassen | [use-cases.md](use-cases/use-cases.md), „Aufgaben ohne Use Case“ | sechs Aufgaben, jede mit Grund |

**Das kam im ersten Durchlauf heraus:**

| Behauptung | Wo nachlesen | Was man dort sieht |
| --- | --- | --- |
| Der Mensch entscheidet vor dem Code | [Whiteboard](whiteboard/whiteboard.md); erster Durchlauf: [Whiteboard UC-01][r1-whiteboard], [Blatt UC-01][r1-blatt] | 16 ausgefüllte Felder „Wahl (Person)“ (3, 9 und 4), bevor der erste Endpunkt gebaut wurde |
| Widersprüche werden gezeigt, nicht geglättet | erster Durchlauf: [Whiteboard UC-01][r1-whiteboard], W3.1 und W4.1 | wer was sagt, mit welchem Grund und welcher Folge, und meine Wahl |
| Die Prüfung findet echte Fehler | erster Durchlauf: [Prüfprotokoll zu S1][r1-pruefung] | Runde 1 ROT mit drei Funden, Runde 2 GRÜN; zu jedem Fund Ursache, Behebung und Bestätigung |
| Jeder Test gehört zu einem Fall im Blatt | erster Durchlauf: [Tests zu UC-01][r1-tests] | 30 Tests; der Name nennt Schritt, Regel und Fall, zum Beispiel `S1 / BR-010 / 2h` |
| Regeln sind im Code auffindbar | erster Durchlauf: [AuthController.php][r1-auth] | an der Stelle, an der eine Regel geprüft wird, steht ihre Nummer mit ihrem Satz |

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
   Endpunkte es braucht. Auf dem [Whiteboard des ersten Durchlaufs][r1-whiteboard] blieben zwei
   Widersprüche und sieben offene Punkte für mich.
4. **Blatt.** Aus dem entschiedenen Whiteboard entsteht das Blatt. Im [ersten Durchlauf][r1-blatt]
   waren es 18 Fälle, 17 Regeln, drei Schritte und noch vier Entscheidungen über das, was man von außen
   sieht.
5. **Durchsicht.** Neu: Vor dem Bauen liest der Prüfer das Blatt einmal und meldet, was unklar,
   widersprüchlich oder zu streng ist. Ich entscheide, was davon übernommen wird.
6. **Bauen.** Mit dem Skill [`bauen`](../.claude/skills/bauen/SKILL.md) setzt ein Agent genau einen
   Schritt um, zum Beispiel S1, `POST /api/logins`. Tests schreibt er nicht. Danach ist Stopp, damit
   ich den Code lesen kann.
7. **Prüfen.** Mit dem Skill [`pruefen`](../.agents/skills/pruefen/SKILL.md) schreibt ein anderer
   Agent aus dem Blatt die Tests und meldet seine Funde. Bei ROT behebt `bauen` die Funde, dann prüft
   `pruefen` wieder. Nach höchstens drei Runden entscheide ich.
8. **Abnahme und Lernen.** Ich probiere den Use Case selbst aus. Neu: Danach halte ich fest, was wir
   für die nächsten Use Cases gelernt haben.

## Was die Prüfung im ersten Durchlauf gefunden hat

Beim ersten Schritt, S1, brauchte es zwei Runden. Alles steht im [Prüfprotokoll][r1-pruefung]. S2
(Konto ansehen) und S3 (abmelden) waren in der ersten Runde GRÜN.

**Runde 1: ROT.** Der Prüfer schrieb [14 Tests][r1-s1test]: einen für jeden der zehn Fälle von S1 und
einen Erfolgstest für jede der vier Benutzergruppen. 13 waren grün, einer war rot. Dazu kamen zwei
Funde, die kein Test gezeigt hat:

| Fund | Was falsch war | Was geändert wurde |
| --- | --- | --- |
| P1, Fall 2b | Das Hash-Verfahren bcrypt beachtet nur die ersten 72 Bytes. Bei einem Passwort mit 72 Zeichen kam man deshalb auch mit einem Leerzeichen zu viel hinein. Im Blatt steht aber: Jedes Zeichen zählt. | Ein längeres Passwort gilt beim Anmelden als falsch, in [AuthController.php][r1-auth], und lässt sich nicht speichern, in [hashing.php][r1-hashing] |
| P2, Fall 2f | Nach dem Leeren des Caches dauerte die erste Antwort ohne Konto etwa doppelt so lange wie mit Konto (341 statt 169 ms). Daran konnte ein Fremder erkennen, ob es ein Konto gibt. | Der Vergleichswert wird jetzt immer geholt, mit und ohne Konto. Danach maß der Prüfer bei leerem Cache 473 ms mit und 476 ms ohne Konto |
| P3, BR-006 | Am eindeutigen Index für die E-Mail-Adresse fehlte der Kommentar mit der Regel. | Kommentar in der [Migration][r1-migration] ergänzt |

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

Das ist für mich der größte Unterschied zu früher. Im ersten Durchlauf lässt sich jede Zeile von der
Frage bis in den Code verfolgen:

| Frage | Meine Wahl | Was daraus im Code wurde |
| --- | --- | --- |
| Woran werden falsche Versuche gezählt? Die Rollen waren sich nicht einig (W3.1) | je E-Mail-Adresse, nicht zusätzlich je Netzadresse | der Schlüssel in [FailedLoginCounter.php][r1-counter] |
| Ab wann laufen die 15 Minuten Wartezeit? (O3.2) | ab dem fünften falschen Versuch, immer volle 15 Minuten; der vorhandene Zähler des Frameworks zählt ab dem ersten | ein eigener Zähler mit BR-010 und BR-011 statt des vorhandenen |
| Wird eine beendete Anmeldung aufbewahrt? (W4.1) | nein, löschen; „Im Produkt wird nichts gelöscht“ meint den Inhalt der Verfahren | `deleteEndedLogins` in [AuthController.php][r1-auth] mit BR-017 |
| An wen wendet sich, wer nicht hineinkommt? (O3.1) | beide Stellen nennen, für alle gleich, damit die Antwort nichts über das Konto verrät | der Hilfetext `$contact` in `login` in derselben Datei, die Adressen in [beteiligt.php][r1-config] |
| Wie erkennt ein Client den Fehler? (E3) | Text und feste Kennung, mit englischen Kennungen passend zu den Feldnamen; im Blatt standen zuerst nur deutsche, die englische Variante schlug der Agent im Gespräch vor | `code` in [RejectedException.php][r1-rejected], zum Beispiel `invalid_credentials` |
| Welche Konten gibt es am Anfang? (O5.1) | sieben Testkonten, nie im echten Betrieb | [TestAccountSeeder.php][r1-seeder] bricht außerhalb von `local` und `testing` ab |

Eine Wahl kann auch die Liste ändern. Weil ich entschieden habe, dass Briefe und E-Mails der
Fachstellen weiter kommen, gibt es UC-08, „Eingegangene Stellungnahme festhalten“. UC-29, „Eigenes
Passwort ändern“, kam erst durch den kleinen Workshop zu UC-01 dazu.

## Was am ersten Durchlauf nicht gut war

Alle Tests waren grün, und der Code tat, was im Blatt stand. Beim Lesen habe ich trotzdem gemerkt: So
würde ich ein Anmelden in Laravel nicht schreiben. Ich möchte Code, den ein anderer Entwickler schnell
versteht und der zuerst die Mittel des Frameworks nutzt.

Die Ursache lag vor dem Bauen. Der Agent hat gebaut, was im Blatt stand, und das Blatt verlangte zu
viel. Das waren die wichtigsten Probleme und was ich an den Skills geändert habe:

| Problem | Woran man es sieht (erster Durchlauf) | Was jetzt anders ist |
| --- | --- | --- |
| **Niemand fragte, was das Framework schon kann.** | Für volle 15 Minuten Wartezeit entstand [eine eigene Klasse][r1-counter] mit 58 Zeilen. Mit dem `RateLimiter` von Laravel allein wären es wenige Zeilen, nur beginnt die Wartezeit dort früher. | Standard zuerst: Der Entwickler nennt im Workshop zuerst, was das Framework mitbringt. Mehr braucht im Blatt einen Grund, „mehr, weil …“. |
| **Meine Wahl zeigte den Preis nicht.** | Die 15 Minuten habe ich selbst gewählt (O3.2). Auf dem [Whiteboard][r1-whiteboard] stand dazu nur „etwas mehr Aufwand“. | Bei so einer Wahl steht der Standard als erster Vorschlag. Bei jedem anderen Weg steht, was zusätzlich gebaut wird. |
| **Zu viele Regeln, und fast alle technisch.** | [17 Regeln][r1-register] für einen Use Case. Keine davon würde gelten, wenn die Behörde nur mit Papier und E-Mail arbeitet. | Genau das ist jetzt die Prüffrage für jede Regel. Daten und Vorgaben für alle Use Cases haben einen eigenen Platz und stehen nur einmal da. |
| **Jedes denkbare Problem wurde behandelt.** | 25 Probleme auf dem Whiteboard, 18 Fälle im Blatt, jeder mit eigenem Test. | Zuerst zählt der Schaden, dann wie oft es vorkommt. Seltenes, das nur lästig ist, darf unter „Bewusst nicht behandelt“ stehen. |
| **Niemand fragte, wer einen Vorschlag braucht.** | Die vollen 15 Minuten schlug nur der Data Analyst vor, kein Vertreter der Benutzer. | Zu jedem Vorschlag steht fest, welcher Benutzer ihn braucht und wofür. Gibt es keinen Grund, fällt er weg. |
| **Auch kleine technische Fragen kamen zu mir.** | Neun Entscheidungen auf dem Whiteboard, darunter die Frage, ab welchem Versuch die Wartezeit zählt. | Eine Tabelle in [AGENTS.md](../AGENTS.md) regelt, wer was entscheidet. Zu mir kommt, was wichtig ist. |
| **Vor dem Bauen las außer mir niemand das fertige Blatt.** | Aus zwei strengen Sätzen im Blatt wurden die Funde P1 und P2 und daraus noch mehr Code. | Der Prüfer sieht das Blatt einmal durch, bevor gebaut wird, und nennt auch, was zu streng ist. |

P1 und P2 zeigen beide Seiten. Ein genauer Satz hilft der Prüfung, Fehler zu finden. Aber jeder genaue
Satz kostet auch Code. Deshalb muss vorher klar sein, ob man ihn braucht.

Der Standard hat auch Nachteile. Eine Wartezeit ist dann zum Beispiel manchmal kürzer als 15 Minuten.
Solche Nachteile stehen jetzt bei der Wahl dabei. Nicht sparen will ich dort, wo jemand fremde Daten
sehen könnte oder Daten verloren gehen.

### Der Vergleich

UC-01 läuft jetzt noch einmal, mit derselben Idee, denselben Rollen und den verbesserten Skills. Die
Zahlen des ersten Durchlaufs stehen fest, die des zweiten trage ich hier ein:

| | Erster Durchlauf | Zweiter Durchlauf |
| --- | --- | --- |
| Entscheidungen von mir (Whiteboard und Blatt) | 9 und 4 | offen |
| Fälle | 18 | offen |
| Regeln | 17 | offen |
| Endpunkte | 3 | offen |
| Neue Zeilen Code, ohne Tests | 595 | offen |
| Tests | 30 | offen |

Weniger ist nicht automatisch besser. Der zweite Durchlauf ist nur dann gelungen, wenn der Code
einfacher wird und trotzdem niemand fremde Daten sieht.

## Was ich beim Bauen gelernt habe

**Eine Lücke am Anfang sieht später niemand mehr.** UC-01 war schon einmal fertig gebaut, geprüft
und abgenommen, mit einer früheren Fassung des Ablaufs. Das Blatt war sauber geschrieben. Trotzdem
fehlten eine Grenze für falsche Versuche und ein Ende der Anmeldung nach Zeit, und in der Liste
fehlten Abmelden und „Passwort vergessen“. Die Prüfung konnte das nicht finden, denn sie vergleicht
den Code nur mit dem Blatt. Ich habe den Code entfernt, den Ablauf umgebaut und neu begonnen. So
entstand der Durchlauf, der auf dieser Seite der erste heißt. Beide Fassungen lassen sich vergleichen:

| | Frühere Fassung (1. Dezember) | Erster Durchlauf mit den Workshops |
| --- | --- | --- |
| Blatt | `git show 997b133:docs/blaetter/uc01-anmelden.md` | [uc01-am-produkt-anmelden.md][r1-blatt] |
| Fälle, Regeln, Endpunkte | 5, 2, 1 | 18, 17, 3 |
| Zu viele falsche Versuche | fehlt | Fälle 2e und 2h, Antwort 429 |
| Ende der Anmeldung nach Zeit | fehlt | Fall 6c, nach 12 Stunden ohne Nutzung |
| Abmelden | fehlt | Schritt S3 |
| Passwort vergessen | fehlt | zugeordnet: neu vergeben in UC-18, selbst ändern in UC-29 |

Gefunden hat das nicht eine bessere Liste. Im Whiteboard des breiten Workshops kommt das Wort
„Abmelden“ bis heute nicht vor. Gefunden hat es der kleine Workshop, in dem mehrere Rollen einen
einzigen Ablauf Schritt für Schritt durchgehen.

**Zu wenig und zu viel sind beides Fehler im Blatt.** In der früheren Fassung fehlte etwas, im ersten
Durchlauf mit den Workshops war es zu viel. Beide Male waren die Tests grün. Grüne Tests sagen nur,
dass der Code zum Blatt passt, nicht, dass das Blatt gut ist.

**Eine gespielte Rolle weiß nur, was man ihr gibt.** In einer früheren Fassung mit Interviews
antwortete der gespielte Product Owner oft „Das weiß ich nicht“, weil sein Wissen noch nicht
vollständig war; eine ganze Runde musste ich wiederholen. Heute hat jede Benutzergruppe eine eigene
Wissens-Datei, die vor dem Workshop fertig ist, zum Beispiel
[wissen-bauaufsicht.md](rollen/wissen-bauaufsicht.md).

## Stand und Grenzen

- **Zurzeit ist kein Endpunkt des Produkts gebaut.** UC-01 ist für den zweiten Durchlauf
  zurückgesetzt. Alle 29 Use Cases sind eine Zeile in der Liste. Der Code des ersten Durchlaufs steht im
  [Commit 9bcf785][r1].
- **Ob die Änderungen helfen, weiß ich noch nicht.** Mit den verbesserten Skills ist noch kein Workshop
  gelaufen.
- **Der Vergleich ist kein sauberes Experiment.** Es ist ein einziger Use Case, und ich kenne die Fragen
  schon.
- **Den ganzen Ablauf bis zur Abnahme** hat mit den Workshops noch kein Use Case durchlaufen. UC-01 stand
  im ersten Durchlauf kurz davor.
- **Im ersten Durchlauf ist die Antwortzeit (P2) nur von Hand gemessen.** Die Tests liefen gegen SQLite
  im Speicher, nicht gegen MySQL. Runde 1 von S1 steht nur im Prüfprotokoll; der Commit zu S1 enthält
  schon den Stand nach Runde 2.
- **Behörde, Zahlen und Benutzer sind ausgedacht.** Die Regeln aus dem bayerischen Baurecht sind im
  Gesetz nachgelesen und mit Quelle in [idee.md](idee.md) genannt. Mit einer echten Behörde habe ich
  nicht gesprochen.
- **Gespielte Rollen ersetzen keine echten Benutzer.** Sie helfen, Fragen zu finden. Ob die Antworten
  stimmen, müssten echte Sachbearbeiter sagen.
- **Der Vorteil ist nicht gemessen.** Dass ich das Projekt so besser verstehe und besser steuern
  kann, ist meine Erfahrung aus zwei Projekten, kein Vergleich mit Zahlen.
- **Der Ablauf kostet Zeit.** Vor dem ersten Endpunkt standen zwei Workshops und 16 Entscheidungen,
  danach zwei Runden Prüfung. Für eine kleine App wäre das zu viel.
- **Keine Oberfläche.** Das Projekt ist nur ein Backend.

## Leseweg für 15 Minuten

1. [idee.md](idee.md), Abschnitte 1 bis 3: worum es geht und wer damit arbeitet.
2. [Whiteboard UC-01][r1-whiteboard] (erster Durchlauf), Frage 3: wie die Rollen antworten, wo sie sich
   widersprechen und was ich entschieden habe.
3. [Blatt UC-01][r1-blatt] (erster Durchlauf): Ablauf, Fälle, Regeln, Entscheidungen und Schritte.
4. [FailedLoginCounter.php][r1-counter] und [AuthController.php][r1-auth] (erster Durchlauf): der Code,
   der mir zu aufwendig war.
5. [Prüfprotokoll zu S1][r1-pruefung] (erster Durchlauf): was die Prüfung gefunden hat und wie es
   behoben wurde.
6. [AGENTS.md](../AGENTS.md), Abschnitt „Workflow“: die Regeln, an die sich alle Agenten halten.

[r1]: https://github.com/mustafaalrahmawee/beteiligt/tree/9bcf785
[r1-tests]: https://github.com/mustafaalrahmawee/beteiligt/tree/9bcf785/api/tests/Feature/Uc01
[r1-whiteboard]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/docs/whiteboard/uc01-am-produkt-anmelden.md
[r1-blatt]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/docs/use-cases/uc01-am-produkt-anmelden.md
[r1-pruefung]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/docs/use-cases/uc01-am-produkt-anmelden-s1-pruefung.md
[r1-register]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/docs/use-cases/use-cases.md#regel-register
[r1-s1test]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/tests/Feature/Uc01/S1Test.php
[r1-auth]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/app/Http/Controllers/AuthController.php
[r1-counter]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/app/Services/FailedLoginCounter.php
[r1-rejected]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/app/Exceptions/RejectedException.php
[r1-config]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/config/beteiligt.php
[r1-hashing]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/config/hashing.php
[r1-migration]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/database/migrations/0001_01_01_000000_create_users_table.php
[r1-seeder]: https://github.com/mustafaalrahmawee/beteiligt/blob/9bcf785/api/database/seeders/TestAccountSeeder.php
