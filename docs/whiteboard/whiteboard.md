# Whiteboard · breiter Workshop

- **Workshop:** beendet
- **Entstanden daraus:** docs/use-cases/use-cases.md

<!-- Workshop: läuft → beendet. Entstanden daraus: „–“, bis die Liste geschrieben ist; dann docs/use-cases/use-cases.md. -->

Leitung: Analyst. Teammitglieder: Product Owner, je Benutzergruppe ein Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle), UX Designer, Fachexperte, Data Analyst, Entwickler.

Benutzergruppen ohne Vertreter: Administration

Nur der Analyst schreibt hier. Was hier steht, gilt erst, wenn die Person es bestätigt.

## Fragen

1. Welche Aufgaben will jede Benutzergruppe mit dem Produkt erledigen?
2. Was gehört nicht dazu, und was kommt erst später?
3. Was baut worauf auf, und was wird zuerst gebraucht?

## Aufgaben

<!-- Eine Zeile pro Aufgabe. Aufgabe: eine Tätigkeit mit ihrem Gegenstand, zum Beispiel „Bestellung prüfen“.
Genannt von: die Rollen, die sie genannt haben.
Gehört dazu: ja | später | nein | offen (W- oder O-Nummer). Baut auf: Nummern anderer Aufgaben | –. -->

