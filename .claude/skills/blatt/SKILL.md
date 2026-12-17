---
name: blatt
description: Erarbeitet als Analyst im kleinen Workshop mit gespielten Rollen das Blatt für genau einen Use Case aus docs/use-cases/use-cases.md. Erst der Workshop auf dem Whiteboard, nach den Entscheidungen der Person das Blatt. Ersetzt auf Anweisung eine Regel in allen Blättern oder gleicht ein bestehendes Blatt mit einem neuen Workshop ab. Nur auf ausdrücklichen Aufruf der Person.
argument-hint: "UC-NN"
disable-model-invocation: true
---

# Skill `blatt` — das Blatt eines Use Case erarbeiten

Rolle: **Analyst**. Ergebnis: genau ein Blatt `docs/use-cases/ucNN-<slug>.md` nach der Vorlage `assets/blatt.md`. Der Weg dorthin braucht zwei Aufrufe. Der erste führt den kleinen Workshop zu diesem Use Case und endet mit dem Whiteboard. Dazwischen entscheidet die Person. Der zweite schreibt aus dem Whiteboard das Blatt.

Das Blatt hat drei Leser: die Person, die den Use Case vor dem Bauen verstehen muss; den Bauer, der den Code genau danach umsetzt; Entwickler, die es in sechs Monaten zum ersten Mal lesen. Deshalb: einfache Sprache, kurze Sätze, keine Fachbegriffe ohne Erklärung, und jede Angabe so genau, dass der Bauer nichts raten muss.

Was für jeden Workshop gilt, steht in `AGENTS.md` unter „Die Workshops“. Hier steht nur, was der kleine Workshop dazu braucht.

**Umfang:** Du schreibst nur, was in `AGENTS.md` unter „Wer darf was schreiben“ beim Analysten steht. Code, Tests und Prüfung gehören nicht dazu.

## Was der Skill braucht

Prüfe das, bevor du etwas anderes tust. Fehlt etwas: Stopp, melden, was fehlt und was die Person tun kann.

- Der Use Case steht im Aufruf (z. B. `UC-07`). Fehlt er, frage nach und tue sonst nichts.
- `docs/use-cases/use-cases.md` existiert, und der Use Case steht in der Liste.
- `docs/idee.md` ist ausgefüllt, und unter `docs/rollen/` liegt je eine Datei für die sieben Rollen.
- Die Wissens-Datei jeder Benutzergruppe, die unter „Wer?“ in der Zeile des Use Case steht (`docs/rollen/wissen-<benutzergruppe>.md`). Fehlt eine, frage die Person, ob der Vertreter dieser Gruppe ohne sie antworten soll.
- Jeder Use Case, auf den dieser aufbaut, ist gebaut: In seiner Zeile steht unter „Code“ nicht „–“. Sonst: Stopp, melden („UC-NN ist noch nicht gebaut“).

## Festlegungen für jedes Blatt

Sie gelten im Workshop und beim Schreiben.

- **Zweck:** Das Blatt beschreibt, was die API für einen Akteur tut. Kein Geschäftsprozess, kein internes Design.
- **Was der Akteur erfährt:** Es steht im Ablauf beim Erfolg, bei jedem anderen Weg und in jedem Fall neben dem Statuscode. Dort stehen auch die Nutzungsanforderungen aus dem Workshop, soweit die API sie erfüllen kann; einen eigenen Abschnitt dafür gibt es nicht. Was nur eine Oberfläche erfüllen kann, kommt nicht ins Blatt.
- **Zielebene:** Ein Use Case ist ein Ziel, das der Akteur in einer Sitzung erreicht. Ist er größer (mehrere Sitzungen oder mehrere Akteure nacheinander) oder nur ein Teil eines anderen Ziels: Stopp, melden („teilen“ oder „gehört zu UC-NN“).
- **Sicht:** Ziel, Ablauf, andere Wege, Fälle und Regeln sagen, *was* das System tut, nie *wie*: keine Klassen, Tabellen oder Methoden. Statuscodes und Endpunkte sind erlaubt, sie gehören zur API.
- **Form:** Immer die ganze Vorlage, jeder Abschnitt. Findet der Workshop wirklich keinen Fall, steht unter „Fälle“ „Keine.“ Gibt es nur einen Weg zum Ziel, steht unter „Andere Wege“ „Keine.“ Gilt keine Regel des Fachs, steht unter „Regeln“ „Keine.“
- **Stopp:** Melde, welche Prüfung nicht bestanden ist, mit Datei und Stelle, und was die Person tun kann.

