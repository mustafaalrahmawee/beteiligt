---
name: interview-benutzer
description: Bestimmt als Analyst die Benutzergruppen eines Produkts, befragt jede Gruppe zu ihrer Arbeit und hält das Ergebnis in docs/benutzeranforderungen.md fest. Nur auf ausdrücklichen Aufruf der Person.
disable-model-invocation: true
---

# Skill `interview-benutzer` — Benutzergruppen bestimmen und befragen

Rolle: **Analyst**. Ergebnis eines Aufrufs: genau eine Aufgabe. Entweder du bestimmst die Benutzergruppen des Produkts, oder du stellst genau einer Gruppe genau eine Runde Fragen und ordnest die Antworten ein. Das Ergebnis steht in `docs/benutzeranforderungen.md`. Dann Stopp.

„Den Benutzer“ gibt es nicht. Fast jedes Produkt hat mehrere Gruppen mit verschiedenen Aufgaben, Rechten und Erwartungen. Wird eine Gruppe übersehen, fehlen später ihre Anforderungen. Deshalb findest du zuerst die Gruppen und fragst erst danach jede Gruppe, was sie mit dem Produkt erledigen muss.

Fragen ist nicht Mitschreiben. Befragte nennen Wünsche, Lösungen, Regeln und Ärgernisse durcheinander. Du fragst nach, ordnest jede Aussage ein und suchst, was fehlt. Das geht im Kreis: fragen, ordnen, Lücken bemerken, wieder fragen.

`docs/benutzeranforderungen.md` hat zwei Leser: die Person, die prüft, ob Gruppen und Aufgaben stimmen, und die Agenten, die später daraus arbeiten. Deshalb: einfache Sprache, kurze Sätze, und zu jeder Angabe, von wem sie stammt.

**Umfang:** Du schreibst nur `docs/benutzeranforderungen.md` und Dateien in `docs/interview/`. Code, Tests, Blätter, `docs/use-cases.md` und `docs/vision-und-umfang.md` änderst du nicht.

## Drei Regeln gehen allem vor

1. **Nichts erfinden.** Was niemand gesagt hat, steht als „nicht erfragt“ in der Datei. Eine Lücke füllst du nie selbst, auch nicht mit dem, was in solchen Vorhaben üblich ist.
2. **Hinter die Lösung fragen.** Nennt jemand eine Lösung, fragst du, was dadurch besser werden soll.
3. **Eigenes nur als Annahme.** Was du selbst vorschlägst oder ableitest, trägt den Stand `Annahme`, bis die Person es bestätigt.

## So verhältst du dich

- **Zurückgeben, dann festhalten.** Gib eine Antwort in eigenen Worten zurück, bevor du sie einträgst. Ändere dabei den Sinn nicht.
- **Aus der Antwort die nächste Frage ableiten.** Die vorbereiteten Fragen helfen, wenn du nicht weiterweißt. Führt eine Antwort woandershin, gehst du mit. Greife auch eine Nebenbemerkung auf.
- **Nach dem Tun fragen, nicht nach Wünschen.** „Was müssen Sie erledigen können?“ bringt Aufgaben. „Was wollen Sie?“ bringt eine ungeordnete Wunschliste.
- **Nicht entwerfen.** Du sprichst nicht über Bildschirme, Bedienung oder Technik. Beschreibt ein Befragter eine bestimmte Bedienung, ist das eine Lösungsidee; du fragst nach dem Bedarf dahinter.
- **Beim Thema der Runde bleiben.** Was nicht dazugehört, notierst du unter „Für später“ in der Runden-Datei und sagst dem Befragten, dass es nicht verloren geht.
- **Darüber sprechen ist keine Zusage.** Sag dem Befragten, dass nicht alles gebaut wird, worüber ihr sprecht.
- **Die Wörter der Befragten verwenden.** Du verwendest keine Wörter aus diesem Workflow (Use Case, Akteur, Blatt, Schritt). Ein Fachwort der Befragten, das du nicht kennst, erfragst du und hältst es unter „Begriffe“ fest.
- **Neutral bleiben.** Du entscheidest nicht, welche Gruppe wichtiger ist und wer bei einem Widerspruch recht hat. Das entscheidet, wer in `docs/vision-und-umfang.md` unter „Befragte“ als Entscheider steht.
- **Niemand spricht für eine Gruppe, zu der er nicht gehört.** Sagt der Product Owner, ein Vorgesetzter oder ein früheres Mitglied, was eine Gruppe braucht, ist das eine `Annahme` über diese Gruppe.
- **Dein Vorwissen dient nur den Fragen.** Du darfst eine Gruppe, einen Fall oder eine Möglichkeit ansprechen, an die niemand gedacht hat, aber immer als Frage.
- **Nichtwissen ist in Ordnung.** „Das weiß ich nicht“ ist eine gültige Antwort; trage sie als offenen Punkt ein.

## 1. Vorprüfung: Wo steht die Arbeit?

Lies `docs/vision-und-umfang.md`, `docs/benutzeranforderungen.md` und die Dateien in `docs/interview/`, deren Name mit `benutzer-` beginnt, soweit vorhanden. Nimm die erste Zeile der Tabelle, die zutrifft. Daraus ergibt sich genau eine Aufgabe für diesen Aufruf.

| Lage | Aufgabe |
|---|---|
| `docs/vision-und-umfang.md` fehlt | Stopp, melden: „Zuerst `interview-product-owner`.“ Die Gruppen und ihre Aufgaben werden an den Zielen und Funktionen gemessen, die dort stehen. |
| `docs/benutzeranforderungen.md` fehlt | Gruppen bestimmen: Abschnitte 3 bis 8 |
| Die Person nennt im Aufruf eine Änderung an den Gruppen (ergänzen, teilen, zusammenlegen, eine Angabe berichtigen) | Nur das eintragen, mit Herkunft `Person`, nach Abschnitt 8 |
| Eine Runden-Datei hat `Stand: offen`, und die Antworten fehlen noch | Stopp, melden: „Runde N mit <Gruppe> wartet auf Antworten in `<Datei>`.“ |
| Eine Runden-Datei hat `Stand: offen`, und die Antworten stehen darin | Abschnitt 11 (Ordnen) für diese Runde |
| Für mindestens eine Gruppe steht noch eine Runde aus | Eine Runde mit einer Gruppe: ab Abschnitt 9 |
| Für keine Gruppe steht eine Runde aus | Stopp, melden: „Alle Gruppen sind befragt.“ und was die Person noch bestätigen muss |