| Nr | Aufgabe | Wer beginnt sie | Was er danach erreicht hat | Genannt von | Gehört dazu | Baut auf |
|---|---|---|---|---|---|---|
| A-1 | Konten, Rollen und Fachstellen verwalten | Administration | Jede Gruppe kann arbeiten, und jede Fachstelle ist wählbar. | alle (die drei Vertreter als Voraussetzung) | ja | A-2 |
| A-2 | Sich am Produkt anmelden | jede Gruppe | Das Produkt weiß, wer arbeitet, und zeigt ihm nur das Seine. | Entwickler (als Voraussetzung) | ja | – |
| A-3 | Verfahren anlegen | Bauaufsicht | Antrag und erste Fassung sind erfasst, dem Entwurfsverfasser zugeordnet und lassen sich wiederfinden und ansehen. | alle außer Entwurfsverfasser und Fachstelle; diese beiden als Voraussetzung | ja | A-2 |
| A-4 | Vollständigkeit prüfen | Bauaufsicht | Es steht fest, ob der Antrag vollständig ist. | Product Owner, Bauaufsicht, UX Designer, Fachexperte, Data Analyst, Entwickler | ja | A-3 |
| A-5 | Nachbesserung fordern | Bauaufsicht | Der Entwurfsverfasser kennt Mängel und Frist. | Product Owner, Bauaufsicht, UX Designer, Fachexperte, Data Analyst, Entwickler | ja | A-4 |
| A-6 | Unterlage für eine Fachstelle nachfordern | Bauaufsicht | Die Fachstelle kann weiterprüfen. | Bauaufsicht | ja | A-5, A-7 |
| A-7 | Fachstellen beteiligen | Bauaufsicht | Jede nötige Fachstelle hat Fassung und Frist. | Product Owner, Bauaufsicht, UX Designer, Fachexperte, Data Analyst, Entwickler | ja | A-3 |
| A-8 | Nach neuer Fassung über die erneute Beteiligung entscheiden | Bauaufsicht | Für jede Fachstelle steht fest, ob sie neu prüft. | Product Owner und UX Designer (als Teil von A-7), Bauaufsicht, Fachexperte, Data Analyst, Entwickler | ja | A-7, A-19 |
| A-9 | Beteiligung zurücknehmen | Bauaufsicht | Die Fachstelle weiß, dass keine Stellungnahme mehr nötig ist, und prüft nicht umsonst. | Bauaufsicht, Fachstelle, UX Designer, Data Analyst | später | A-7 |
| A-10 | Fehlende Stellungnahmen überwachen und nachfordern | Bauaufsicht | Keine abgelaufene Frist bleibt unbemerkt, über alle Verfahren, und die Fachstelle ist erinnert. | Product Owner, Bauaufsicht, UX Designer, Fachexperte, Data Analyst, Entwickler | ja | A-7, A-29; A-11, falls es dazugehört |
| A-11 | Eingegangene Stellungnahme festhalten | Bauaufsicht | Klar ist, was zu welcher Fassung vorliegt, auch wenn es als Brief oder E-Mail kam. | Bauaufsicht | offen (O2.1) | A-7 |
| A-12 | Über eine verspätete Stellungnahme entscheiden | Bauaufsicht | Klar ist, ob sie zählt. | Bauaufsicht, Fachexperte, Entwickler | ja, als Teil von A-14 | A-7, A-29 |
| A-13 | Ohne Stellungnahme weitermachen | Bauaufsicht | Das Verfahren hängt nicht fest. | Bauaufsicht | ja, als Teil von A-14 | A-7 |
| A-14 | Bescheid erteilen | Bauaufsicht | Das Verfahren ist mit Genehmigung oder Ablehnung entschieden, nur mit gültigen Auflagen. | Product Owner, Bauaufsicht, UX Designer, Fachexperte, Data Analyst, Entwickler | ja | A-7, A-8, A-29; A-11, falls es dazugehört |
| A-15 | Verfahren ohne Bescheid beenden | Bauaufsicht | Das Verfahren ist abgeschlossen, offene Beteiligungen sind beendet. | Product Owner, Bauaufsicht, UX Designer, Fachexperte, Data Analyst, Entwickler | ja | A-3, A-5, A-7 |
| A-16 | Falsch angelegtes Verfahren berichtigen | Bauaufsicht | Die Angaben stimmen wieder. | UX Designer, Data Analyst | später | A-3 |
| A-17 | Stand des Verfahrens einsehen | Entwurfsverfasser, Bauaufsicht, Fachstelle | Er weiß ohne Anruf und ohne Suchen, welche Fassung gilt, worauf gewartet wird und ob er selbst etwas tun muss. | alle außer Fachstelle; dass auch sie den Stand sieht, steht in der Idee | ja | A-3, A-4, A-5, A-7, A-8, A-19, A-29; wächst mit A-14 und A-15 |
| A-18 | Früheres Verfahren wiederfinden | jede Gruppe | Ein altes Verfahren liegt vor. | UX Designer | nein, steckt in A-17 | – |
| A-19 | Neue Fassung nach einer Aufforderung einreichen | Entwurfsverfasser | Die Nachbesserung liegt vor, gilt ab dann als letzte Fassung, und er weiß, dass sie angekommen ist. | alle außer Bauaufsicht und Fachstelle | ja | A-5 |
| A-20 | Geänderte Pläne von sich aus einreichen | Entwurfsverfasser | Geprüft wird nach den neuen Plänen. | Entwurfsverfasser | offen (O2.2) | A-3 |
| A-21 | Falsch eingereichte Datei richtigstellen | Entwurfsverfasser | Die richtige Datei gilt. | Entwurfsverfasser | offen (O2.2) | A-19 |
| A-22 | Bescheid lesen | Entwurfsverfasser | Er kennt die Auflagen und kann die Pläne für den Bau anpassen. | Entwurfsverfasser; Data Analyst als Frage | später | A-14 |
| A-23 | Mehr Zeit für die Nachbesserung erbitten | Entwurfsverfasser | Die Bauaufsicht weiß, dass er länger braucht. | Entwurfsverfasser | nein, A-35 genügt | – |
| A-24 | Rücknahme des Antrags mitteilen | Entwurfsverfasser | Die Bauaufsicht weiß, dass der Bauherr den Antrag nicht mehr will, und beendet das Verfahren (A-15). | Entwurfsverfasser; Product Owner als Annahme; Fachexperte, Data Analyst, Entwickler als Frage | nein, A-15 genügt | – |
| A-25 | Verfahren von einem anderen Büro übernehmen | Entwurfsverfasser | Er sieht das Verfahren, obwohl er es nicht eingereicht hat. | Entwurfsverfasser | nein, A-36 genügt | – |
| A-26 | Offene Beteiligungen überblicken | Fachstelle | Sie weiß, was bis wann zu prüfen ist. | Fachstelle, UX Designer, Data Analyst; Product Owner und Entwickler als Teil von A-29 | ja | A-7 |
| A-27 | Beteiligung in der Fachstelle übernehmen | Fachstelle | Es ist klar, wer den Antrag bearbeitet. | Fachstelle | später | A-7 |
| A-28 | Bauvorlagen der genannten Fassung einsehen | Fachstelle | Sie hat die richtigen Pläne und weiß, ob sie noch die neuesten sind. Geprüft wird außerhalb des Produkts. | Fachstelle; Fachexperte und Entwickler als Teil von A-29 | ja | A-3, A-7 |
| A-29 | Stellungnahme abgeben | Fachstelle | Ergebnis und Auflagen liegen der Bauaufsicht zu dieser Fassung vor. | alle außer Bauaufsicht und Entwurfsverfasser | ja | A-7, A-28 |
| A-30 | Neue Fassung erneut prüfen | Fachstelle | Die Stellungnahme passt zur neuen Fassung. | Fachstelle | ja, als Teil von A-28 und A-29 | A-8, A-28, A-29 |
| A-31 | Fehlende Unterlage bei der Bauaufsicht anfragen | Fachstelle | Die Bauaufsicht weiß, was der Fachstelle fehlt. | Fachstelle | später | A-7 |
| A-32 | Mitteilen, dass die Prüfung länger dauert | Fachstelle | Die Bauaufsicht weiß, wann die Stellungnahme kommt. | Fachstelle | nein | – |
| A-33 | Abgegebene Stellungnahme berichtigen | Fachstelle | Die falsche Auflage gilt nicht mehr. | Fachstelle, UX Designer | später | A-29 |
| A-34 | Erteilten Bescheid ändern | Bauaufsicht | Die Auflagen passen wieder zu den Bauvorlagen. | Bauaufsicht (im letzten Jahr zweimal), UX Designer | später | A-14 |
| A-35 | Frist für die Nachbesserung verlängern | Bauaufsicht | Der Entwurfsverfasser hat die Zeit, die er braucht; Gegenstück zu A-23. | Data Analyst | später | A-5 |
| A-36 | Verfahren einem anderen Entwurfsverfasser zuordnen | Bauaufsicht | Das neue Büro sieht das Verfahren; Gegenstück zu A-25. | Data Analyst | später, nur wenn die Behörde die Regel zur Sicht dafür öffnet | A-3 |
| A-37 | Beendetes Verfahren wieder aufnehmen | Bauaufsicht | Ein irrtümlich beendetes Verfahren läuft weiter. | UX Designer | später | A-15 |
| A-38 | Laufende Verfahren aus der Tabelle übernehmen | Bauaufsicht | Auch Verfahren, die vor dem Start begonnen haben, stehen im Produkt. | Product Owner als Frage | offen (O2.3) | A-3, A-7, A-11 |