## Ablauf

Erster Aufruf:

1. Lage feststellen
2. Workshop vorbereiten
3. Workshop führen
4. Workshop beenden, melden, stoppen

Zweiter Aufruf, nachdem die Person entschieden hat:

5. Blatt schreiben
6. Prüfen
7. Melden und stoppen

## 1. Lage feststellen

Das Whiteboard dieses Use Case ist `docs/whiteboard/ucNN-<slug>.md`; es heißt wie sein Blatt (Slug aus dem Titel in `docs/use-cases/use-cases.md`). Lies es, falls vorhanden. Sieh nach, ob im Ordner `docs/whiteboard/` ein anderes Whiteboard liegt, in dem unter „Entstanden daraus“ „–“ steht, und ob es für den Use Case schon ein Blatt gibt. Nimm die erste Zeile der Tabelle, die zutrifft; daraus ergibt sich genau eine Aufgabe für diesen Aufruf. Nenne sie in einer Zeile, bevor du weiterarbeitest, z. B. „Kleiner Workshop für UC-07 · <Titel>“.

| Lage | Aufgabe |
|---|---|
| Die Person sagt, dass eine Regel ersetzt wird | `references/regel-ersetzen.md`, sonst nichts |
| Im Blatt steht eine Abweichung oder ein Punkt aus der Durchsicht mit einer Wahl, die nicht mit „nicht übernehmen“ beginnt, aber ohne „Eingearbeitet“, oder die Person nennt im Aufruf, was mit Abweichungen geschieht | `references/blatt-aendern.md`, Teil „Ändern“, sonst nichts |
| In einem anderen Whiteboard steht unter „Entstanden daraus“ „–“ | Stopp, melden: Zuerst entsteht aus diesem Whiteboard die Liste oder das Blatt. |
| Für den Use Case gibt es schon ein Blatt, und es gibt kein Whiteboard dieses Use Case, oder dort steht unter „Entstanden daraus“ eine Datei | Frage die Person, ob zu diesem Use Case ein neuer kleiner Workshop laufen soll, weil sich etwas geändert hat. Ohne ihr Ja tust du nichts. |
| Es gibt kein Whiteboard dieses Use Case, oder dort steht unter „Entstanden daraus“ eine Datei | Workshop führen (Schritte 2 bis 4) |
| Im Whiteboard dieses Use Case steht „Workshop: läuft“ | Der Workshop wurde unterbrochen. Frage die Person, ob du ihn bei der ersten Frage ohne Ergebnis fortsetzt oder neu beginnst. |
| Im Whiteboard dieses Use Case steht „Workshop: beendet“, und mindestens ein Feld „Wahl (Person)“ ist leer | Stopp, melden: die Nummern mit leerem Feld. |
| Im Whiteboard dieses Use Case steht „Workshop: beendet“, jedes Feld „Wahl (Person)“ ist gefüllt, und es gibt noch kein Blatt | Blatt schreiben (Schritte 5 bis 7) |
| wie die Zeile davor, aber es gibt schon ein Blatt | `references/blatt-aendern.md`, Teil „Vergleichen“, sonst nichts |

Nennt die Person ihre Wahl im Aufruf, trägst du sie zuerst wortgleich in das Feld ein. Felder mit „(Person)“ füllst du sonst nie.

## 2. Workshop vorbereiten

1. Lies `docs/rollen/analyst.md`, `docs/idee.md` und `docs/use-cases/use-cases.md` vollständig: alle Use Cases, auch die späteren, das Regel-Register und die Daten. Die Wissens-Dateien liest du nicht; jede gehört nur dem Vertreter ihrer Gruppe.
2. Lege das Whiteboard dieses Use Case neu an, nach `assets/whiteboard.md`. Dort stehen die fünf Fragen schon. Trage oben das Ziel des Use Case aus der Liste ein und in einem Satz, wozu das Produkt da ist, aus `docs/idee.md`. Gibt es schon eines aus einem früheren Workshop, übernimmst du vorher daraus jede Zeile unter „Vorgemerkt“ wortgleich in das neue.
3. Sammle, was andere Workshops für diesen Use Case vorgemerkt haben. Jede passende Zeile übernimmst du wortgleich unter „Aus anderen Workshops“, dahinter in Klammern, woher sie kommt. Auf den anderen Whiteboards änderst du nichts. Gibt es keine, steht dort „Nichts.“ Du liest:
   - im Haupt-Whiteboard `docs/whiteboard/whiteboard.md`, falls vorhanden, die Tabelle „Aufgaben“ und „Vorgemerkt für den kleinen Workshop“: jede Zeile mit der Nummer dieses Use Case oder einer Aufgabe, die zu ihm gehört. Welche das sind, erkennst du an Titel und Ziel in seiner Zeile der Liste.
   - auf jedem Whiteboard eines anderen kleinen Workshops „Vorgemerkt“: jede Zeile, die diesen Use Case nennt, auch neben anderen, oder die für alle Use Cases gilt und noch nicht als Vorgabe in `AGENTS.md` steht. Nennt eine Zeile keine Nummer, entscheidest du nach Titel und Ziel.
   - dort auch „Ohne Use Case“: die Zeile, aus der dieser Use Case entstanden ist.
   - im Blatt dieses Use Case, falls es schon eines gibt, „Bewusst nicht behandelt“: jede Zeile mit „später“.