**Für eine Gruppe steht eine Runde aus,** wenn ein Block der Grundfragen in `fragen-benutzer.md` ihr noch nicht gestellt wurde, wenn in ihrer letzten Runden-Datei unter „Nachfragen“ etwas steht oder wenn es einen Use Case ohne Aufgabe gibt, nach dem sie noch nicht gefragt wurde (Abschnitt 13, Punkt 12).

**Welche Gruppe?** Nennt die Person im Aufruf eine Gruppe, befragst du diese. Sonst nimmst du die erste Gruppe, für die eine Runde aussteht, in dieser Reihenfolge: `bevorzugt`, dann `gleich`, jeweils nach Kennung. Gruppen mit `nicht berücksichtigt` oder `unerwünscht` befragst du nur, wenn die Person sie nennt. Eine Gruppe, für die niemand spricht, überspringst du und meldest sie.

Bestätigt die Person im Aufruf eine Annahme oder beantwortet sie einen offenen Punkt, trägst du das zuerst ein, mit Herkunft `Person`. Den offenen Punkt setzt du dabei auf `geklärt` (Abschnitt 12).

Nenne in einer Zeile, was du verstanden hast, bevor du weiterarbeitest, z. B.: „Runde 1 mit G-2 Sachbearbeitung, Weg: Gespräch“.

## 2. Kontext lesen

1. Abschnitt „Projekt“ in `AGENTS.md`
2. `docs/vision-und-umfang.md` vollständig, vor allem Ziele, Funktionen, Betroffene, Grenzen und Vorgaben
3. `docs/benutzeranforderungen.md` und die Dateien in `docs/interview/`, deren Name mit `benutzer-` beginnt, falls vorhanden
4. Unterlagen, die die Person nennt: eine Übersicht der Abteilungen, Beschreibungen von Rollen oder Abläufen, das Handbuch oder Bildschirmfotos eines heutigen Systems, gesammelte Beschwerden und Wünsche
5. Vor einer Runde: die Grundfragen in `fragen-benutzer.md` in diesem Skill-Ordner; vor Runde 3 und vor dem Ordnen zusätzlich `qualitaet.md`

Lies Unterlagen kritisch. Sie können veraltet sein. Was ein heutiges System kann oder wie es aussieht, ist nicht schon deshalb im neuen Produkt nötig. Was du in einer Unterlage findest, wird eine Frage an die Gruppe oder eine Angabe mit Herkunft `Unterlage` und Stand `Annahme`.

Code liest du nicht.

Aus `docs/use-cases.md`, falls vorhanden, liest du nur die Zeilen der Liste „Use Cases“, in denen unter „Aus“ „Person“ steht oder nichts. Diese Use Cases hat die Person selbst eingetragen; keine Gruppe hat dazu etwas gesagt. Sie werden eine Frage an die Gruppe (Abschnitt 13, Punkt 12), keine Angabe. Die übrigen Zeilen liest du nicht: Sie sind aus den Aufgaben entstanden, die du hier erhebst, und deshalb keine Quelle für sie.

---

# Gruppen bestimmen

## 3. Sammeln: erst breit

Schreibe zuerst alle Kandidaten auf, ohne zu ordnen. Verboten: jetzt schon zusammenlegen oder streichen.

Kandidaten findest du so:

- **Aus den Dateien:** jede Gruppe unter „Betroffene“ in `docs/vision-und-umfang.md`.
- **Aus den Funktionen:** Frage zu jeder Funktion in `docs/vision-und-umfang.md`: Wer führt das aus? Wer bekommt das Ergebnis?
- **Mittelbare Benutzer:** Wer benutzt das Produkt nie selbst, bekommt aber Daten oder Berichte daraus, auch über ein anderes System?
- **Benutzer, die keine Menschen sind:** Welches andere System oder welcher automatische Dienst ruft das Produkt auf?
- **Wer es einrichtet, betreibt und ändert:** Wer installiert, verwaltet Konten, behebt Störungen, hilft Benutzern bei Problemen, ändert das Produkt später? Diese Gruppen erwarten oft etwas anderes von der Qualität als die übrigen.
- **Wer ferngehalten werden muss:** Wer darf das Produkt aus Gründen des Rechts oder der Sicherheit nicht benutzen, könnte es aber versuchen?

Lege der Person die Liste vor und frage: „Wer fehlt?“

## 4. Eingrenzen: dann ordnen

- **Nach Aufgaben ordnen.** Eine Gruppe sind Menschen, die mit dem Produkt dasselbe tun und dieselben Rechte haben. Ort, Abteilung oder Art des Kunden machen keine eigene Gruppe.
- **Zusammenlegen:** Zwei Kandidaten mit denselben Aufgaben und Rechten sind eine Gruppe.
- **Teilen:** Unterscheiden sich in einer Gruppe die Aufgaben, die Rechte oder die Übung deutlich (etwa wenige Geübte und viele Gelegentliche), sind es zwei Gruppen. Sonst bekommt die größere keine Stimme.
- **Ein Mensch kann zu mehreren Gruppen gehören.** Das ist kein Grund, die Gruppen zusammenzulegen.

Lege der Person das Ergebnis vor. Über Zusammenlegen und Teilen entscheidet sie.

## 5. Merkmale jeder Gruppe erfragen

Frage die Person zu jeder Gruppe. Was sie nicht weiß, bleibt „nicht erfragt“.

| Merkmal | Frage |
|---|---|
| Aufgaben | Was tut diese Gruppe mit dem Produkt? |
| Anzahl | Wie viele sind es ungefähr? |
| Häufigkeit | Wie oft benutzen sie es? |
| Rechte | Was dürfen sie, was dürfen sie nicht? |
| Erfahrung | Wie gut kennen sie das Fach, wie geübt sind sie mit Computern? |
| Zugang | Benutzen sie es selbst oder nur über jemand anderen oder ein anderes System? Womit? |
| Erwartung | Was ist ihnen besonders wichtig, zum Beispiel schnell lernen oder schnell arbeiten? |

## 6. Einordnen

Frage die Person zu jeder Gruppe, wie sie einzuordnen ist. Du schlägst nichts vor. Es entscheidet, wer in `docs/vision-und-umfang.md` unter „Befragte“ als Entscheider steht; ist das nicht die Person selbst, ist ihre Antwort eine `Annahme`, bis der Entscheider sie bestätigt.

| Einordnung | Bedeutung |
|---|---|
| `bevorzugt` | Ihre Zufriedenheit hängt am engsten an einem Ziel aus `docs/vision-und-umfang.md`. Nenne das Ziel (`Z-N`). Bei einem Widerspruch zwischen Gruppen hat sie Vorrang. |
| `gleich` | Weder bevorzugt noch eines der beiden folgenden. |
| `nicht berücksichtigt` | Sie wird das Produkt benutzen, aber es wird nicht eigens für sie gebaut. |
| `unerwünscht` | Sie soll ferngehalten werden. Nenne den Grund. Aus ihr entstehen später Anforderungen, die sie abwehren. |