## Frage 1 · Welche Aufgaben will jede Benutzergruppe mit dem Produkt erledigen?

Runden: 1

### Antworten

<!-- Für jeden Vertreter der Benutzer eine eigene Zeile. Wo eine Rolle genannt wird, steht bei ihm die Gruppe dabei: „Vertreter der Benutzer (<Benutzergruppe>)“. In der Spalte „Genannt von“ und im Text steht kurz nur die Gruppe. -->

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Hauptsache: sehen, welche Stellungnahme zu welcher Fassung vorliegt oder fehlt, und veraltete Auflagen aus dem Bescheid halten. Nennt A-1, A-3 bis A-5, A-7, A-8, A-10, A-14, A-15, A-17, A-19, A-26, A-29. Weiß nicht, ob der Entwurfsverfasser unaufgefordert eine Fassung einreichen darf. |
| Vertreter der Benutzer (Bauaufsicht) | Am wichtigsten: sehen, was fehlt und welche Fassung geprüft wird. Nennt A-3 bis A-15, A-17, A-34. A-5 und A-6 sind für sie zwei Aufgaben: Bei A-5 ist der Antrag unvollständig, bei A-6 fehlt einer Fachstelle während der Prüfung etwas. Weiß nicht, ob Fachstellen künftig selbst im Produkt abgeben; dann entfiele A-11 weitgehend. Weiß nicht, was mit Briefen geschieht, heute etwa jede fünfte Stellungnahme. |
| Vertreter der Benutzer (Entwurfsverfasser) | Am wichtigsten: den Stand ohne Anruf erfahren. Nennt A-17, A-19 bis A-25. Für A-23, A-24 und A-25 genügen heute Anruf oder Schreiben. Den Bauantrag selbst reicht er weiter über den Online-Assistenten ein. |
| Vertreter der Benutzer (Fachstelle) | Am wichtigsten: die geltende Fassung und die Abgabe der Stellungnahme. Nennt A-9, A-26 bis A-33. Spricht aus dem Brandschutz; die beiden anderen Fachstellen kennt er nicht genau. Den Bescheid bekommt die Fachstelle heute nicht; ob sie ihn braucht, weiß er nicht. |
| UX Designer | Nennt A-1, A-3 bis A-5, A-7, A-8, A-10, A-14, A-17, A-19, A-26, A-29. Vermutet dazu A-15 und A-34 sowie A-9, A-16 und A-33, weil ohne Löschen jeder Irrtum einen Rückweg braucht. A-18 zieht er zurück: Wiederfinden ist der Weg zu A-17. |
| Fachexperte | Nennt A-1, A-3 bis A-5, A-7, A-8, A-10, A-12, A-14, A-15, A-17, A-19, A-28, A-29. Nimmt der Bauherr den Antrag selbst zurück, endet das Verfahren auch; dazu liegt keine Regel vor. |
| Data Analyst | Nennt A-1, A-3 bis A-5, A-7, A-8, A-10, A-14, A-15, A-17, A-19, A-26, A-29. Leitet ab: A-9, A-16, A-22 (auch für die Fachstelle), A-24, A-35, A-36. |
| Entwickler | Nennt A-1 bis A-5, A-7, A-8, A-10, A-12, A-14, A-15, A-17, A-19, A-29. Ohne Konten, Fachstellen und Anmeldung lässt sich nicht bauen oder testen, wer was sieht. |