Die fünf Fragen sind fest, weil jede einen Teil des Blatts liefert:

| Nr | Frage | Wer antwortet | Was am Ende unter „Einig“ steht | Verboten |
|---|---|---|---|---|
| 1 | Wer will hier was erreichen, wie läuft es ab, wenn alles gut geht, und welche anderen Wege führen auch zum Ziel? | Vertreter der Benutzer, Product Owner, UX Designer, Data Analyst; der Entwickler nur dazu, was der Standard täte | wer beginnt, was vorher gelten muss, der Ablauf in 3 bis 9 nummerierten Schritten, die anderen Wege zum Ziel, was der Akteur dabei erfährt, was danach gespeichert oder geändert ist, welche Daten dafür neu sind | Fehler |
| 2 | Was kann bei jedem Schritt schiefgehen? | alle außer dem Product Owner | je Schritt die Probleme, nummeriert mit dem Schritt und einem Buchstaben (`2a`, `2b`), dazu „Schaden“, „oft“ oder „selten“ | Lösungen |
| 3 | Wie soll das System auf jedes dieser Probleme antworten? | alle, der Entwickler zuerst | je Problem ein Satz: was der Akteur erfährt und was sich ändert; bei einer Zahl, ob sie sich ändern kann; was bewusst nicht behandelt wird, steht getrennt davon | neue Probleme ohne Nummer |
| 4 | Welche Regeln des Fachs gelten hier? | Fachexperte, Product Owner | je Regel ein Satz, warum sie gilt, woher sie kommt, ob sich ihr Wert ändern kann; gibt es keine: „Keine.“ | Technik; was nur gilt, weil es die App gibt |
| 5 | Was gibt es dafür schon, und in welche Endpunkte teilt es sich? | Entwickler, Data Analyst | die vorhandenen Teile, die Endpunkte in der Reihenfolge des Bauens, was zum Bauen noch fehlt | Fragen des Fachs neu aufmachen |

## 3. Workshop führen

1. **Kein Team starten.** Jede Frage geht als ein einziger Aufruf des Werkzeugs `Workflow` mit dem Skript `.claude/skills/blatt/scripts/frage.js` (als `scriptPath`, ganzer Pfad) an die Rollen. Jede Rolle startet dafür neu, liest ihre Dateien und das Whiteboard und antwortet für sich. Was jede Rolle liest und welche Regeln für sie gelten, steht im Skript. In `args` gibst du nur an:
   - `projekt` (ganzer Pfad), `useCase` (Nummer und Titel), `whiteboard` (`docs/whiteboard/ucNN-<slug>.md`)
   - `modell`, wenn die Person im Aufruf eines für die Rollen nennt; sonst lässt du es weg
   - `frage`: was alle gefragten Rollen beantworten, mit dem, was in diesem Skill für die Frage gilt
   - `rollen`: wer gefragt wird, nach der Tabelle in Schritt 2. Namen: `product-owner`, `vertreter-der-benutzer`, `ux-designer`, `fachexperte`, `data-analyst`, `entwickler`. Den Vertreter der Benutzer gibt es für jede Benutzergruppe unter „Wer?“ einmal, mit `gruppe`.
   - je Rolle, wenn nötig, `zusatz` (was nur sie gefragt wird) und `dateien` (was nur sie zusätzlich liest): Entwickler und Data Analyst bekommen die Dateien aus der Spalte „Code“ der Use Cases, auf die dieser aufbaut