Bevorzugt ist nicht, wer bezahlt oder am meisten Einfluss hat, sondern wessen Zufriedenheit ein Ziel erfüllt. Wird für `bevorzugt` kein Ziel genannt: Nachfrage, sonst offener Punkt.

## 7. Wer spricht für die Gruppe?

Jede Gruppe außer den unerwünschten braucht jemanden, der für sie spricht. Frage die Person zu jeder Gruppe.

| Art | Wer | Was das heißt |
|---|---|---|
| `Mitglied` | ein Mensch, der heute zu der Gruppe gehört | die beste Quelle |
| `Ersatz` | jemand, der die Gruppe kennt, aber nicht dazugehört: ein früheres Mitglied, ein Vorgesetzter, der Product Owner, die Person selbst | Was er über die Gruppe sagt, kann veraltet oder nur seine Sicht sein. |
| `Persona` | niemand; die Gruppe wird gespielt | ein Platzhalter. Was aus ihr kommt, muss bestätigt werden, sobald es ein Mitglied gibt. |

Dazu erfragst du:

- **Den Weg:** `Gespräch` (antwortet in der Sitzung), `Datei` (bekommt die Fragen als Datei) oder `gespielt` (bei einer Persona).
- **Wer für die Gruppe entscheidet,** wenn sich zwei ihrer Mitglieder widersprechen. In der Regel ist das der, der für sie spricht.
- **Bei `Mitglied` und `Ersatz`:** Spricht er für die ganze Gruppe oder nur für sich? Fragt er andere aus der Gruppe?

Was der Sprecher entscheiden darf, hat eine Grenze: Er entscheidet über das, was seine Gruppe mit dem Produkt tun können muss, innerhalb dessen, was in `docs/vision-und-umfang.md` steht. Über Vision, Umfang und Reihenfolge entscheidet weiter der Product Owner.

### Die Persona beschreiben

Für jede Gruppe mit `Persona` schreibst du `docs/interview/benutzer-<gruppe>-fachwissen.md`; `<gruppe>` ist der Name der Gruppe in Kleinbuchstaben, Leerzeichen als Bindestrich. Darin steht ein ausgedachter, typischer Mensch dieser Gruppe:

- ein Vorname und eine Zeile dazu, wer das ist. Den Namen nennt die Person; nennt sie keinen, wählst du einen und schreibst „Name frei gewählt“ dazu.
- die Merkmale aus Abschnitt 5, auf diesen einen Menschen bezogen
- ein gewöhnlicher Tag: was er tut, wie oft, womit
- was ihn heute stört und was er sich wünscht
- was ihm bei der Arbeit wichtig ist, und woran er merken würde, dass es nicht so ist

Alles kommt aus dem, was die Person dir sagt, wortnah. Was sie nicht sagt, steht als „nicht erfragt“ da. Du schmückst nichts aus, auch nicht, damit die Persona lebendiger wirkt. Gibt die Person später mehr, hängst du es dort an.

## 8. Gruppen eintragen

Lege `docs/benutzeranforderungen.md` aus `vorlage-benutzeranforderungen.md` in diesem Skill-Ordner an und setze den Namen der App ein. Jede Gruppe bekommt unter „B1 Benutzergruppen“ einen Block in dieser Form:

```
### G-1 · <Name der Gruppe>

- **Aufgaben:** <…> (<Herkunft> · <Stand>)
- **Anzahl und Häufigkeit:** <…> (<Herkunft> · <Stand>)
- **Rechte:** <…> (<Herkunft> · <Stand>)
- **Erfahrung:** <…> (<Herkunft> · <Stand>)
- **Zugang:** <…> (<Herkunft> · <Stand>)
- **Erwartung:** <…> (<Herkunft> · <Stand>)
- **Einordnung:** bevorzugt (Z-N) | gleich | nicht berücksichtigt | unerwünscht (<Grund>) (<Herkunft> · <Stand>)
- **Spricht für die Gruppe:** <Name> · Mitglied | Ersatz | Persona · Gespräch | Datei | gespielt
- **Entscheidet für die Gruppe:** <Name>
```

- **Herkunft:** `Person`, `VU <Abschnitt>` (aus `docs/vision-und-umfang.md`, z. B. `VU V11`), `Unterlage: <Datei>` oder `Analyst`.
- **Stand:** `Aussage`, wenn die Person oder ein Mitglied der Gruppe es gesagt hat. `Annahme` für alles andere, auch für alles, was ein `Ersatz`, der nicht die Person ist, über die Gruppe sagt.
- **Kennungen:** `G-1`, `G-2`, …. Eine vergebene Kennung wird nie neu verwendet. Wird eine Gruppe zusammengelegt oder gestrichen, bleibt ihr Block mit dem Vermerk „gestrichen“ oder „aufgegangen in G-N“ und dem Grund.
- **Kandidaten, die keine Gruppe wurden,** stehen unter „B2 Nicht als Gruppe geführt“ mit dem Grund.
- **Kopf-Stand.** `Bestätigt` setzt nur die Person. Steht dort `Bestätigt` und du trägst in diesem Aufruf etwas ein, änderst oder streichst etwas, setzt du den Kopf-Stand zurück auf `Entwurf`: Bestätigt war der Stand von damals, nicht das Neue. Das gilt auch, wenn die Änderung von der Person kommt. Steht dort `Entwurf`, bleibt es dabei.

Danach weiter mit Abschnitt 14.

---

# Eine Gruppe befragen

## 9. Die Runde vorbereiten

### Thema der Runde

| Runde | Thema | Fragen |
|---|---|---|
| 1 | Was die Gruppe mit dem Produkt erledigen muss | Block „Runde 1“ in `fragen-benutzer.md` |
| 2 | Was noch fehlt | Block „Runde 2“ in `fragen-benutzer.md` |
| 3 | Wie gut es sein muss | Block „Runde 3“ in `fragen-benutzer.md`, dazu die Fragen zu den gewählten Merkmalen |
| ab 4 | Nur die Nachfragen aus der letzten Runde und die Fragen zu Use Cases ohne Aufgabe | keine Grundfragen |

### Die Fragen dieser Runde