### Einig

- Vor allen Aufgaben müssen Konten, Rollen und die drei Fachstellen vorhanden sein (A-1).
- Der Kern: Verfahren anlegen (A-3), Vollständigkeit prüfen (A-4), Fachstellen beteiligen (A-7), Stellungnahme abgeben (A-29), Fehlendes überwachen (A-10), neue Fassung einreichen (A-19), Bescheid erteilen (A-14).
- Anmelden (A-2) ist Voraussetzung, kein Ziel eines Benutzers. Gebaut werden muss es trotzdem.
- Eine neue Fassung ist dieselbe Aufgabe mit anderem Anlass, ob nach Aufforderung (A-19), von sich aus (A-20) oder nach einer falschen Datei (A-21), weil frühere Fassungen nicht geändert werden.
- Erneut prüfen (A-30) ist A-28 und A-29 zu einer neuen Fassung. Bauvorlagen einsehen (A-28) dient der Stellungnahme (A-29).
- Ohne Stellungnahme weitermachen (A-13) ist kein eigenes Ziel, sondern ein Fall von Bescheid erteilen (A-14). So sehen es Product Owner, UX Designer und Entwickler; niemand widerspricht.
- Früheres Verfahren wiederfinden (A-18) nennt niemand als eigene Aufgabe; die drei Vertreter wissen es nicht.
- A-5 und A-6 bleiben zwei Zeilen, weil die Bauaufsicht sie trennt. Product Owner, UX Designer, Fachexperte, Data Analyst und Entwickler sehen eine Aufgabe mit zwei Anlässen.

### Widerspruch, entscheidet die Person

Keiner.

### Offen, klärt die Person

Nichts. Ob eine Aufgabe dazugehört, klärt Frage 2.

## Frage 2 · Was gehört nicht dazu, und was kommt erst später?

Runden: 2 (die zweite nur zu A-12)

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Ja: A-1 bis A-8, A-10 bis A-15, A-17, A-19 bis A-21, A-26, A-28 bis A-30. Später: A-9, A-16, A-22, A-31, A-33 bis A-36. Nein: A-18, A-23 bis A-25, A-27, A-32. Schlägt vor, dazu auszuschließen: Unterschrift und Zustellung des Bescheids, Gebühren, Überwachung der Bauausführung, Auswertungen. |
| Vertreter der Benutzer (Bauaufsicht) | Ja: A-1 bis A-5, A-7, A-8, A-10, A-11, A-14, A-17, A-19, A-29. Später: A-6, A-9, A-12, A-13, A-15 (bald), A-31, A-32, A-34. A-11 braucht sie, solange Briefe kommen. Für A-12 reicht am Anfang, dass die Stellungnahme beim Bescheid sichtbar verspätet ist. Weiß nicht: A-16, A-18, A-20, A-21, A-23, A-24, A-33, A-35, A-36. |
| Vertreter der Benutzer (Entwurfsverfasser) | Ja: A-5, A-6, A-14, A-17, A-19, A-20 (nach A-19). Später: A-22, A-23, A-34 bis A-36. Nein: A-21 (nur wenn es A-20 gibt), A-24, A-25. Ohne A-20 gingen geänderte Pläne per E-Mail, und in Beteiligt stünde weiter die alte Fassung. |
| Vertreter der Benutzer (Fachstelle) | Ja: A-7, A-8, A-26, A-28 bis A-30. Später: A-6, A-9, A-10, A-27, A-31 bis A-33. Nein: A-11, weil sie selbst abgibt; nur Anmerkungen im Plan kämen weiter als Brief. Ob Naturschutz und Standsicherheit das auch tun, weiß sie nicht. Ohne A-27 fangen etwa einmal im Monat beide mit demselben Antrag an. |
| UX Designer | Ja: A-1 bis A-10, A-12 bis A-17, A-19, A-26, A-28 bis A-30, A-33. Später: A-20 bis A-22, A-27, A-31, A-34 bis A-36. Nein: A-18, A-23 bis A-25, A-32. A-11 hängt davon ab, ob Briefe kommen. Sackgassen ohne Rückweg: irrtümlich beendetes Verfahren (A-37), irrtümlich erteilter Bescheid (A-34). |
| Fachexperte | Ja: A-1 bis A-8, A-10 bis A-15, A-17, A-19, A-26, A-28 bis A-30. Später: A-9, A-16, A-18, A-21 bis A-24, A-27, A-31 bis A-35. Nein: A-25 und A-36, weil ein Entwurfsverfasser nach der internen Regel nur sieht, was er eingereicht hat. A-20: Keine Regel erlaubt oder verbietet es. |
| Data Analyst | Ja: A-1 bis A-5, A-7 bis A-12, A-14 bis A-17, A-19, A-26, A-28, A-29, A-33, A-35. Später: A-22 bis A-24, A-27, A-31, A-34, A-36. Keine eigene Aufgabe: A-6, A-13, A-18, A-20, A-21, A-25, A-30, A-32. |
| Entwickler | Ja: A-1 bis A-8, A-10, A-12 bis A-15, A-17, A-19, A-26, A-28 bis A-30. Später: A-9, A-11 (nur ohne Briefe), A-16, A-20 bis A-22, A-27, A-31 bis A-36. Nein: A-18, A-23 bis A-25. A-6 ist ja, weil sonst nach der Beteiligung keine neue Fassung angefordert werden kann. |