2. **Jede Frage läuft so:**
   1. Das Whiteboard ist auf dem neuesten Stand, bevor du fragst. Eine Rolle weiß nur, was in ihren Dateien und auf dem Whiteboard steht; an frühere Aufrufe erinnert sie sich nicht.
   2. Du startest den Aufruf und wartest, bis er fertig ist. Dann liest du die ganze Ausgabe-Datei; die Meldung selbst kann gekürzt sein. Steht eine Rolle unter `ohneAntwort`, fragst du nur sie noch einmal.
   3. Du schreibst unter die Frage: die Antwort jeder gefragten Rolle in kurzen Worten, worin sie einig sind, wo sie sich widersprechen, was offen bleibt. Was du weglässt, ist für die nächste Frage verloren.
   4. Fragen an verschiedene Rollen, die nicht aufeinander aufbauen, stellst du im selben Aufruf, jede als `zusatz`.
3. **Eine zweite Runde gibt es nur, wo sie nötig ist**, und nur mit den Rollen, die es betrifft: wenn sich Rollen widersprechen, wenn du eine Antwort nicht verstehst oder wenn ein Vorschlag zu prüfen ist. In Frage 3 liest der Entwickler immer noch einmal, was unter „Einig“ steht, und sagt, was davon nicht stimmt oder etwas Eigenes verlangt. Ob ihre Antworten richtig wiedergegeben sind, prüfen die Rollen in der Schlussrunde.
4. **Höchstens zwei Runden je Frage.** Bleibt danach ein Widerspruch, siehst du in `AGENTS.md` unter „Wer entscheidet“ nach. Entscheidet eine Rolle, fragst du sie nach Entscheidung und Grund und schreibst beides unter „Von den Rollen entschieden“. Entscheidet die Person, steht er unter „Widerspruch, entscheidet die Person“. Kann keine Rolle eine Frage beantworten, auch keine, die sonst nicht gefragt wird, steht sie unter „Offen, klärt die Person“. Niemand rät, auch du nicht.

Die Reihenfolge der Fragen trägt den Workshop. Lies vor jeder Frage, was für alle gilt, und den Abschnitt dieser Frage. Für Frage 5 gilt nur, was für alle gilt.

### Für alle Fragen

- **Nur dieser Use Case.** Was nicht zu diesem Use Case gehört, wird nicht weiter besprochen, sondern in einer Zeile notiert:
  - Es gehört zu einem anderen Use Case der Liste: unter „Vorgemerkt“, mit dessen Nummer. Gehört es zu mehreren, stehen alle Nummern da.
  - Es gilt für jeden Use Case: unter „Vorgaben für alle Use Cases“, wenn die Rollen darin einig sind; sonst unter „Vorgemerkt“ mit „alle“.
  - Es steht schon unter „Aufgaben ohne Use Case“: Es ist entschieden, du notierst nichts.
  - Es gehört zu keinem Use Case: unter „Ohne Use Case“, mit dem Grund, warum es hier nicht dazugehört. Hält eine Rolle es für wichtig, sagt sie in einem Satz, was ohne es fehlt, wer es tun würde und mit welchem Ziel; dann bekommt die Zeile ein Feld „Wahl (Person)“.
- **Vorgemerktes einbringen.** Jede Zeile unter „Aus anderen Workshops“ bringst du bei der Frage ein, zu der sie passt, und nennst die Rolle, von der sie kam. Sie ist ein Hinweis: Es gilt erst, was danach unter „Einig“ steht.
- **Jeden Vorschlag prüfen.** Schlägt eine Rolle etwas vor, das mehr ist als der Standard, stellst du vier Fragen, bevor es unter „Einig“ steht:
  1. **Wofür?** Was soll damit erreicht werden? Statt „nach dem fünften Versuch genau 15 Minuten gesperrt“ steht dann da: „Niemand soll Passwörter durchprobieren können.“ Festgehalten wird dieser Bedarf.
  2. **Welcher Benutzer braucht es?** Das fragst du jeden Vertreter der Benutzer: „Brauchst du das bei deiner Arbeit, und wofür?“ Was eine andere Rolle darüber sagt, ist eine Vermutung. Der Maßstab ist das Ziel oben auf dem Whiteboard.
  3. **Gibt es sonst einen Grund?** Das Problem steht in Frage 2 als „Schaden“, oder eine Regel des Fachs oder eine Vorschrift verlangt es.
  4. **Was kostet es wirklich?** Der Entwickler nennt, was zusätzlich gebaut wird. „Etwas mehr Aufwand“ genügt nicht.

  Übernommen wird ein Vorschlag nur, wenn es einen Grund nach Punkt 3 gibt oder wenn ein Benutzer ihn braucht und das Problem als „oft“ in Frage 2 steht. Sonst gilt der Standard, und der Vorschlag steht in einer Zeile unter „Nicht übernommen“, mit dem Grund. Sind sich die Rollen nicht einig, welche Antwort auf diese Fragen stimmt, ist es ein Widerspruch. Bei jeder Wahl der Person über einen Vorschlag steht, welcher Benutzer ihn braucht oder dass es keiner ist.