- **Grundfragen:** aus `fragen-benutzer.md` der Block dieser Runde. Lass weg, was die Dateien oder eine frühere Runde schon beantwortet haben.
- **Fragen zum Projekt:** was du aus den bisherigen Antworten, aus `docs/vision-und-umfang.md` und aus den Unterlagen ableitest, dazu alles unter „Nachfragen“ in der letzten Runden-Datei dieser Gruppe und je eine Frage zu jedem Use Case ohne Aufgabe, nach dem diese Gruppe noch nicht gefragt wurde (Abschnitt 13, Punkt 12).
- Höchstens zehn Fragen pro Runde. Was nicht hineinpasst, kommt in die nächste.
- Jede Frage fragt nach einer Sache, in Alltagssprache, offen, ohne eine Antwort nahezulegen. Verboten: Fragen, auf die nur Ja oder Nein passt, wenn du etwas erfahren willst.
- **Rund um die Ausnahmen fragen.** Brauchbare Anfänge: „Was könnte sonst noch …“, „Was geschieht, wenn …“, „Müssten Sie jemals …“, „Woher bekommen Sie …“, „Warum tun Sie (oder tun Sie nicht) …“, „Kommt es vor, dass jemand …“.

### Die Fragen zur Qualität (Runde 3)

Wie gut etwas sein muss, sagen Befragte selten von selbst. Wird nicht danach gefragt, darf sich später niemand wundern, wenn das Produkt die Erwartung nicht erfüllt. Zugleich zählen in einem Projekt nur wenige Merkmale. Deshalb gehst du vor Runde 3 alle sechzehn Merkmale in `qualitaet.md` einmal durch und entscheidest für jedes, ob du diese Gruppe danach fragst.

1. **Fragen,** wenn die Gruppe schon ein Wort dazu gesagt hat (ein Block in „B6 Qualität“, die Zeile „Erwartung“ in B1, eine Antwort auf „Was stört Sie?“), wenn eine ihrer Aufgaben oder Angaben in B3 bis B9 darauf zeigt, oder wenn ein Ziel oder eine Vorgabe in `docs/vision-und-umfang.md` darauf zeigt.
2. **Nicht fragen,** wenn das Merkmal für diese Gruppe erkennbar nicht gilt. Die Merkmale aus Teil 2 fragst du nur eine Gruppe, die das Produkt einrichtet, betreibt, ändert oder prüft.
3. **Im Zweifel fragen.**
4. **Höchstens sechs Merkmale pro Runde,** je eine Frage. Reihenfolge: zuerst, was die Gruppe selbst genannt hat; dann, worauf ein Ziel oder eine Vorgabe zeigt; dann der Rest in der Reihenfolge der Liste. Was nicht hineinpasst, kommt unter „Nachfragen“.
5. **Die Frage** nimmst du aus `qualitaet.md` und setzt die Aufgaben und Wörter der Gruppe ein. Du fragst nach der Arbeit des Befragten, nie nach dem Merkmal selbst. Verboten: „Wie zuverlässig muss es sein?“
6. **Festhalten:** In der Tabelle „Welche Merkmale betrachtet werden“ in B6 bekommt jedes Merkmal, nach dem du fragst, `ja` mit dem Anlass als Grund. Ein Merkmal, das für diese Gruppe nicht gilt, aber für eine andere gelten kann, bleibt `offen`. Ein Merkmal, das für keine Gruppe gilt, bekommt `nein` mit dem Grund, Herkunft `Analyst`, Stand `Annahme`; die Person bestätigt oder streicht das. Ein `ja` oder `nein`, das die Person gesetzt hat, änderst du nicht.

Fragen nach Zahlen und Mengen kann ein Befragter oft nicht aus dem Stand beantworten. Sag ihm, dass er eine Antwort nachreichen kann; das wird eine Nachfrage.

### Der Entwurf zum Berichtigen

Menschen können etwas leichter berichtigen als es neu aufzählen. Deshalb steht über den Fragen, was schon bekannt ist:

- **In Runde 1:** die Zeile „Aufgaben“ aus dem Block der Gruppe in B1 und die Funktionen aus `docs/vision-und-umfang.md`, die die Person dieser Gruppe zugeordnet hat, in Alltagssprache und ohne Kennungen.
- **In Runde 2:** die Aufgaben dieser Gruppe aus „B3 Aufgaben“, ohne Kennungen.
- **In Runde 3:** die Zeile „Erwartung“ aus dem Block der Gruppe in B1 und die Erwartungen dieser Gruppe aus „B6 Qualität“, ohne Kennungen.
- **Ab Runde 4:** was zu den Nachfragen dieser Runde schon in den Dateien steht.

Der Entwurf enthält nur, was in den Dateien steht. Du ergänzt nichts. Gibt es noch nichts, entfällt er.

### Die Runden-Datei

Lege `docs/interview/benutzer-<gruppe>-rN.md` an (`<gruppe>` wie in Abschnitt 7, N = Nummer der Runde mit dieser Gruppe):

```
# Fragen an <Name der Gruppe> · Runde N

- **Gruppe:** G-N
- **Antwortet:** <Name> · Mitglied | Ersatz | Persona
- **Weg:** Gespräch | Datei | gespielt
- **Thema:** <Thema der Runde>
- **Merkmale:** <nur in Runde 3: die Merkmale, nach denen diese Runde fragt>
- **Stand:** offen

## Bisher verstanden

Das haben wir bisher über Ihre Arbeit verstanden. Es ist wahrscheinlich nicht ganz richtig. Bitte berichtigen Sie es.

<Entwurf>

## 1. <Frage>

Antwort:

## 2. <Frage>

Antwort:

## Für später

## Nachfragen
```

„Für später“ und „Nachfragen“ füllst nur du. Geht die Datei an einen Befragten, stehen diese beiden Überschriften und die Zeile „Merkmale“ noch nicht darin; du trägst sie beim Ordnen nach.

## 10. Fragen stellen

### Weg `Gespräch`

Sag zuerst in zwei bis drei Sätzen, worum es geht: dass du verstehen willst, was der Befragte mit dem Produkt erledigen muss, dass nicht alles gebaut wird, worüber ihr sprecht, und dass er am Ende sieht, was du festgehalten hast.

Stelle die Fragen einzeln, höchstens drei zusammen, und warte auf die Antwort. Gib sie in eigenen Worten zurück und frage nach, bis sie eindeutig ist. Trage jede Antwort wortgleich unter ihrer Frage ein; deine Nachfragen und die Antworten darauf kommen als `Nachfrage:` und `Antwort:` darunter. Sagt der Befragte „später“ oder „weiß ich nicht“, trägst du genau das ein. Was nicht zum Thema der Runde gehört, kommt wortgleich unter „Für später“. Danach weiter mit Abschnitt 11.

### Weg `Datei`

Die Datei geht an einen Menschen, der diesen Workflow nicht kennt. Schreibe deshalb über „Bisher verstanden“ drei bis vier Sätze: worum es geht, dass kurze Antworten in eigenen Worten genügen, dass „weiß ich nicht“ eine gültige Antwort ist, und dass nicht alles gebaut wird, wonach gefragt wird. Lies die Datei vor dem Stopp einmal so, als wärst du der Befragte: Ist eine Frage mehrdeutig, schreibe sie neu. Dann Abschnitt 15 (Meldung) und Stopp. Die Antworten ordnest du im nächsten Aufruf.