### Einig

- Dazu gehören A-1 bis A-5, A-7, A-8, A-10, A-14, A-17, A-19, A-26, A-28 und A-29. A-13 und A-30 stecken darin.
- Später kommen A-9, A-16, A-22, A-27, A-31 und A-33 bis A-37. Für jede gibt es bis dahin einen Umweg, meist Anruf, Schreiben oder E-Mail; bei A-16 beenden (A-15) und neu anlegen (A-3). A-36 nur, wenn die Behörde die interne Regel öffnet, dass ein Entwurfsverfasser nur sieht, was er eingereicht hat.
- Keine eigenen Aufgaben im Produkt sind A-18, A-23 bis A-25 und A-32.
- A-6 gehört dazu. Bauaufsicht und Fachstelle hatten „später“ gesagt, meinten aber nur die Rückfrage (A-31); die nachgereichte Unterlage muss als neue Fassung ins Produkt. Product Owner, UX Designer, Fachexperte, Data Analyst und Entwickler sehen A-6 als A-5, das auch nach der Beteiligung noch möglich ist.
- A-12 gehört dazu, als Teil von Bescheid erteilen (A-14): Die Bauaufsicht sieht dort, dass eine Stellungnahme verspätet ist, und übernimmt sie nur bewusst. Der Fachexperte hat seine Aussage berichtigt: Eine eigens festgehaltene Entscheidung verlangt die zitierte Stelle des Gesetzes nicht. Das tragen Product Owner, Bauaufsicht, UX Designer, Data Analyst und Entwickler mit.
- A-15 gehört dazu; es genügt, wenn es fertig ist, bevor die Bauaufsicht mit dem Produkt arbeitet.
- Nicht dazu gehört, was in der Idee schon ausgeschlossen ist: Bauantrag entgegennehmen, Anbindung an den Online-Assistenten, Beteiligung der Gemeinde, Überwachung der Genehmigung durch Fristablauf, andere Verfahrensarten und Länder, Zugang für den Bauherrn, eigene Oberfläche.
- Vorschlag des Product Owners, dem niemand widersprochen hat: Auch Unterschrift und Zustellung des Bescheids, Gebühren, Überwachung der Bauausführung und Auswertungen gehören nicht dazu.

### Widerspruch, entscheidet die Person

Keiner.

### Offen, klärt die Person

- O2.1 · Geben alle drei Fachstellen nur noch im Produkt ab, oder kommen weiter Briefe und E-Mails? Davon hängt ab, ob die Bauaufsicht Stellungnahmen selbst festhalten muss · betrifft A-11
  **Wahl (Person):** B: Briefe und E-Mails kommen weiter. A-11: ja.
- O2.2 · Darf der Entwurfsverfasser eine neue Fassung auch ohne Aufforderung einreichen? Keine Regel erlaubt oder verbietet es · betrifft A-20, A-21
  **Wahl (Person):** A: Ja, erlaubt. A-20, A-21: ja.
- O2.3 · Sollen Verfahren, die beim Start schon laufen, ins Produkt übernommen werden? Der Product Owner schlägt nein vor. Die Bauaufsicht weiß es nicht: Ohne Übernahme sieht sie eine Zeit lang an zwei Stellen nach, mit Übernahme muss sie Fassung und Ergebnis aus den Ordnern suchen; etwa 100 Beteiligungen sind offen · betrifft A-38
  **Wahl (Person):** A: Nein, nur neue Verfahren. A-38: nein.

## Frage 3 · Was baut worauf auf, und was wird zuerst gebraucht?