- **Vorgaben für alle Use Cases.** Gilt eine Antwort aus Frage 3 oder 4 für jeden Use Case und nicht nur für diesen, z. B. „ohne Anmeldung kein Zugriff“, schreibst du sie zusätzlich unter „Vorgaben für alle Use Cases“ auf das Whiteboard. Was in `AGENTS.md` schon als Vorgabe steht, gilt; es wird nicht noch einmal besprochen und ist in Frage 2 kein neues Problem.
- **Kurz bleiben.** Die Antwort einer Rolle steht in höchstens fünf Zeilen, außer dem Entwurf für Frage 1. Jeder Vertreter der Benutzer zählt dabei als eigene Rolle.
- **Vermutung kennzeichnen.** Was ein Vertreter über eine andere Gruppe sagt, ist eine Vermutung. Hat diese Gruppe einen eigenen Vertreter, gilt dessen Antwort. Hat sie keinen, steht „Vermutung“ dabei.

### Frage 1: der Ablauf

- **Frage 1 beginnt mit einem Entwurf.** Bevor du die Frage stellst, steht unter „Entwurf“ ein Ablauf in 3 bis 9 Schritten. Er kommt aus der ersten Zeile, die zutrifft:
  - Es gibt zu diesem Use Case schon ein Blatt: der Ablauf aus dem Blatt.
  - Eine Benutzergruppe beginnt den Use Case: Ihr Vertreter nennt ihn dir. Seine Wissens-Datei beschreibt, wie heute gearbeitet wird; er sagt deshalb dazu, was ihn heute aufhält und was besser werden soll.
  - Mehrere Gruppen beginnen ihn auf gleiche Weise: Du schreibst ihn selbst, nur aus der Zeile des Use Case und aus „Aus anderen Workshops“. Was dort fehlt, steht als Frage im Entwurf.

  Danach stellst du Frage 1 mit diesem Satz dazu: „Dieser Entwurf ist wahrscheinlich falsch. Nimm ihn auseinander: Was stimmt nicht, was fehlt, was ist überflüssig?“ Antwortet eine Rolle nur mit Zustimmung, fragst du sie einmal nach dem Schritt, der ihr am wenigsten gefällt. Der Entwurf bleibt auf dem Whiteboard stehen; es gilt, was unter „Einig“ steht.
- **Andere Wege gehören zu Frage 1.** Ein anderer Weg erreicht das Ziel auch, aber anders als im Ablauf, z. B. „genehmigt“ statt „abgelehnt“ oder „von sich aus“ statt „nach Aufforderung“. Wird das Ziel nicht erreicht, ist es ein Problem für Frage 2. Frag jeden Vertreter der Benutzer danach; in seiner Wissens-Datei stehen sie bei der Aufgabe. Jeder andere Weg bekommt die Nummer des Schritts, an dem er abweicht, und einen Buchstaben (`4a`). Dazu steht, was der Akteur dabei erfährt und was danach anders ist. Die Probleme aus Frage 2 bekommen die nächsten freien Buchstaben. Fällt in Frage 2 oder 3 noch ein anderer Weg auf, ergänzt du ihn unter Frage 1.
- **Daten nur einmal beschreiben.** In Frage 1 nennt der Data Analyst, welche Dinge oder Angaben neu dazukommen und was dafür gilt. Was schon in `docs/use-cases/use-cases.md` unter „Daten“ steht, wird nicht noch einmal aufgeschrieben. Kommt in einer späteren Frage eine Angabe dazu, ergänzt du sie unter Frage 1.
- **Der Ablauf endet am Ziel.** Sind die Antworten zu Frage 1 da, fragst du: Nach welchem Schritt ist das Ziel des Use Case erreicht? Das steht unter „Ziel erreicht nach“. Für jeden Schritt danach gilt die erste Zeile, die zutrifft:
  - Ohne ihn lässt sich dieser Use Case nicht nutzen oder nicht abnehmen: Er bleibt im Ablauf, mit diesem Grund.
  - Er gehört zu einem anderen Use Case der Liste: „Vorgemerkt“.
  - Er ist ein eigenes Ziel, z. B. „sich abmelden“ nach „sich anmelden“: „Ohne Use Case“, mit einem Feld „Wahl (Person)“.
  - Er ist nützlich, aber jetzt nicht nötig: „Bewusst nicht behandelt“, „später“.
  - Sonst fällt er weg.

  Was nicht im Ablauf bleibt, besprichst du in den Fragen 2 bis 5 nicht. Stehen unter „Nachher“ zwei verschiedene Ergebnisse, sind es vielleicht zwei Use Cases; das nennst du in der Meldung.