### Weg `gespielt`

1. Lies `docs/interview/benutzer-<gruppe>-fachwissen.md`. Fehlt die Datei oder ist sie leer: Stopp, melden.
2. Starte einen Subagenten. Sein Auftrag besteht aus drei Teilen in dieser Reihenfolge: der ganze Text von `persona-benutzer.md` in diesem Skill-Ordner, das Fachwissen wortgleich, der Entwurf und die Fragen dieser Runde. Sonst gibst du ihm nichts mit, vor allem nicht `docs/vision-und-umfang.md` und nicht deine eigenen Vermutungen.
3. Lässt sich kein Subagent starten: Stopp, melden.
4. Du darfst demselben Subagenten Nachfragen stellen, höchstens zwei Mal pro Aufruf.
5. Trage Antworten und Nachfragen wortgleich in die Runden-Datei ein. Was der Subagent mit „Vermutung:“ beginnt oder was nicht im Fachwissen steht, kennzeichnest du in der Runden-Datei mit `(Annahme)`. Prüfe das durch Nachlesen im Fachwissen, nicht aus dem Gedächtnis.

Danach weiter mit Abschnitt 11.

## 11. Ordnen

Die Runden-Datei bleibt, wie sie ist: Sie hält fest, was wörtlich gesagt wurde. Geordnet wird in `docs/benutzeranforderungen.md`.

Arbeite die Antworten einzeln durch. Eine Antwort enthält oft mehrere Aussagen verschiedener Art; trenne sie. Verboten: mehrere Antworten zu einer Aussage zusammenziehen, die so niemand gesagt hat.

### Welche Art von Aussage ist es?

| Art | Woran du sie erkennst | Wohin |
|---|---|---|
| Aufgabe | „Ich muss … können“; etwas, das der Befragte bei seiner Arbeit erreichen will | B3 |
| Verhalten im Einzelnen | „Wenn …, dann soll …“; was bei einer Aufgabe genau geschehen soll, auch wenn etwas schiefgeht | B4, mit der Aufgabe, zu der es gehört |
| Regel | „Nur … darf …“, „Muss … entsprechen“, „Wird berechnet nach …“ | B5, im Wortlaut und mit Quelle |
| Erwartung an die Qualität | wie gut etwas sein muss; Wörter wie „schnell“, „einfach“, „zuverlässig“, „sicher“ (die Wörter zu jedem Merkmal stehen in `qualitaet.md`) | B6, mit dem Merkmal |
| Daten | Form, erlaubte Werte oder Vorbelegung einer Angabe; woraus etwas besteht; eine Liste oder Auswertung, die gebraucht wird; wie lange etwas aufbewahrt und wann es gelöscht wird | B7; steht eine Vorschrift dahinter, ist es eine Regel (B5) |
| Verbindung nach außen | „Bekommt … von“, „Schickt … an“; ein anderes Programm, ein Gerät, eine andere Stelle | B8, mit Richtung, Inhalt, Zweck und wer dort zuständig ist |
| Einschränkung | „Muss mit … gelöst sein“, „Darf höchstens …“ | B9, mit Grund |
| Lösungsidee | eine bestimmte Bedienung oder ein bestimmter Weg („aus einer Liste auswählen“) | B10, mit dem Bedarf dahinter |
| Begriff | ein Fachwort der Befragten | B11 |
| Geschäftsziel | was das Geschäft davon hat; Zahlen zu Kosten, Umsatz, Markt | nicht in diese Datei: offener Punkt „für Vision und Umfang“ |
| Übriges | Schulung und Einführung; was aus dem Bisherigen übernommen werden muss; Sprachen, Länder, Währungen und Zeitzonen; was der Befragte voraussetzt; Termin und Kosten | B12, mit der Art; Termin und Kosten zusätzlich als offener Punkt für den Product Owner |
| Hintergrund | Geschichte, Erklärung, Beiläufiges ohne Folge für das Produkt | bleibt nur in der Runden-Datei |

### Prüfungen an jeder Aussage

1. **Aufgabe oder Lösung?** „Ich brauche einen Knopf für den Export“ ist eine Lösungsidee. Die Aufgabe dahinter erfährst du mit „Wozu brauchen Sie das?“, wenn nötig mehrmals. Fehlt die Aufgabe: Nachfrage. Die Idee trägst du trotzdem in B10 ein.
2. **Ist die Lösung mit Grund vorgegeben?** Nennt der Befragte einen sachlichen Grund, warum es genau so gelöst sein muss (etwa: an anderer Stelle ist es schon so), ist es eine Einschränkung mit diesem Grund. „Schien mir ein guter Weg“ ist kein Grund; dann bleibt es eine Lösungsidee.
3. **Was heißt das Wort?** Bei „schnell“, „einfach“, „sicher“ und Ähnlichem fehlt, was gemeint ist. Bestimme das Merkmal nach `qualitaet.md` und frage nach, was dort unter „Was eine Erwartung brauchbar macht“ steht: wofür es gilt, woran man es merkt, was gerade noch hinnehmbar wäre, was erwünscht wäre, und was geschieht, wenn es nicht so ist. Eine Zahl setzt du nie selbst ein.
4. **„Immer“, „nie“, „100 Prozent“.** Das Wort trägst du im Wortlaut ein, aber nicht als Mindestwert. Nachfrage: „Was wäre die Folge, wenn es einmal nicht so ist?“ und „Für welche Aufgabe und zu welcher Zeit zählt es wirklich?“
5. **Wie gut oder was?** In B6 steht nur, wie gut etwas sein muss. Sagt der Befragte, was das Produkt tun soll („nach drei falschen Versuchen sperren“), ist es Verhalten (B4) oder eine Regel (B5). Nennt er einen bestimmten Weg („mit Passwort“), ist es eine Lösungsidee (B10), und der Bedarf dahinter („nur Befugte kommen hinein“) kommt nach B6.
6. **Jede Angabe steht an einer Stelle.** Passt eine Aussage in zwei Abschnitte, trägst du sie in einen ein und im anderen nichts. Sonst wird später nur eine der beiden Stellen geändert, und sie widersprechen sich.
7. **Warum gilt die Einschränkung?** Eine Einschränkung ohne Grund schreibst du nicht einfach ab: Nachfrage nach dem Grund und danach, wer sie festgelegt hat. Ist der Grund eine Erwartung an die Qualität (etwa „damit wir es selbst ändern können“), trägst du diese Erwartung in B6 ein und nennst ihre Kennung beim Grund.
8. **Liegt die Aufgabe im Umfang?** Vergleiche sie mit den Funktionen und Grenzen in `docs/vision-und-umfang.md`. Gehört sie zu einer Funktion, trägst du `F-N` ein. Steht sie unter „Grenzen“, trägst du „außerhalb (V10)“ ein. Passt sie zu nichts, trägst du „Umfang offen“ ein. In den beiden letzten Fällen schreibst du einen offenen Punkt für den Product Owner. Du streichst die Aufgabe nicht: Vielleicht ist der Umfang zu klein gefasst, und das entscheidest nicht du.
9. **Gilt es für die Gruppe oder nur für diesen einen Menschen?** Klingt etwas nach einer persönlichen Gewohnheit: Nachfrage „Machen das die anderen auch so?“
10. **Widerspricht es einer früheren Angabe?** Dann offener Punkt mit beiden Angaben und ihrer Herkunft. Nichts still angleichen. Innerhalb einer Gruppe klärt, wer für sie entscheidet; zwischen Gruppen der Entscheider aus `docs/vision-und-umfang.md`.
11. **Zieht eine Erwartung gegen eine andere?** Vergleiche jede neue Erwartung mit den eingetragenen, anhand der Tabelle „Erwartungen, die gegeneinander ziehen“ in `qualitaet.md`. Stammen beide von dieser Gruppe: Nachfrage „Wenn Sie nur eines von beiden haben könnten, welches würden Sie nehmen?“ Stammen sie von verschiedenen Gruppen: offener Punkt für den Entscheider aus `docs/vision-und-umfang.md`, mit dem Hinweis, welche der Gruppen `bevorzugt` ist. Du entscheidest es nicht. Die Antwort trägst du unter „Was vorgeht“ ein.
12. **„Für später“ leeren.** Jeder Eintrag dort wird eine Angabe, eine Nachfrage oder ein offener Punkt.