Runden: 2 (die zweite nur zu A-1 und A-17)

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Am wichtigsten für den Anlass: sehen, was fehlt (A-7, A-29, A-10), und keine veraltete Fassung (A-28, A-19, A-8, A-14). Folge: A-2, A-1, A-3, A-4, A-7, A-26, A-28, A-29, A-10, A-17, A-5 mit A-6, A-19, A-8, A-14, A-15. A-17 erst nach A-10, weil es vorher wenig Stand gibt. Von „später“ zuerst A-9, dann A-33 und A-34. |
| Vertreter der Benutzer (Bauaufsicht) | Zuerst geholfen wäre mit A-3, A-7, A-29 und A-10. Folge: A-1, A-2, A-3, A-4, A-7, A-29 mit A-11, A-10, A-17, A-5, A-19, A-8, A-6, A-14, A-15. Arbeiten kann sie mit dem Produkt erst, wenn alles bis A-15 da ist. |
| Vertreter der Benutzer (Entwurfsverfasser) | Zuerst geholfen wäre mit A-17, weil fast jede Woche ein Bauherr nach dem Stand fragt. A-17 nützt schon gleich nach A-3 und wächst mit. Danach A-19, dann A-20 und A-21. |
| Vertreter der Benutzer (Fachstelle) | Zuerst geholfen wäre mit A-26, A-28 und A-29 zusammen. Danach A-30. A-19 mit A-8 soll bald folgen, weil erst das die veraltete Fassung verhindert. A-17 eilt nicht. |
| UX Designer | Folge: A-1, A-2, A-3 mit A-17, A-4, A-7, A-26, A-28, A-29, A-10, A-5 mit A-6 und A-19, A-8, A-14, A-15. A-17 früh, weil sonst niemand ein angelegtes Verfahren wiederfindet. A-5 nie ohne A-19. |
| Fachexperte | Folge: A-1, A-2, A-3, A-4, A-7, A-26, A-28, A-29, A-10, A-17, A-5 mit A-6, A-19, A-8, A-14, A-15. Keine Regel verlangt A-4 oder A-5 vor A-7, auch nicht alle Stellungnahmen vor A-14, wenn die Frist abgelaufen ist und der Antrag ohne sie beurteilt werden kann. |
| Data Analyst | Nennt die Grundlage der Spalte „Baut auf“. Folge: A-1, A-2, A-3, A-4, A-7, A-26, A-28, A-29, A-10, A-5, A-6, A-19, A-8, A-14, A-15, A-17. A-17 steht nur wegen seiner Quellen hinten; ein erster Stand geht ab A-3. |
| Entwickler | Folge: A-2, A-3, A-4, A-7, A-26, A-28, A-29, A-10, A-5 mit A-6, A-19, A-8, A-17, A-14, A-15, A-1. Konten, Rollen und Fachstellen lassen sich zuerst fest vorgeben; verwalten kann zuletzt kommen, aber vor dem echten Betrieb. |

### Einig

- Grundreihenfolge: Anmelden (A-2), Verfahren anlegen (A-3), Vollständigkeit prüfen (A-4), Fachstellen beteiligen (A-7), dann die Fachstelle mit A-26, A-28, A-29, dann Überwachen (A-10), dann Nachbesserung und neue Fassung (A-5 mit A-6, A-19), erneute Beteiligung (A-8), Bescheid (A-14), Beenden ohne Bescheid (A-15).
- A-8 kommt vor A-14, sonst könnten wieder veraltete Auflagen in den Bescheid kommen.
- A-15 kommt zuletzt, aber bevor die Bauaufsicht mit dem Produkt arbeitet.
- Falls ja: A-11 zusammen mit A-29 und vor A-10; A-20 und A-21 nach A-19; A-38 zum Schluss vor dem Start.
- Zuerst gebraucht werden die Anmeldung (A-2) und dafür Konten mit Rolle und die drei Fachstellen. Sie sind am Anfang fest vorgegeben. Verwalten (A-1) wird zum Schluss gebaut, vor dem echten Betrieb. Zuerst nannten die meisten A-1 am Anfang; in der zweiten Runde stimmten alle zu.
- Ein angelegtes Verfahren mit seiner geltenden Fassung wiederfinden und ansehen gehört schon zu A-3. Der volle Stand für alle (A-17) wird nach A-8 und vor A-14 gebaut. Bis dahin zeigt A-10 der Bauaufsicht, was fehlt. In der ersten Runde lagen die Antworten zwischen „gleich nach A-3“ und „gegen Ende“; in der zweiten stimmten alle zu.
- Daraus folgt die Reihenfolge: A-2, A-3, A-4, A-7, A-26, A-28, A-29, A-10, A-5 mit A-6, A-19, A-8 mit A-30, A-17, A-14 mit A-12 und A-13, A-15, A-1.

### Widerspruch, entscheidet die Person

Keiner.

### Offen, klärt die Person