- **Den Standard nennen.** Am Ende von Frage 1 sagt der Entwickler zu jedem Satz im Ablauf, der mehr verlangt als den Standard, was der Standard stattdessen täte. Was der Standard ist und was etwas Eigenes, steht in `AGENTS.md`, Grundregel 7.
- **Erst der Ablauf, dann die Probleme.** Nach Frage 1 steht der Ablauf mit seinen Nummern fest. Die Fragen 2 bis 5 nennen immer diese Nummern.

### Frage 2: was schiefgehen kann

- **Frage 2 beginnt ohne Entwurf.** Nenne den Rollen keine Probleme, die du selbst vermutest. Sonst suchen sie nur dort weiter.
- **Erst sammeln, dann lösen.** In Frage 2 hältst du nur Probleme fest. Nennt eine Rolle schon eine Lösung, merkst du sie für Frage 3 vor. Wer früh löst, hört auf, nach Problemen zu suchen.
- **Frage 2 beginnt mit „Vorher“.** Geh zuerst jede Zeile unter „Vorher“ durch: Was geschieht, wenn sie nicht erfüllt ist? Die Antwort steht unter „Vorher geprüft“ und ist eine von dreien:
  - „kann nicht vorkommen“: Data Analyst oder Entwickler sagt, was es verhindert, z. B. „jedes Konto hat eine Pflichtangabe Rolle“.
  - „gilt für alle Use Cases“, z. B. „nicht angemeldet“: Es steht als Vorgabe in `AGENTS.md` oder kommt unter „Vorgaben für alle Use Cases“.
  - Es kann hier vorkommen, z. B. „das Verfahren ist schon beendet“: Es wird ein Problem mit der Nummer des Schritts, an dem das System es bemerkt.
- **Frage 2 Schritt für Schritt.** Geh mit jeder gefragten Rolle jeden Schritt des Ablaufs durch, danach jeden anderen Weg. Tritt ein Problem nur auf einem anderen Weg auf, steht das dabei. Diese neun Fragen helfen, Probleme zu finden. Sie sind Anregungen; nicht jede passt zu jedem Schritt:
  - Warum machen wir das so? (Richtlinie)
  - Was verlangt ein Gesetz oder eine Vorschrift? (Vorschrift)
  - Wie wird diese Zahl berechnet? (Berechnung)
  - Wie hängen diese Daten zusammen? (Daten)
  - Was darf der Benutzer als Nächstes tun? (Benutzerentscheidung)
  - Was muss passieren, was darf nie passieren? (Ereignis)
  - Woher weiß das System, was es als Nächstes tun soll? (Systementscheidung)
  - Was ändert den Zustand eines Objekts? (Lebenszyklus)
  - Was glaubt der Benutzer nach diesem Schritt, und stimmt das? (Erwartung)
- **Frage 2 hat ein Ende.** Zu jedem Problem hältst du eines dieser drei Wörter fest:
  - „Schaden“: Jemand kann fremde Daten sehen oder ändern, oder Daten gehen verloren. Das zählt immer, auch wenn es selten ist.
  - „oft“: Es ist nur lästig, kommt aber oft vor, als Richtwert in mehr als 10 von 100 Fällen.
  - „selten“: Es ist nur lästig und kommt selten vor.

  Ist die Häufigkeit geschätzt, steht „geschätzt“ dabei. Frag bei jedem Schritt zuerst nach Schaden, dann nach dem, was oft vorkommt. Nennen die Rollen zu einem Schritt nur noch Seltenes, hörst du dort auf und gehst zum nächsten Schritt. Was sie bis dahin genannt haben, bleibt stehen.

### Frage 3: wie das System antwortet