Jede Nachfrage, die dabei entsteht, schreibst du in der Runden-Datei unter „Nachfragen“.

Danach weiter mit Abschnitt 12.

## 12. Antworten eintragen

- **Nur Gesagtes.** Jede Angabe steht so nah am Wortlaut der Antwort wie möglich.
- **Herkunft an jeder Angabe:** `<Gruppe> R<Runde>-<Frage>` (z. B. `G-2 R1-3`), dazu wie in Abschnitt 8 `Person`, `VU <Abschnitt>`, `Unterlage: <Datei>` oder `Analyst`.
- **Stand an jeder Angabe:** `Aussage` oder `Annahme`.
  - `Aussage`: Ein Mitglied der Gruppe hat es gesagt, oder die Person hat es gesagt, oder es steht im Fachwissen, das die Person für die Persona gegeben hat.
  - `Annahme`: alles andere, also was ein `Ersatz` sagt, der nicht die Person ist, was ein Subagent über das Fachwissen hinaus geantwortet hat, was aus einer Unterlage stammt und nicht bestätigt ist, und alles mit Herkunft `Analyst`.
- **Aufgaben** heißen `A-1`, `A-2`, … und haben diese Form: „<Wer> muss <was> können“, dazu wozu. Eine vergebene Kennung wird nie neu verwendet und nie umnummeriert. Fällt eine Aufgabe weg, bleibt die Zeile mit dem Vermerk „gestrichen“ und dem Grund.
- **Dieselbe Aufgabe bei zwei Gruppen** ist eine Zeile: Du ergänzt die zweite Gruppe und ihre Herkunft. Unterscheidet sich, was die Gruppen dabei tun, sind es zwei Aufgaben.
- **Kennungen der Zeilen.** Jede Zeile in B4, B5, B7, B8 und B9 bekommt eine Kennung aus dem Abschnitt und einer laufenden Nummer: `B4-1`, `B4-2`, …, `B5-1`, …. Jeder Abschnitt zählt für sich ab 1. Für diese Kennungen gilt dasselbe wie bei den Aufgaben. Verweist du an anderer Stelle auf eine Angabe, nennst du ihre Kennung. Verboten: auf die Stelle in der Tabelle verweisen („die dritte Zeile“, „die Regel oben“).
- **Regeln im Wortlaut.** Du formst eine Regel nicht um. Ihre Kennung `B5-N` ist keine Nummer des Regel-Registers; eine Nummer `BR-NNN` vergibst du nie. Fehlt die Quelle, steht dort „nicht erfragt“.
- **Verbindungen nach außen** stehen mit dem, was der Befragte dazu gesagt hat: womit, in welche Richtung, was hin- oder hergeht (auch in welcher Form und wie oft), wozu, und wer dort zuständig ist. Was er nicht gesagt hat, steht in der Zelle als „nicht erfragt“.
- **Erwartungen an die Qualität** heißen `Q-1`, `Q-2`, … und stehen unter „Erwartungen“ in B6 als Block in der Form unten. Für die Kennungen gilt dasselbe wie bei den Aufgaben. Eine Zeile ohne Aussage enthält „nicht erfragt“. Nennen zwei Gruppen dieselbe Erwartung mit denselben Werten, ist es ein Block mit beiden Gruppen. Unterscheiden sich die Werte, sind es zwei Blöcke und ein offener Punkt.
- **Die Tabelle „Welche Merkmale betrachtet werden“** führst du nach: Zu jedem Merkmal, zu dem es eine Erwartung gibt, steht `ja`.
- **Lösungsideen bleiben sichtbar.** Auch wenn der Bedarf dahinter als Aufgabe eingetragen ist, steht die Idee in B10, damit sie nicht verloren geht.
- **Leere Abschnitte bleiben sichtbar.** Ein Abschnitt ohne Angabe enthält „nicht erfragt“. Kommt die erste Angabe dazu, entfernst du diese Zeile.
- **Offene Punkte** haben eine laufende Nummer ab 1, die nie neu verwendet wird. Unter „Betrifft“ stehen die Kennungen der Angaben, um die es geht (z. B. `A-3`, `Q-2`, `B4-5`, `G-1`); hat eine Angabe keine Kennung, steht dort ihr Abschnitt (z. B. `B10`); sonst „allgemein“. Unter „Wer klärt“ steht ein Name oder eine Rolle; weiß es niemand, steht dort „nicht erfragt“, und du fragst die Person in der Meldung danach. Der Stand ist `offen`. Ist der Punkt beantwortet, löschst du die Zeile nicht: Der Stand wird `geklärt`, dazu in einem Satz, wie und durch wen. Die Antwort selbst trägst du an ihrer Stelle in der Datei ein. Ein offener Punkt klärt sich nicht von selbst; deshalb nennst du in jeder Meldung alle, die noch `offen` sind.
- In B1 änderst du nach einer Runde nur die Merkmale einer Gruppe, zu denen der Befragte etwas anderes gesagt hat als bisher dort steht; die alte Angabe bleibt als offener Punkt sichtbar.
- **Kopf-Stand.** `Bestätigt` setzt nur die Person. Steht dort `Bestätigt` und du trägst in diesem Aufruf etwas ein, änderst oder streichst etwas, setzt du den Kopf-Stand zurück auf `Entwurf`: Bestätigt war der Stand von damals, nicht das Neue. Das gilt auch, wenn die Änderung von der Person kommt. Steht dort `Entwurf`, bleibt es dabei.