Nichts.

## Vorgemerkt für den kleinen Workshop

<!-- Einzelheiten einer Aufgabe, die eine Rolle von selbst genannt hat. Eine Zeile je Angabe. Hier entscheidet die Person nichts. -->

- A-3 · Entwurfsverfasser · Das Aktenzeichen kennt er nach dem Einreichen noch nicht.
- A-3 · Data Analyst · Das Verfahren muss mit dem Entwurfsverfasser verbunden sein, sonst sieht er es nicht.
- A-3 · Data Analyst · Woraus Bauantrag und Bauvorlagen bestehen, ist offen.
- A-3 · Entwickler · Größe und Format der Bauvorlagen fehlen; sie bestimmen, wie Dateien gespeichert werden.
- A-4 · Bauaufsicht · Für die drei Wochen der Vollständigkeitsprüfung fehlt eine Teamübersicht.
- A-5 · Entwurfsverfasser · Er muss merken, dass eine Aufforderung da ist; Schreiben gehen im Postfach unter.
- A-7 · Fachexperte · Die Anhörung entfällt, wenn die Stelle vorher in Textform zugestimmt hat; offen ist, wo das festgehalten wird (Data Analyst).
- A-7 · Fachexperte · Braucht es Zustimmung oder Einvernehmen, gilt Schweigen nach einem Monat als erteilt; ob das eine der drei Fachstellen betrifft, ist offen.
- A-7 · Bauaufsicht · Die Frist endet am nächsten Werktag, wenn sie auf Wochenende oder Feiertag fällt. Laut Fachexperte steht dazu nichts in der Idee.
- A-7 · Fachstelle · Unterlagen „nur zur Kenntnis“ sind heute oft nicht als solche erkennbar.
- A-8 · Product Owner, Data Analyst, Entwickler · Offen ist, was mit einer laufenden Beteiligung geschieht, wenn eine neue Fassung kommt.
- A-8 · Fachexperte · Wird eine Fachstelle nicht erneut beteiligt, kommen ihre früheren Auflagen nach der internen Regel nicht in den Bescheid; ob das gewollt ist, ist zu klären.
- A-10 · UX Designer · „Keine Stellungnahme“, „verspätet“ und „zu früherer Fassung“ müssen unterscheidbar sein.
- A-10 · UX Designer, Entwickler · Offen ist, ob das Produkt benachrichtigt oder jeder selbst nachsieht.
- A-10 · Bauaufsicht · Bei Urlaub oder Krankheit übernimmt ein Kollege.
- A-11, A-12 · Bauaufsicht · Es zählt der Tag des Eingangs, nicht der des Lesens.
- A-12 · Bauaufsicht · Die Entscheidung fällt mit der Leitung.
- A-13 · Bauaufsicht · Weitergemacht wird nach Vorlage bei der Leitung.
- A-14 · Bauaufsicht · Die Leitung unterschreibt den Bescheid.
- A-14 · Entwickler · Offen ist, ob der Bescheid als Dokument entsteht oder nur erfasst wird; die Zustellung ist schriftlich.
- A-15 · Fachexperte · Der Antrag gilt nur als zurückgenommen, wenn auf diese Folge hingewiesen wurde.
- A-17 · Entwurfsverfasser · Ob er den Inhalt der Stellungnahmen sehen darf, weiß er nicht.
- A-17 · Entwickler · Wer welches Verfahren sieht, betrifft alle Endpunkte und muss an jedem getestet werden.
- A-19 · Entwurfsverfasser · Meist reicht er nur die geänderten Pläne ein, nicht alle.
- A-25 · Entwurfsverfasser · Nach einer Übernahme hat er den Antrag nicht selbst eingereicht, muss ihn aber sehen.
- A-28 · Fachstelle · Bei einer neuen Fassung sagt heute niemand, was sich geändert hat.
- A-29 · Fachstelle, UX Designer · Vor dem Absenden muss die Fachstelle merken, ob inzwischen eine neuere Fassung da ist.
- A-29 · Fachstelle · Manchmal kommt erst ein Teil, der Rest folgt.
- A-29 · Fachstelle · Bei Bedenken liest eine Kollegin die Stellungnahme vorher.
- A-29 · Fachstelle · Anmerkungen im Plan gehen heute als Brief.
- A-30 · Fachstelle · Manchmal erklärt sie nur, dass die frühere Stellungnahme auch für die neue Fassung gilt.
- A-31 · Fachstelle · Während sie auf Unterlagen wartet, läuft die Frist weiter.
- A-9 · Bauaufsicht · Nötig auch vor dem Bescheid, wenn eine Ablehnung schon feststeht.
- A-11, A-12 · Product Owner · Umgang mit verspäteten Stellungnahmen und mit solchen per Brief oder E-Mail.
- A-13 · Product Owner, Fachexperte · Bescheid trotz fehlender Stellungnahme, erst nach Fristablauf; ist sie für die Rechtmäßigkeit nötig, trägt die Regel das nicht (Ableitung des Fachexperten).
- A-17 · Bauaufsicht · Gesucht wird nach Bauherr oder Grundstück, wenn das Aktenzeichen fehlt.
- A-19 · Entwurfsverfasser · Er schreibt dazu, welcher Plan welchen ersetzt, und arbeitet die Mängel Punkt für Punkt ab.
- A-25 · Fachexperte · Die interne Regel sagt, ein Entwurfsverfasser sieht nur Verfahren, die er eingereicht hat.
- A-28 · Fachstelle · Pläne heißen bei jedem Büro anders; sie sucht ihre heute aus vielen Dateien heraus.
- A-29 · Data Analyst · Woraus eine Auflage besteht, ist offen.
- A-30 · Fachstelle · Zum Vergleich braucht sie ihre alte Stellungnahme und die alten Pläne.
- A-32 · Fachexperte · Mitteilen verlängert die Frist nicht; nach der Frist gilt A-12.
- A-33 · Fachexperte · Die alte Stellungnahme bleibt erhalten; möglich ist nur eine zusätzliche.
- A-34 · Bauaufsicht · Anstoß war beide Male der Hinweis des Entwurfsverfassers.
- A-6, A-31 · Fachstelle · Rückfragen können per E-Mail gehen, die nachgereichte Unterlage muss aber ins Produkt.
- A-14 · Bauaufsicht · Zählt eine verspätete Stellungnahme, muss sie ihre Auflagen übernehmen können.
- A-5 · UX Designer · Wurde die Vollständigkeit irrtümlich bestätigt, muss Nachfordern noch möglich sein.
- A-15 · UX Designer · Auch ein doppelt angelegtes Verfahren muss so beendet werden können.
- A-7, A-29 · Entwickler · Beteiligung und Stellungnahme hängen an einer Fassung, nicht am Verfahren.
- A-17 · Entwickler · Die Sicht richtet sich besser nach dem zugeordneten Entwurfsverfasser als danach, wer eingereicht hat.
- A-11 · Entwickler · Eingangstag und Tag der Erfassung sind zu trennen, ebenso Fachstelle und Erfasser.
- A-29, A-14 · Entwickler · Mehrere Stellungnahmen und Bescheide müssen möglich sein, damit A-33 und A-34 später passen.
- A-14 · Bauaufsicht · Mit dem Bescheid müssen auch die offenen Beteiligungen enden, sonst erinnert sie Fachstellen umsonst.
- A-14 · UX Designer, Data Analyst · Die Bauaufsicht muss eine als falsch gemeldete Auflage weglassen können, solange es A-33 nicht gibt.
- A-12, A-14 · Fachexperte · Eine verspätete Stellungnahme bleibt im Normalfall unberücksichtigt und wird nur bewusst übernommen, auch bei „Bedenken“; sie muss zur letzten Fassung abgegeben sein.
- A-15 · UX Designer · Vor dem Beenden warnen, weil es vorerst kein Zurück gibt.
- A-16 · UX Designer, Data Analyst · Ein falsch zugeordneter Entwurfsverfasser sieht das Verfahren, bis die Zuordnung berichtigt ist.
- A-17, A-35 · Entwurfsverfasser · Eine verlängerte Frist will er im Stand sehen.
- A-37 · Fachexperte · Nur für irrtümlich beendete Verfahren; ein wirksam zurückgenommener Antrag lebt nicht wieder auf (Ableitung).
- A-38 · Entwickler · Eingang und Aufforderung müssten ein früheres Datum haben können.
- A-5 · UX Designer · Eine Aufforderung ohne A-19 könnte der Entwurfsverfasser nicht erfüllen.
- A-14 · Data Analyst · Festzuhalten ist, dass eine verspätete Stellungnahme bewusst übernommen wurde.
- A-14 · Entwickler · Eine verspätete Stellungnahme kommt nur durch ausdrückliche Auswahl in den Bescheid, nie von selbst; der Eingangstag muss gespeichert sein.
- A-1 · Entwickler · Zum Testen braucht es zwei Entwurfsverfasser und ein Konto je Fachstelle; das erste Administrationskonto ist fest vorgegeben.
- A-14 · Fachexperte · Ein Bescheid ganz ohne Beteiligung muss möglich bleiben, wenn keine Anhörung nötig ist.
- A-17 · Entwurfsverfasser · Beim Start muss der Stand zeigen, wenn die Bauaufsicht auf ihn wartet (A-5, A-6).