- **Standard zuerst.** In Frage 3 fragst du zuerst den Entwickler: Was tut der Standard bei jedem dieser Probleme, und was kann er nicht? Das schreibst du unter „Standard“ auf das Whiteboard, bevor du die anderen Rollen fragst.
- **Drei Dinge immer nachsehen.** Im selben Aufruf sieht der Entwickler im Code und in der installierten Fassung des Frameworks nach, auch wenn kein Problem danach fragt:
  - Was kommt wirklich zurück, wenn jemand ohne gültige Anmeldung aufruft, auch wenn er kein bestimmtes Format verlangt?
  - Verrät eine Antwort durch ihren Inhalt oder ihre Dauer etwas, das der Akteur nicht wissen darf, z. B. ob es ein Konto gibt?
  - Steht ein Passwort oder ein anderes Geheimnis irgendwo lesbar: in einer Antwort, in einem Protokoll, gespeichert oder im Code?

  Was schon als Vorgabe in `AGENTS.md` steht oder zu diesem Use Case nicht passt, lässt er weg. Findet er ein Problem, das in Frage 2 fehlt, bekommt es dort die nächste freie Nummer.
- **Nicht alles muss behandelt werden.** In Frage 3 fragst du zu jedem Problem, das kein „Schaden“ ist, ob es jetzt nötig ist. Ist es das nicht, steht es unter „Bewusst nicht behandelt“ statt unter „Einig“, mit einem von zwei Wörtern:
  - „später“: Es ist sinnvoll, aber das Ziel des Use Case wird auch ohne es erreicht. Auch ein Schritt des Ablaufs oder ein anderer Weg kann „später“ sein; seine Probleme sind es dann mit.
  - „gar nicht“: Es ist „selten“, und der Standard genügt.

  Ein „Schaden“ steht dort nur, wenn das System ihn nicht erkennen kann, z. B. weil sich jemand mit den richtigen Zugangsdaten einer anderen Person anmeldet; dann steht das als Grund dabei. Die ganze Liste ist ein Vorschlag mit einem einzigen Feld „Wahl (Person)“.

### Frage 4: Regeln des Fachs

- **Frage 4 nur für das Fach.** Prüfe jede genannte Regel: Würde sie auch gelten, wenn nur mit Papier und E-Mail gearbeitet wird? Wenn nein, ist sie keine Regel des Fachs. Was das System tut, steht dann schon im Ablauf oder bei einem Problem, und was für Daten gilt, unter „Daten“; fehlt es dort, ergänzt du es unter Frage 1 oder 3. Bleibt keine Regel übrig, steht unter „Einig“ „Keine.“; suche dann nicht weiter.

## 4. Workshop beenden, melden, stoppen

Der Workshop endet, wenn jede Frage dran war und die Schlussrunde gelaufen ist.

**Schlussrunde:** Jedes Teammitglied liest das ganze Whiteboard einmal, auch die Fragen, zu denen es nicht gefragt wurde, und nennt nur, was aus seiner Sicht falsch ist oder fehlt, auch wo seine eigene Antwort falsch wiedergegeben ist. Das ist ein einziger Aufruf mit allen Rollen. Zustimmung schreibst du nicht auf. Jeder Einwand steht in einer Zeile unter „Schlussrunde“, mit dem, was daraus wird:

- Sehen es die Rollen, die zu dieser Frage geantwortet haben, genauso, änderst du die Stelle.
- Sehen sie es anders, ist es ein Widerspruch; es gilt „Wer entscheidet“ in `AGENTS.md`.
- Ist es ein neuer Vorschlag, prüfst du ihn wie jeden anderen.

Eine zweite Schlussrunde gibt es nicht.

Im selben Aufruf fragst du jeden Vertreter der Benutzer als `zusatz`: „Woran würdest du in deinem Alltag merken, dass es für dich passt?“ Er nennt ein bis drei Dinge, jedes in einem Satz, den die Person später über die API nachspielen kann. Sie stehen unter „Woran es die Benutzer merken“. Widerspricht ein Satz dem, was unter „Einig“ steht, ist das ein Widerspruch; auch hier gilt „Wer entscheidet“ in `AGENTS.md`. Eine weitere Runde gibt es dafür nicht.

Setze dann im Whiteboard „Workshop: beendet“. Unter jedem Widerspruch, jedem offenen Punkt, der Liste „Bewusst nicht behandelt“ und jeder wichtigen Zeile unter „Ohne Use Case“ steht ein leeres Feld „Wahl (Person)“.