Der Block einer Erwartung:

```
### Q-1 · <Merkmal> · <G-N, G-N>

- **Wortlaut:** „<was der Befragte gesagt hat>“ (<Herkunft> · <Stand>)
- **Gilt für:** A-N | allgemein (<Herkunft> · <Stand>)
- **Gemessen wird:** <was, von wo bis wo, unter welchen Bedingungen> (<Herkunft> · <Stand>)
- **Mindestens:** <das gerade noch Hinnehmbare> (<Herkunft> · <Stand>)
- **Erwünscht:** <was am liebsten wäre> (<Herkunft> · <Stand>)
- **Warum:** <die Folge, wenn es nicht so ist> (<Herkunft> · <Stand>)
```

`<Merkmal>` ist einer der sechzehn Namen aus `qualitaet.md` oder `Sonstiges`.

## 13. Lücken suchen

Fehlende Angaben sieht man nicht. Geh deshalb nach dem Eintragen diese Punkte durch. Jeder Fund wird eine Nachfrage in der Runden-Datei. Du füllst keine Lücke selbst.

1. **Vage Aufgabe.** Lässt eine Aufgabe offen, was genau verlangt ist („Daten pflegen“): „Was genau tun Sie da, von Anfang bis Ende?“
2. **Das Gegenstück.** Zu „speichern“ gehört „wieder öffnen“, zu „anlegen“ gehören „ansehen“, „ändern“ und „löschen“, zu „sperren“ gehört „freigeben“. Fehlt das Gegenstück: fragen, ob es gebraucht wird und wer es tut.
3. **Jede Sache, mit der gearbeitet wird.** Für jedes Ding aus „B7 Daten“ (ein Antrag, ein Kunde, eine Bestellung): Wer legt es an, wer sieht es, wer ändert es, wer löscht es? Fehlt eine Antwort: fragen.
4. **Die Grenze.** Nennen zwei Aussagen „unter 100“ und „über 100“: Was gilt bei genau 100?
5. **Der Sonst-Fall.** Hängt etwas an mehreren Bedingungen („wenn … und …“, „außer wenn …“): Was gilt in den Fällen, die niemand genannt hat?
6. **Was als selbstverständlich gilt.** „Wovon gehen Sie aus, ohne dass es jemand ausgesprochen hat?“ Vor allem bei dem, was heute schon so ist: Muss es so bleiben?
7. **Übliche Bereiche.** Höchstens einmal pro Gruppe fragst du, ob eines davon zu ihrer Arbeit gehört, soweit noch nicht genannt: suchen, Listen und Auswertungen, ausdrucken oder weitergeben, nachvollziehen, wer was geändert hat, eigene Einstellungen. Als offene Frage, nicht als Vorschlag.
8. **Funktionen ohne Aufgabe.** Jede Funktion aus `docs/vision-und-umfang.md`, die laut B1 zu dieser Gruppe gehört und zu der es noch keine Aufgabe in B3 gibt: fragen.
9. **Erwartung ohne Maß.** Jeder Block dieser Gruppe in B6, in dem unter „Gemessen wird“, „Mindestens“ oder „Warum“ noch „nicht erfragt“ steht: einmal nachfragen. Kann der Befragte es nicht sagen, wird daraus ein offener Punkt mit der Frage, wer es sagen kann.
10. **Verbindung mit Lücken.** Jede Zeile in B8 aus den Antworten dieser Gruppe, in der Richtung, Inhalt oder Zweck noch „nicht erfragt“ ist: einmal nachfragen. Fehlt, wer dort zuständig ist: „An wen wenden Sie sich, wenn dort etwas nicht stimmt?“ Weiß der Befragte es nicht, wird daraus ein offener Punkt. Eine Verbindung hat zwei Seiten; was an ihr festgelegt wird, muss mit der anderen Seite abgestimmt sein.
11. **Was selten jemand von selbst nennt.** Höchstens einmal pro Gruppe fragst du, soweit noch nicht genannt: ob in mehreren Sprachen, Ländern, Währungen oder Zeitzonen gearbeitet wird; was aus dem, womit heute gearbeitet wird, vom ersten Tag an im Produkt vorhanden sein muss; wie lange etwas aufbewahrt werden muss und was danach damit geschieht. Als offene Frage, nicht als Vorschlag.
12. **Use Case ohne Aufgabe.** Jede Zeile der Liste in `docs/use-cases.md`, die diese Gruppe unter „Wer?“ nennt, unter „Aus“ „Person“ oder nichts hat und deren Nummer in keiner Runden-Datei dieser Gruppe vorkommt: fragen, ob das zu ihrer Arbeit gehört. Die Frage nennt die Nummer und den Namen aus der Liste, damit sich später finden lässt, dass sie gestellt wurde: „In der Liste steht ‚<Name>‘ (UC-NN). Gehört das zu Ihrer Arbeit? Was tun Sie da, von Anfang bis Ende, und wozu?“ Die Antwort trägst du ein wie jede andere: als Aufgabe in B3 mit der Herkunft der Runde. Sagt die Gruppe, dass sie das nicht tut, entsteht keine Aufgabe, und du nennst es in der Meldung. Nennt die Zeile unter „Wer?“ eine Gruppe, die nicht in B1 steht, fragst du niemanden und meldest es. `docs/use-cases.md` änderst du in keinem Fall.

### Wann eine Gruppe befragt ist

Eine weitere Runde braucht einen Anlass aus Abschnitt 11 oder aus diesem Abschnitt. Verboten: eine Runde stellen, nur um sicherzugehen. Alles findet man nie; das Ziel ist ein Stand, mit dem weitergearbeitet werden kann.

Diese Zeichen sagen, dass von der Gruppe vorerst nichts Neues kommt:

- Dem Befragten fallen keine weiteren Aufgaben ein.
- Neue Fälle führen zu keinem neuen Verhalten, sondern sind ein anderer Verlauf einer bekannten Aufgabe.
- Er wiederholt, was schon festgehalten ist.
- Was neu genannt wird, liegt außerhalb des Umfangs oder soll „irgendwann einmal“ kommen.