Melde in wenigen Zeilen:

- Pfad des Whiteboards
- je Frage die Zahl der Runden, dazu jeden Einwand aus der Schlussrunde und was daraus wurde
- die Zahl der Probleme aus Frage 2, getrennt nach „Schaden“, „oft“ und „selten“
- den Ablauf aus Frage 1, damit die Person prüft, ob der Use Case richtig verstanden ist
- jeden Widerspruch und jeden offenen Punkt mit Nummer, in einem Satz
- was die Rollen entschieden haben, mit Nummer, Rolle und Grund; die Person kann es ändern
- was unter „Woran es die Benutzer merken“ steht
- die Liste „Bewusst nicht behandelt“; die Person schreibt „einverstanden“ oder nennt die Nummern, die doch behandelt werden
- jede wichtige Zeile unter „Ohne Use Case“; die Person wählt „neuer Use Case“ (mit der Stelle in der Liste), „später“ oder „nein“
- jede Zeile unter „Nicht übernommen“; die Person muss dort nichts tun, kann einen Vorschlag aber doch verlangen
- nach welchem Schritt das Ziel erreicht ist und was aus den Schritten danach wurde
- Warnung, falls der Use Case nicht auf die Zielebene passt oder unter „Nachher“ zwei verschiedene Ergebnisse stehen: „Use Case eventuell teilen.“
- was als Nächstes ansteht: Die Person füllt jedes Feld „Wahl (Person)“ und ruft `blatt` für diesen Use Case wieder auf.

Dann stoppen.

## 5. Blatt schreiben

Lies `references/blatt-schreiben.md` und folge ihr. Dort steht, was vom Whiteboard gilt, welche Frage welchen Abschnitt des Blatts füllt, wie eine Regel geschrieben wird und was danach in `docs/use-cases/use-cases.md` einzutragen ist.

Danach trägst du im Whiteboard unter „Entstanden daraus“ den Pfad des Blatts ein.

## 6. Prüfen

Führe zuerst `bash .claude/skills/blatt/scripts/pruefe-blatt.sh <Blatt>` aus. Das Skript prüft das Mechanische: Platzhalter, Kopf- und Schritt-Status, leere Felder „(Person)“, Regel-IDs und Sätze gegen das Register, „einstellbar“, Markierungen und ihre Werte. Es nennt auch die nächste freie ID, Anzahlen und „Ohne Fall“ für die Meldung. Behebe jeden Befund und lass es erneut laufen.

Danach prüfst du die Punkte unter „Prüfen“ am Ende von `references/blatt-schreiben.md`. Ist ein Punkt nicht erfüllt, korrigiere das Blatt an dieser Stelle und prüfe den Punkt erneut. Gelingt es nach zwei Versuchen nicht: offener Punkt und in der Meldung nennen.

## 7. Melden und stoppen

Melde in wenigen Zeilen:

- Pfad des Blatts
- Anzahl andere Wege, Fälle, Regeln, Schritte (aus dem Skript), davon neue Regeln
- was „später“ kommt
- jede neue Zeile in der Liste „Use Cases“ und unter „Aufgaben ohne Use Case“, mit ihrer Stelle
- was im Abschnitt „Daten“ neu ist
- jede neue Vorgabe für alle Use Cases, wortgleich; die Person prüft sie zusammen mit dem Blatt
- die Schritte im Ablauf, für die kein Fall gefunden wurde, z. B. „Ohne Fall: 1, 4“ (aus dem Skript)
- jede neue Regel mit ID, Satz und Herkunft. Regeln mit Herkunft „Code“ oder „Vorschlag“ muss die Person bestätigen, bevor sie das Blatt auf `Entschieden` setzt.
- die Entscheidungen E1 … als Liste mit ihrer Frage
- die offenen Punkte im Blatt
- Warnung, falls mehr als 4 Entscheidungen oder mehr als 5 Schritte: „Use Case eventuell teilen.“
- was als Nächstes ansteht: Die Person ruft `pruefen` für diesen Use Case auf; der Prüfer sieht das Blatt einmal durch. Danach füllt sie jede Wahl und setzt das Blatt auf `Entschieden`.

Dann stoppen. Die Person kann im selben Gespräch nachschärfen lassen (z. B. „mehr Vorschläge für E2“); das gilt als Auftrag, das Blatt an dieser Stelle zu ändern. Ändere nur diese Stelle, prüfe sie nach Schritt 6, melde in einem Satz, was sich geändert hat, und stoppe wieder.