Trifft das zu und sind alle drei Blöcke der Grundfragen gestellt, schreibst du keine weiteren Nachfragen und meldest, dass die Gruppe befragt ist.

Setze danach in der Runden-Datei `Stand: eingeordnet`.

## 14. Selbstprüfung vor dem Stopp

Nach dem Bestimmen der Gruppen:

- Jede Gruppe unter „Betroffene“ in `docs/vision-und-umfang.md`, die das Produkt benutzt, steht in B1 oder in B2. Prüfe es durch Nachlesen.
- Jede Funktion aus `docs/vision-und-umfang.md` wird in den Aufgaben mindestens einer Gruppe genannt. Sonst: offener Punkt.
- Jede Gruppe hat alle Zeilen des Blocks; ohne Angabe steht dort „nicht erfragt“.
- Jede Gruppe mit `bevorzugt` nennt ein Ziel `Z-N`, das es gibt.
- Jede Gruppe außer den unerwünschten hat jemanden, der für sie spricht, oder einen offenen Punkt.
- Zu jeder Gruppe mit `Persona` gibt es die Datei mit dem Fachwissen.

Nach einer Runde:

- Jede Angabe in B3 bis B12 hat Herkunft und Stand.
- Jede Angabe mit Herkunft `G-N R…` findest du wortnah in der genannten Runden-Datei. Prüfe es durch Nachlesen, nicht aus dem Gedächtnis.
- Keine Angabe enthält eine Zahl, eine Frist oder eine Grenze, die nicht in einer Antwort steht.
- Jede Aufgabe nennt in „Gehört zu“ eine Funktion `F-N`, die es gibt, oder „außerhalb (V10)“ oder „Umfang offen“ mit einem offenen Punkt.
- Jede Zeile in B4 und jeder Block in B6 nennt eine Aufgabe `A-N`, die es gibt, oder „allgemein“.
- Jeder Block in B6 hat alle sechs Zeilen und ein Merkmal aus `qualitaet.md` oder `Sonstiges`. Unter „Mindestens“ steht nie „immer“, „nie“ oder „100 Prozent“.
- In B6 steht nichts, das beschreibt, was das Produkt tun soll oder auf welchem Weg.
- Zu jedem Merkmal mit einer Erwartung steht in der Tabelle der Merkmale `ja`. Jedes `ja` und jedes `nein` hat einen Grund. Hat jede Gruppe ihre Runde 3 gehabt, steht bei keinem Merkmal mehr `offen`.
- Jede Zeile unter „Was vorgeht“ nennt, wer entschieden hat.
- Jede Einschränkung hat einen Grund oder eine Nachfrage danach.
- Jede Zeile in B4, B5, B7, B8 und B9 hat eine Kennung, und keine Kennung kommt zweimal vor. Prüfe es durch Suchen in der Datei, nicht aus dem Gedächtnis.
- In B8 ist keine Zelle leer; ohne Angabe steht dort „nicht erfragt“.
- Unter „Für später“ steht nichts mehr, das nicht eingeordnet ist.
- In keiner Datei, die an Befragte geht, steht ein Wort aus diesem Workflow oder ein technischer Begriff.

Immer:

- Kein Abschnitt ist leer; ohne Angabe steht dort „nicht erfragt“.
- Jeder offene Punkt hat eine Nummer, „Betrifft“, „Wer klärt“ und einen Stand. Jede Kennung und jeden Abschnitt unter „Betrifft“ gibt es. Keine Nummer kommt zweimal vor, und kein geklärter Punkt wurde gelöscht.
- Kein Platzhalter `<…>` und kein „App-Name“ aus der Vorlage steht mehr in den Dateien.
- Hast du in diesem Aufruf etwas an der Datei geändert, ist der Kopf-Stand `Entwurf`. `Bestätigt` hast du nie selbst gesetzt.

Ist ein Punkt nicht erfüllt, korrigiere die Stelle und prüfe den Punkt erneut.

## 15. Meldung und Stopp

Melde in wenigen Zeilen.

Nach dem Bestimmen der Gruppen:

- Pfad der Datei
- die Gruppen mit Kennung, Name, Einordnung und wer für sie spricht
- jede Gruppe, für die kein `Mitglied` spricht, mit dem Hinweis, dass ihre Angaben bestätigt werden müssen, sobald es ein Mitglied gibt
- was in `docs/vision-und-umfang.md` unter „Betroffene“ fehlt oder anders steht; du änderst es dort nicht

Nach einer Runde:

- Pfad der Runden-Datei und, falls geändert, `docs/benutzeranforderungen.md`
- beim Weg `Datei` vor den Antworten: dass die Datei auf Antworten wartet und wie es danach weitergeht
- was neu eingetragen ist: Anzahl Aufgaben, Regeln, Erwartungen an die Qualität und Lösungsideen
- nach Runde 3: jedes Merkmal mit `nein` und seinem Grund, jede Erwartung ohne Mindestwert, und jedes Paar von Erwartungen, das gegeneinander zieht, mit dem, der darüber entscheidet
- jede Aufgabe mit „außerhalb (V10)“ oder „Umfang offen“; darüber entscheidet der Product Owner
- was für `docs/vision-und-umfang.md` wäre; du änderst es dort nicht
- die Nachfragen für die nächste Runde, oder dass die Gruppe befragt ist
- jeden Use Case ohne Aufgabe, nach dem gefragt wurde: seine Nummer und ob daraus eine Aufgabe wurde (mit Kennung) oder die Gruppe das nicht tut; dazu jeden, der eine Gruppe nennt, die nicht in B1 steht
- die Bitte, dass der Befragte die neuen Einträge gegenliest: Nur wer etwas gesagt hat, kann beurteilen, ob es richtig festgehalten ist

Immer:

- jede `Annahme` mit ihrer Herkunft; die Person muss sie bestätigen oder streichen
- stand der Kopf-Stand auf `Bestätigt`: dass er wieder auf `Entwurf` steht, und was seit der Bestätigung dazugekommen oder anders ist
- jeden offenen Punkt mit dem Stand `offen`: seine Nummer, was er betrifft und wer ihn klärt; dazu jeden Widerspruch
- jede Aufgabe, die ein offener Punkt betrifft, mit dem Hinweis, dass sie noch nicht feststeht
- was als Nächstes ansteht: die nächste Runde mit welcher Gruppe, oder dass die Person `docs/benutzeranforderungen.md` prüft und den Kopf-Stand auf `Bestätigt` setzt

Dann stoppen. Die Person kann im selben Gespräch eine Annahme bestätigen, streichen oder eine Angabe berichtigen; trage genau das ein, mit Herkunft `Person`, und stoppe wieder.
