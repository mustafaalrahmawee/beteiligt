# Whiteboard · breiter Workshop

- **Workshop:** beendet
- **Entstanden daraus:** docs/use-cases/use-cases.md

<!-- Workshop: läuft → beendet. Entstanden daraus: „–“, bis die Liste geschrieben ist; dann docs/use-cases/use-cases.md. -->

Leitung: Analyst. Teammitglieder: Product Owner, Vertreter der Benutzer (Benutzergruppe Bauaufsicht), Fachexperte, Data Analyst, Entwickler.

Nur der Analyst schreibt hier. Was hier steht, gilt erst, wenn die Person es bestätigt.

Kürzel: PO = Product Owner, VdB = Vertreter der Benutzer, FE = Fachexperte, DA = Data Analyst, EW = Entwickler.

## Fragen

1. Welche Aufgaben will jede Benutzergruppe mit dem Produkt erledigen?
2. Was gehört nicht dazu, und was kommt erst später?
3. Was baut worauf auf, und was wird zuerst gebraucht?
4. Welche Aufgaben entstehen erst, wenn ein Verfahren nicht wie geplant läuft?

## Aufgaben

<!-- Eine Zeile pro Aufgabe. Aufgabe: eine Tätigkeit mit ihrem Gegenstand, zum Beispiel „Bestellung prüfen“.
Genannt von: die Rollen, die sie genannt haben.
Gehört dazu: ja | später | nein | offen (W- oder O-Nummer). Baut auf: Nummern anderer Aufgaben | –. -->

| Nr | Aufgabe | Wer beginnt sie | Was er danach erreicht hat | Genannt von | Gehört dazu | Baut auf |
|---|---|---|---|---|---|---|
| A-1 | Erstes Konto der Administration bereitstellen | niemand | Es gibt ein Konto, mit dem die Administration beginnen kann. | EW | ja | – |
| A-2 | Konten, Rollen und Fachstellen verwalten | Administration (für die Konten der Entwurfsverfasser: O1.4) | Jeder Benutzer hat ein Konto mit Rolle, und die drei Fachstellen sind angelegt. | PO, FE, DA, EW (VdB: aus der Idee übernommen, nicht aus dem Alltag) | ja | A-1, A-3 |
| A-3 | Am Produkt anmelden | jede Benutzergruppe | Der Benutzer ist dem Produkt bekannt und sieht nur, was seiner Gruppe zusteht. | EW (als Voraussetzung, nicht als Aufgabe mit eigenem Ziel) | ja | A-1 |
| A-4 | Bauantrag über den Online-Assistenten des Landes einreichen | niemand (geschieht außerhalb des Produkts) | Es gibt einen Antrag mit Bauvorlagen, aus dem die Bauaufsicht ein Verfahren anlegen kann. | FE | nein | – |
| A-5 | Verfahren zu einem eingegangenen Bauantrag anlegen | Bauaufsicht | Der Bauantrag ist als Verfahren vorhanden, mit den eingereichten Bauvorlagen als erster Fassung. | PO, VdB, FE, DA, EW | ja | A-2, A-3 |
| A-6 | Vollständigkeit eines Bauantrags prüfen | Bauaufsicht | Es steht fest, ob der Antrag vollständig ist. | PO, VdB, FE, DA, EW | ja | A-5 |
| A-7 | Nachbesserung fordern | Bauaufsicht | Der Entwurfsverfasser weiß, welche Mängel er mit einer neuen Fassung beheben soll. | PO, VdB, FE, DA, EW | ja | A-5 |
| A-8 | Verfahren schließen, wenn Mängel nicht behoben werden | Bauaufsicht | Der Antrag gilt als zurückgenommen, und das Verfahren ist beendet. | VdB, FE | später | A-7 |
| A-9 | Fristen der Vollständigkeitsprüfung im Team überblicken | Bauaufsicht | Das Team sieht, welcher Antrag wie lange schon auf die Prüfung wartet. | VdB (als Wunsch) | später | A-5, A-6 |
| A-10 | Fachstellen beteiligen | Bauaufsicht | Jede nötige Fachstelle ist zu einer bestimmten Fassung mit Frist zur Stellungnahme aufgefordert. | PO, VdB, FE, DA, EW | ja | A-2, A-5; A-23, falls O1.3 „ja“ |
| A-11 | Eigene Beteiligungen einsehen | Fachstelle | Sie weiß, zu welcher Fassung sie bis wann Stellung nehmen soll. | PO, FE, EW | ja | A-10 |
| A-12 | Rückfrage einer Fachstelle klären oder fehlende Unterlage für sie nachfordern | Fachstelle stellt die Rückfrage, die Bauaufsicht klärt sie | Die Fachstelle hat, was ihr fehlte, und es ist sichtbar, dass noch keine Stellungnahme vorliegt. | VdB | später | A-10 |
| A-13 | Stellungnahme zu einer Fassung abgeben | Fachstelle | Die Stellungnahme liegt der Bauaufsicht vor, mit der Fassung und einem der drei Ergebnisse. | PO, FE, DA, EW (VdB: als Vermutung) | ja | A-10; im Gebrauch auch A-11 |
| A-14 | Stand eines Verfahrens einsehen | Bauaufsicht | Sie weiß für dieses Verfahren, welche Stellungnahme zu welcher Fassung vorliegt und welche fehlt. | PO, VdB, FE, DA, EW | ja | A-5, A-10, A-13 |
| A-15 | Offene und überfällige Beteiligungen des ganzen Teams überblicken | Bauaufsicht | Sie weiß über alle Verfahren hinweg, welche Stellungnahme fehlt und wo die Frist vorbei ist. | PO, VdB, FE, DA, EW | ja | A-10, A-13; A-25, falls O1.2 „ja“ |
| A-16 | Fehlende Stellungnahme nachfordern | Bauaufsicht | Die Fachstelle ist erinnert, und es ist festgehalten, dass und wann nachgefragt wurde. | VdB | später | A-10; im Gebrauch auch A-15 |
| A-17 | Über eine verspätete Stellungnahme entscheiden | Bauaufsicht | Am Verfahren steht, ob die verspätete Stellungnahme noch zählt. | VdB | ja | A-13 |
| A-18 | Neue Fassung der Bauvorlagen einreichen | Entwurfsverfasser | Die nachgebesserten Bauvorlagen liegen als weitere Fassung am Verfahren; die früheren bleiben unverändert. | PO, FE, DA, EW (VdB: als Vermutung) | ja | A-2, A-5 |
| A-19 | Nach einer neuen Fassung über erneute Beteiligung entscheiden | Bauaufsicht | Für jede Fachstelle steht fest, ob sie zur neuen Fassung erneut Stellung nehmen soll. | PO, VdB, FE, DA, EW | ja | A-10, A-18 |
| A-20 | Stand des eigenen Verfahrens einsehen | Entwurfsverfasser | Er weiß ohne Anruf, welche Fassung gilt, was noch fehlt und wie weit das Verfahren ist. | PO, FE, DA, EW (VdB: als Vermutung) | später | A-5, A-10, A-13 |
| A-21 | Beteiligungen beenden, wenn das Verfahren ohne Genehmigung endet | Bauaufsicht | Die Fachstellen mit offener Beteiligung wissen, dass keine Stellungnahme mehr nötig ist. | VdB | später | A-10 und A-8 oder A-22 |
| A-22 | Bescheid erteilen | Bauaufsicht | Das Verfahren ist mit Genehmigung, auch mit Auflagen aus den Stellungnahmen zur letzten Fassung, oder mit Ablehnung abgeschlossen. | PO, VdB, FE, DA, EW | ja | A-5, A-13, A-17 |
| A-23 | Feiertage für das Rechnen der Frist pflegen | offen (O1.3) | Die Frist einer Beteiligung berücksichtigt die Feiertage. | VdB (als Voraussetzung) | offen (O1.3) | – |
| A-24 | Stand eines Verfahrens einsehen, an dem sie beteiligt ist | Fachstelle | Sie sieht, wo das Verfahren steht und welche Stellungnahme noch fehlt. | DA | später | A-10, A-13 |
| A-25 | Stellungnahme eintragen, die als Brief oder E-Mail eingegangen ist | Bauaufsicht | Die Stellungnahme der Fachstelle liegt am Verfahren vor, obwohl die Fachstelle sie nicht selbst abgegeben hat. | VdB (als Frage); DA, EW (wäre eine weitere Aufgabe) | offen (O1.2) | A-10 |
| A-26 | Falsche Angabe an einem Verfahren, einer Stellungnahme oder einem Bescheid berichtigen | offen (O2.2) | Am Verfahren steht die richtige Angabe, und die frühere bleibt erhalten. | DA (als Frage); VdB (berichtigt heute an seiner Tabelle) | offen (O2.2) | A-5, A-13, A-22 |
| A-27 | Laufende Verfahren und Beteiligungen beim Start übernehmen | offen (O3.1) | Die Beteiligungen, die beim Start schon laufen, stehen im Produkt, und der Überblick stimmt vom ersten Tag an. | VdB (als Frage) | offen (O3.1) | A-5, A-10 |
| A-28 | Verfahren beenden, wenn der Antrag zurückgenommen wird | Bauaufsicht | Das Verfahren ist ohne Bescheid beendet, und der Grund ist sichtbar. | VdB | später | A-5 |
| A-29 | Festhalten, dass ein Verfahren ohne die Stellungnahme einer Fachstelle weitergeht | Bauaufsicht | Die Beteiligung gilt nicht mehr als fehlend, und der Bescheid kann kommen. | VdB, DA | ja | A-10 |
| A-30 | Einzelne Beteiligung zurücknehmen, die irrtümlich angelegt oder nicht mehr nötig ist | Bauaufsicht | Die Fachstelle ist nicht mehr gefragt, und der Überblick zeigt die Stellungnahme nicht mehr als fehlend. | PO, DA, EW (VdB kennt es aus dem Alltag nicht) | ja | A-10 |
| A-31 | Mitteilung einer Fachstelle festhalten, dass sie länger braucht oder ein Teil noch folgt | Fachstelle | Es ist sichtbar, dass noch keine vollständige Stellungnahme vorliegt; die Frist bleibt. | VdB | später | A-10 |
| A-32 | Verfahren einer abwesenden Kollegin weiterführen | Bauaufsicht | Eingänge und Entscheidungen bleiben in ihren Verfahren nicht liegen. | VdB | nein (keine eigene Aufgabe, siehe Frage 4 · Einig) | – |
| A-33 | Neue Fassung eintragen, die nicht über das Produkt gekommen ist | Bauaufsicht | Die Fassung liegt am Verfahren, obwohl der Entwurfsverfasser sie als E-Mail oder über den Online-Assistenten geschickt hat. | VdB | offen (O4.1) | A-5; im Gebrauch auch A-19 |
| A-34 | Nach dem Bescheid eine Fachstelle erneut prüfen lassen und den Bescheid ändern | Bauaufsicht, nach Hinweis des Entwurfsverfassers | Der Bescheid passt wieder zu den Bauvorlagen. | VdB | später | A-10, A-22 |
| A-35 | Ansprechpartner einer Fachstelle nachsehen | Bauaufsicht | Auch ein weniger geübter Kollege weiß, wen er anrufen kann. | VdB (als Wunsch) | später | A-2 |
| A-36 | Verfahren einem anderen Entwurfsverfasser übergeben | Bauaufsicht (EW; DA weiß es nicht) | Der neue Entwurfsverfasser sieht das Verfahren und kann eine neue Fassung einreichen. | EW, DA | später | A-2, A-5 |
| A-37 | Festhalten, dass die Anhörung einer Fachstelle entfällt, weil sie vorher zugestimmt hat | Bauaufsicht | Am Verfahren steht, warum die Fachstelle nicht beteiligt wird. | FE | offen (O4.2) | A-2, A-5 |
| A-38 | Festhalten, dass eine Zustimmung oder ein Einvernehmen als erteilt gilt | Bauaufsicht | Am Verfahren steht, dass die Stelle nicht innerhalb eines Monats verweigert hat. | FE (nur, falls eine Fachstelle eine Zustimmung statt einer Stellungnahme gibt) | offen (O4.2) | A-10 |

## Frage 1 · Welche Aufgaben will jede Benutzergruppe mit dem Produkt erledigen?

Runden: 1

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Nennt A-2, A-5, A-6, A-10, A-11, A-13, A-14, A-18, A-19, A-20, A-22; nach dem Gegenlesen auch A-7 als eigene Aufgabe und A-15 neben A-14, beide als Muss. Vorher nötig: Konten und Fachstellen. Maßstab ist der Anlass der Leitung: keine Prüfung einer veralteten Fassung, und die Bauaufsicht sieht ohne Nachfragen, welche Stellungnahme fehlt. A-4 ist keine Aufgabe des Produkts, A-3 eine Voraussetzung. A-8, A-9, A-12, A-16, A-17, A-21, A-23 stehen nicht in der Idee; ob sie dazugehören, klärt Frage 2. |
| Vertreter der Benutzer | Nennt aus dem Alltag der Bauaufsicht A-5, A-6, A-7, A-8, A-9, A-10, A-12, A-14, A-15, A-16, A-17, A-19, A-21, A-22; als Vermutung für andere Gruppen A-13, A-18, A-20. Vorher nötig: Feiertage (A-23) und, aus der Idee übernommen, Konten und Fachstellen. Am wichtigsten ist ihm A-15 für das ganze Team; A-14 braucht er bei Anrufen und vor dem Bescheid. Eingänge und Fristen will er nicht mehr von Hand eintragen. Entwurfsverfasser haben heute kein Konto. |
| Fachexperte | Nennt, soweit die Regeln der Idee es tragen, A-5, A-6, A-7, A-8, A-10, A-11, A-13, A-18, A-19, A-20, A-22 und den Stand der Stellungnahmen (A-14 und A-15; die Regeln tragen beides, schreiben keines vor). Vorher nötig: der eingegangene Bauantrag (A-4) und A-2. A-8 und A-17 folgen aus dem Gesetz; ob das Produkt sie abbildet, entscheidet der Product Owner. Zu A-12, A-16, A-21 nennt die Idee keine Regel, es widerspricht ihnen auch keine. |
| Data Analyst | Nennt A-2, A-5, A-6, A-7, A-10, A-13, A-18, A-19, A-22, „fehlende Stellungnahmen sehen“ (nach dem Gegenlesen: A-14 und A-15 als zwei Aufgaben) und „Stand des Verfahrens einsehen“ für Entwurfsverfasser (A-20) und Fachstelle (A-24). Vorher nötig: Konten und Fachstellen. Zu jedem Ding gibt es eine Aufgabe, bei der es entsteht, außer Auflage und Feiertage. A-4 legt im Produkt nichts an. Er fragt, ob ein Verfahren noch anders ohne Genehmigung endet als durch A-8 und die Ablehnung (geht in Frage 4). |
| Entwickler | Nennt A-1, A-2, A-3 als Voraussetzung, dazu A-5, A-6, A-7, A-10, A-11, A-13, A-14, A-15, A-18, A-19, A-20, A-22. Fast alles hängt an A-5. A-3 hat kein eigenes Ziel eines Benutzers, muss aber eigens gebaut werden und in der Reihenfolge sichtbar bleiben. An A-4 ist nichts zu bauen. Die Aufgaben, die nur der VdB nennt, lassen sich bauen, aus der Idee aber nicht herleiten. |

### Einig

- Alle fünf nennen A-2, A-5, A-6, A-7, A-10, A-13, A-14, A-15, A-18, A-19, A-20 und A-22.
- Konten und Fachstellen müssen vorhanden sein, bevor eine andere Aufgabe erledigt werden kann.
- „Nachbesserung fordern“ (A-7) ist eine eigene Aufgabe: Sie hat ein eigenes Ergebnis für den Entwurfsverfasser, und die Bauaufsicht fordert auch später ohne Vollständigkeitsprüfung nach (vorher W1.1; PO hat seine Antwort geändert).
- Die Bauaufsicht braucht den Stand eines Verfahrens (A-14) und den Überblick über alle Verfahren des Teams (A-15) als zwei Aufgaben (vorher W1.2).
- A-4 geschieht außerhalb des Produkts (PO, DA, EW; FE nennt es als Voraussetzung von außen).

### Widerspruch, entscheidet die Person

<!-- Nur, was ändert, ob eine Aufgabe dazugehört, wer sie beginnt oder wann sie gebaut wird. Sonst: „Keiner.“ -->

Keiner.

### Offen, klärt die Person

<!-- Nur, was die Liste braucht. Sonst: „Nichts.“ -->

- O1.2 · Kommen Stellungnahmen weiter auch als Brief oder E-Mail, sodass die Bauaufsicht sie für die Fachstelle einträgt (A-25)? Keine Rolle weiß es. Heute kommt etwa jede fünfte als Brief (VdB); die Regeln der Idee schreiben den Fachstellen keinen Weg vor (FE). · betrifft A-25, A-13
  **Wahl (Person):** Nein. Die drei Fachstellen geben ihre Stellungnahme nur im Produkt ab. A-25 gehört nicht dazu.
- O1.3 · Gehört das Pflegen der Feiertage dazu, und wer beginnt es (A-23)? Der VdB braucht sie heute beim Rechnen der Frist und weiß nicht, wer sie pflegt. Die Idee nennt keine Feiertage; der FE kennt nur eine allgemeine Regel, die ihm nicht vorliegt und nicht nachgelesen ist. · betrifft A-23, A-10
  **Wahl (Person):** Nein. Das Pflegen der Feiertage gehört nicht dazu. A-23 gehört nicht dazu.
- O1.4 · Wer legt das Konto eines Entwurfsverfassers an? Die Idee sagt, die Administration verwaltet Konten; PO und EW lesen das auch für die Entwurfsverfasser, belegen können sie es nicht. Heute haben Entwurfsverfasser kein Konto (VdB). Ein anderer Weg wäre eine weitere Aufgabe. · betrifft A-2
  **Wahl (Person):** Die Administration legt das Konto eines Entwurfsverfassers an, mit A-2. Einen anderen Weg gibt es nicht.

## Frage 2 · Was gehört nicht dazu, und was kommt erst später?

Runden: 1

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Entscheidet nach dem Nutzen. Ja: A-1, A-2, A-3, A-5, A-6, A-7, A-10, A-11, A-13, A-14, A-15, A-18, A-19, A-22; an diesem Weg hängen beide Ziele der Leitung. Nach dem Gegenlesen: A-17 ja und vor A-22, weil eine Auflage aus einer Stellungnahme, die nicht zählt, derselbe Fehler wäre wie der Anlass; A-20 später, als erste der späteren. Später: A-16, A-12, A-8, A-21, A-9, A-24. Nein: A-4. A-22 hält Abschluss und Auflagen fest; Text, Unterschrift und Zustellung bleiben außerhalb. A-25 wäre Muss, wenn Briefe bleiben. Den Rang unter den späteren legt er fest, wenn der Entwickler Aufwand und Risiko genannt hat. |
| Vertreter der Benutzer | Von Anfang an: A-5, A-6, A-7, A-10, A-13, A-14, A-15, A-18, A-19; fehlt eine, führt er seine Tabelle daneben weiter. A-22 nur so weit, dass am Verfahren der Abschluss und die Auflagen zur letzten Fassung stehen. A-11 als Vermutung ja. Später: A-8, A-9, A-12, A-16, A-20, A-21. Nach dem Gegenlesen: A-17 zusammen mit A-22, weil der Sachbearbeiter sonst bei etwa jeder achten Stellungnahme in der Akte nachschlägt. Nein: A-4. A-23 braucht er sehr, sobald das Produkt die Frist rechnet; A-25 von Anfang an, wenn Briefe bleiben. Zu A-1, A-2, A-3, A-24 sagt er nichts. |
| Fachexperte | Eine Regel verlangt A-5, A-6, A-7, A-10, A-13, A-18, A-19, A-22; als seine Ableitung auch A-2, A-3, A-11, A-14. Zu A-17: Das Gesetz verpflichtet die Bauaufsicht zu entscheiden, sagt aber nicht, wo sie es festhält; das Produkt darf Auflagen einer verspäteten Stellungnahme nur nicht von selbst in den Bescheid geben. Keine Regel verlangt den Bescheid als Schriftstück im Produkt. Später möglich ohne Regelverstoß: A-8, A-9, A-15, A-20, A-24. Abschnitt 6 schließt A-4 aus. Keine Regel zu A-1, A-12, A-16, A-21, A-23, A-25. |
| Data Analyst | Urteilt nur danach, wo ein Ding entsteht und gelesen wird. Von Anfang an nötig: A-1, A-2, A-5, A-10, A-11, A-13, A-22. Später möglich: A-7, A-18, A-19 nur zusammen; A-6; A-8, A-12, A-16, A-17, A-21; A-9, A-14, A-15, A-20, A-24. Nein: A-4. Beteiligung und Stellungnahme müssen ihre Fassung von Anfang an nennen. Zu A-3, A-23, A-25 sagt er nichts. Ohne A-17 fehlt A-22 für verspätete Stellungnahmen die Angabe, ob ihre Auflagen in den Bescheid gehören. Die Idee sagt nicht, ob etwas berichtigt werden darf (O2.2). |
| Entwickler | Erster Umfang als kürzester durchgängiger Weg: A-1, A-2, A-3, A-5, A-6, A-7, A-10, A-11, A-13, A-14, A-18, A-19, A-22. Ohne Umbau später: A-9, A-15, A-20, A-24, A-12, A-16, A-25. Später nur mit Umbau: A-8, A-21, A-17 (besser vor A-22 entschieden). A-22 ist klein, wenn nur Abschluss und Auflagen festgehalten werden. Nichts zu bauen: A-4. Teuer oder riskant: A-5 und A-18, falls Dateien abgelegt werden; A-22, falls das Produkt den Bescheid als Schriftstück erzeugt; A-23 mit A-10, weil eine falsch gerechnete Frist nicht auffällt. |

### Einig

- Zum ersten Umfang gehören A-1, A-2, A-3, A-5, A-6, A-7, A-10, A-11, A-13, A-14, A-15, A-17, A-18, A-19, A-22. PO und VdB wollen A-15 von Anfang an; FE, DA und EW sprechen nicht dagegen.
- A-17 gehört in den ersten Umfang und kommt vor oder mit A-22 (vorher W2.1; PO und VdB haben ihre Antwort geändert).
- Später kommen A-8, A-9, A-12, A-16, A-20, A-21, A-24. A-20 ist die erste der späteren (vorher W2.2; PO hat seine Antwort geändert).
- A-22 hält am Verfahren den Abschluss (Genehmigung oder Ablehnung) und die Auflagen aus den Stellungnahmen zur letzten Fassung fest. Text, Unterschrift und Zustellung des Bescheids bleiben außerhalb (vorher O2.1; PO, VdB, FE, EW; der PO nennt es seine Entscheidung, nicht aus der Idee belegt).
- A-4 gehört nicht zum Produkt.
- Nicht dazu gehören nach der Idee: eine Oberfläche, die Anbindung an den Online-Assistenten, ein Zugang für den Bauherrn, die Beteiligung der Gemeinde, das Überwachen der Frist nach Art. 68 Abs. 2 BayBO, andere Anträge als nach Art. 59 und 60 BayBO, andere Bundesländer, das Löschen.
- A-23 und A-25 hängen an O1.3 und O1.2. Gilt O1.2 mit „ja“, ist A-25 für PO und VdB von Anfang an nötig, weil A-15 sonst etwa jede fünfte Stellungnahme zu Unrecht als fehlend zeigt. Braucht die Frist Feiertage, müssen sie vor A-10 da sein (DA, EW).

### Widerspruch, entscheidet die Person

<!-- Nur, was ändert, ob eine Aufgabe dazugehört, wer sie beginnt oder wann sie gebaut wird. Sonst: „Keiner.“ -->

Keiner.

### Offen, klärt die Person

<!-- Nur, was die Liste braucht. Sonst: „Nichts.“ -->

- O2.2 · Gehört das Berichtigen dazu, und wer beginnt es (A-26)? Die Idee schließt nur das Löschen und das Ändern einer Fassung aus; ob eine abgegebene Stellungnahme, ein Bescheid oder die Angaben eines Verfahrens berichtigt werden dürfen, sagt sie nicht (DA). Der VdB berichtigt heute an seiner Tabelle, zum Beispiel wenn eine Stellungnahme dem falschen Verfahren zugeordnet ist; wie oft, hat er nicht gezählt. · betrifft A-26
  **Wahl (Person):** Nein. Das Berichtigen gehört nicht dazu. A-26 gehört nicht dazu.

## Frage 3 · Was baut worauf auf, und was wird zuerst gebraucht?

Runden: 1

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Rang nach dem Nutzen im ersten Umfang, nach den Voraussetzungen A-1, A-2, A-3, A-5: A-10, A-13, A-15, A-11, A-14, A-18, A-19, A-7, A-17, A-22, A-6. An A-10, A-13 und A-15 hängen beide Ziele der Leitung; A-6 steht nach dem Nutzen hinten, nicht nach dem Ablauf. Rang der späteren zuerst A-20, A-16, A-8, A-21, A-9, A-12, A-24; nach dem Gegenlesen A-16, A-20, A-12, A-21, A-9, A-8, A-24, weil der VdB die Häufigkeit kennt und das Produkt mit der Bauaufsicht beginnt. Die Stelle von A-6 ist ihm gleich, solange A-10, A-13 und A-15 nicht später benutzbar werden. |
| Vertreter der Benutzer | Im Alltag: A-5, A-6, bei Mängeln A-7 und A-18, dann A-10, A-13, A-22; dazwischen laufend A-14, A-15 und nach Anlass A-12, A-16, A-17, A-19, A-21. Er beteiligt erst nach A-6; ob das eine feste Regel ist, weiß er nicht. Die Tabelle legt er ab A-15 weg; dafür braucht er A-5, A-10, A-13, A-15, A-19 für alle vier Sachbearbeiter. Am meisten Handarbeit nimmt ihm A-13 ab, dann A-10; allein helfen ihm A-5, A-6, A-14, A-15, A-22 nichts. Von den späteren fehlt ihm zuerst A-16, dann A-20, A-12, A-21, A-9, zuletzt A-8. Mit A-20 vor A-16 könnte er leben; A-12 hinter A-9 passt nicht zu seinem Alltag. Dass A-6 im Produkt später kommt, stört ihn nicht, solange es ihn nicht am Beteiligen hindert. |
| Fachexperte | Die Regeln tragen: A-6, A-10, A-18 nach A-5; A-7 nach festgestellten Mängeln; A-8 nach A-7; A-11, A-13 nach A-10; A-17 nach A-13; A-19 nach A-18; A-22 nach A-13 und A-17. Keine Regel bindet A-10 an A-6, A-18 an A-7 oder A-22 an vollständige Stellungnahmen. A-18 darf nicht ohne A-19 in Betrieb gehen, und A-14, A-15, A-22 müssen von Anfang an nach Fassung unterscheiden. Die Regel, wer welche Verfahren sieht, gilt ab der ersten Aufgabe, die ein Verfahren zeigt. Geht das Produkt mit A-10 und A-13 in Betrieb, bevor A-18 und A-19 da sind, kommt eine weitere Fassung außerhalb an; das widerspricht der internen Vorschrift zum Nachreichen. |
| Data Analyst | Zuerst gebraucht wird A-5: Verfahren und erste Fassung lesen fast alle Aufgaben; davor stehen nur A-1 und A-2. Der zweite Knoten ist A-10. Die direkten Voraussetzungen stehen in der Spalte „Baut auf“. Die Voraussetzungen von A-18 und A-20 hängen an der Zuordnung des Entwurfsverfassers zum Verfahren (O1.4 und bei A-5 vorgemerkt). Auf A-26 baut nichts. A-13 auf A-11 und A-16 auf A-15 sind Reihenfolgen des Arbeitens, keine Dinge. A-22 baut auch direkt auf A-5, A-18 braucht das Konto des Entwurfsverfassers. |
| Entwickler | Reihenfolge des Bauens im ersten Umfang: A-1, A-3, A-2, A-5, A-6, A-10, A-11, A-13, A-14, A-15, A-7, A-18, A-19, A-17, A-22. A-6 steht vor A-10, weil er nicht weiß, ob vorher beteiligt werden darf. Frei sind: der Strang Beteiligung (A-10, A-11, A-13, A-14, A-15) gegen den Strang Nachbesserung (A-7, A-18, A-19), A-14 gegen A-15, A-17 zwischen A-13 und A-22, die späteren untereinander außer A-8 vor A-21. A-22 kommt zuletzt. Nach dem Gegenlesen: Auch die Stelle von A-6 ist frei. Der Umbau für A-8 und A-21 wächst nicht mit dem Warten, wenn das Ende bei A-22 mitgedacht ist. |

### Einig

- Zuerst gebraucht werden A-1, A-3 und A-2, danach A-5. Auf A-5 baut fast alles; der zweite Knoten ist A-10.
- Im ersten Umfang wird der Strang Beteiligung (A-10, A-11, A-13, A-14, A-15) vor dem Strang Nachbesserung (A-7, A-18, A-19) gebaut; so ordnen ihn PO nach dem Nutzen und EW nach dem Bauen. A-17 kommt nach A-13 und vor A-22, A-22 zuletzt.
- Die Stelle von A-6 im ersten Umfang ist frei: Keine Regel bindet A-10 an A-6, das Bauen kostet an keiner Stelle mehr, und PO und VdB ist sie gleich, solange A-10, A-13 und A-15 nicht später benutzbar werden (vorher W3.1).
- A-18 und A-19 gehen zusammen in Betrieb, damit keine Stellungnahme zu einer früheren Fassung für die neue zählt (FE; PO und EW ordnen sie hintereinander).
- A-18 ist nicht an A-7 gebunden: Das Gesetz erlaubt das Nachreichen auch ohne Aufforderung (FE).
- Rang der späteren: A-16, A-20, A-12, A-21, A-9, A-8, A-24 (vorher W3.2; PO hat die Reihe des VdB übernommen). A-8 darf hinten stehen, weil der Umbau nicht wächst, wenn das Ende ohne Genehmigung bei A-22 mitgedacht ist (EW). A-21 geht vor A-8, weil es die Ablehnung in A-22 als Ende schon gibt (EW auf Nachfrage).
- Was vor dem Bauen entschieden sein muss: O1.4 vor A-2, O1.3 vor A-10, O1.2 vor A-13 und spätestens vor A-15, O2.2 vor A-5, A-13 und A-22, O3.1 vor A-10 (EW, DA, FE).
- Hinweis des FE zur Inbetriebnahme, nicht zur Reihenfolge des Bauens: Wird mit A-10 und A-13 gearbeitet, bevor A-18 und A-19 da sind, kommt eine weitere Fassung außerhalb des Produkts an.

### Widerspruch, entscheidet die Person

<!-- Nur, was ändert, ob eine Aufgabe dazugehört, wer sie beginnt oder wann sie gebaut wird. Sonst: „Keiner.“ -->

Keiner.

### Offen, klärt die Person

<!-- Nur, was die Liste braucht. Sonst: „Nichts.“ -->

- O3.1 · Gehört das Übernehmen der laufenden Verfahren und Beteiligungen dazu, und wer beginnt es (A-27)? Keine Rolle weiß es, und die Idee nennt keine Regel. Dem VdB ist lieber, dass die rund 100 laufenden Beteiligungen beim Start im Produkt stehen; von Hand über A-5 und A-10 schätzt er mindestens einen Arbeitstag für das Team, sonst läuft seine Tabelle mindestens einen Monat daneben. Der PO braucht nur, dass A-15 ab einem bekannten Tag vollständig ist. Der EW kann ein einmaliges Einspielen noch nicht schätzen. · betrifft A-27, A-10, A-15
  **Wahl (Person):** Nein. Laufende Verfahren und Beteiligungen werden nicht übernommen; ins Produkt kommen nur neue Bauanträge. A-27 gehört nicht dazu.

## Frage 4 · Welche Aufgaben entstehen erst, wenn ein Verfahren nicht wie geplant läuft?

Runden: 2 (Runde 2 nur zu W4.1, mit Product Owner und Vertreter der Benutzer)

Schon aus den Fragen 1 bis 3 in der Tabelle: A-7, A-8, A-12, A-16, A-17, A-19, A-21, A-25, A-26.

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Die Fälle, an denen die Ziele der Leitung hängen, sind durch A-15, A-16, A-17 und A-19 gedeckt. Als Vermutung nennt er A-30, später. Für jedes Ende eines Verfahrens gilt aus dem Geschäftsziel: Danach steht keine seiner Beteiligungen mehr als fehlend in A-15. Ein Zurückziehen des Antrags nennt die Idee nicht. Die Idee nennt aber die Genehmigung, die nach einer Frist als erteilt gilt; wie ein solches Verfahren im Produkt endet, sagt sie nicht. Nach dem Gegenlesen: A-28, A-31, A-34, A-35, A-36 später; A-33 nein, weil die interne Vorschrift jede weitere Fassung in Beteiligt verlangt; A-37 und A-38 hängen an O4.2; A-29 und A-30 sind für ihn eine Aufgabe; A-32 ist eine Eigenschaft aller Aufgaben der Bauaufsicht. Runde 2: Er nimmt A-29 mit A-30 zusammen mit A-22 in den ersten Umfang, weil das Ziel der Leitung nur trägt, wenn „fehlt“ von „bewusst ohne sie weiter“ zu unterscheiden ist. |
| Vertreter der Benutzer | Nennt aus dem Alltag A-28 (später, mit A-8 und A-21), A-29 (von Anfang an mit A-22, sonst hängt der Abschluss an einer Stellungnahme, die nie kommt), A-31 (später, mit A-12), A-32 (von Anfang an, so weit, dass jeder im Team in jedem Verfahren arbeiten kann), A-33 (wie A-25, falls dieser Weg bleibt), A-34 (später, zweimal im letzten Jahr), A-35 (später, Wunsch). Er weiß nicht, ob eine falsche Fachstelle beteiligt wird, eine Fachstelle ihre Stellungnahme ersetzen will oder der Entwurfsverfasser wechselt. Nach dem Gegenlesen: A-29 und A-30 sind für ihn zwei Aufgaben; bei A-29 war die Stellungnahme nötig und blieb aus, das muss sichtbar bleiben. Für A-32 reicht ihm, dass jeder im Team in jedem Verfahren alles tun kann. Zu A-36, A-37, A-38 weiß er nichts. Runde 2: Mit A-29 später könnte er leben, wenn A-22 den Abschluss bei offener Beteiligung zulässt; es kostet ihn, dass der Fall bis zum Abschluss in A-15 als fehlend steht und seine Vertretung die Notiz nicht sieht. |
| Fachexperte | Zwei Fälle nennt eine Regel ohne Aufgabe in der Tabelle: A-37 (das Gesetz erlaubt, nicht zu beteiligen; das Festhalten verlangt keine Regel) und A-38 (nur, falls eine Fachstelle eine Zustimmung gibt; das weiß er nicht). Das Nachreichen ohne Aufforderung deckt A-18. Zum Zurückziehen des Antrags nennt die Idee keine Regel; er kennt es nur als allgemeinen Grundsatz, nicht nachgelesen. Abschnitt 6 schließt nur das Überwachen der Frist nach Art. 68 Abs. 2 BayBO aus, nicht den Abschluss eines solchen Verfahrens. Nach dem Gegenlesen: A-29 trägt das Gesetz als seine Ableitung. Zu A-33 passen interne Vorschrift und Verordnung nicht ganz zusammen; die Verordnung nennt neben dem eröffneten Weg den Online-Assistenten, eine E-Mail nennt keine von beiden. Zu A-34 nennt die Idee keine Regel. |
| Data Analyst | Lücken bei Beteiligung und Verfahren: Eine Beteiligung bleibt offen, obwohl keine Stellungnahme mehr kommt oder gebraucht wird (A-29, A-30; A-21 gilt nur für das Ende ohne Genehmigung). Eine Beteiligung zu einer überholten Fassung müsste A-19 mit erledigen. Keine Aufgabe ändert die Zuordnung des Entwurfsverfassers (A-36). Ein irrtümlich oder doppelt angelegtes Verfahren hängt an O2.2. Bei Konto, Fachstelle, Fassung, Auflage und Bescheid fehlt ihm keine Aufgabe. Nach dem Gegenlesen: A-29 und A-30 sind am Ding ein Vorgang mit verschiedenem Grund und lassen sich als zwei Aufgaben trennen. |
| Entwickler | Nennt A-30 und A-36, beide später anfügbar, dazu Konto sperren und Zugang erneuern als Teil von A-2. Ein Verfahren, das in der Bauaufsicht niemand weiterführt, sitzt nicht fest, weil die Bauaufsicht alle Verfahren sieht. Im ersten Umfang mitzudenken sind A-8 und A-21, A-25, A-26, A-27; A-12 und A-16 brauchen nichts vorab. Nachtrag zu Frage 3: A-21 geht vor A-8, weil es die Ablehnung in A-22 als Ende schon gibt. Nach dem Gegenlesen: A-29 und A-30 sind für das Bauen eine kleine Aufgabe, später ohne Umbau anfügbar; A-32 ist keine eigene Aufgabe. Mitzudenken sind auch A-28, A-29, A-30, A-34, A-36 und, falls O4.2 „ja“, A-38. |

### Einig

- A-32 ist keine eigene Aufgabe: Jeder in der Bauaufsicht kann in jedem Verfahren arbeiten, und das gilt für alle ihre Aufgaben von Anfang an (vorher W4.2; VdB, PO, EW). Der PO nennt es seine Annahme, weil die Idee nur sagt, die Bauaufsicht „sieht“ alle Verfahren.
- Später kommen A-28, A-31, A-34, A-35, A-36 (PO; VdB für A-28, A-31, A-34, A-35; EW für A-36).
- Konto sperren und Zugang erneuern gehören zu A-2 und damit in den ersten Umfang (EW).
- A-29 und A-30 gehören in den ersten Umfang und kommen zusammen mit A-22 (vorher W4.1; der PO hat in Runde 2 seine Antwort geändert, der VdB wollte A-29 von Anfang an und könnte auch mit später leben; der EW nennt den Aufwand klein).
- Rang der späteren nach dem PO: A-16, A-20, A-12, A-31, A-21, A-28, A-36, A-9, A-8, A-34, A-37, A-35, A-24. A-37 steht dort nur, falls O4.2 ergibt, dass es vorkommt.

### Widerspruch, entscheidet die Person

<!-- Nur, was ändert, ob eine Aufgabe dazugehört, wer sie beginnt oder wann sie gebaut wird. Sonst: „Keiner.“ -->

Keiner.

### Offen, klärt die Person

<!-- Nur, was die Liste braucht. Sonst: „Nichts.“ -->

- O4.1 · Kommt eine weitere Fassung auch künftig außerhalb des Produkts an, sodass die Bauaufsicht sie einträgt (A-33)? Der VdB weiß es nicht; heute kommen alle als E-Mail oder über den Online-Assistenten. Der PO sagt nein, weil die interne Vorschrift jede weitere Fassung in Beteiligt verlangt und eine Fassung daneben wieder der Anlass wäre. Der FE sagt, die Regeln erlauben und verbieten es nicht; die Verordnung nennt neben dem eröffneten Weg auch den Online-Assistenten. · betrifft A-33, A-18
  **Wahl (Person):** Nein. Jede weitere Fassung reicht der Entwurfsverfasser im Produkt ein. A-33 gehört nicht dazu.
- O4.2 · Gibt eine der drei Fachstellen statt einer Stellungnahme eine Zustimmung oder ein Einvernehmen, das nach einem Monat als erteilt gilt (A-38), und kommt es vor, dass eine Fachstelle nicht beteiligt wird, weil sie vorher zugestimmt hat (A-37)? Keine Rolle weiß es. Bei „ja“ zu A-38 muss das vor A-10 entschieden sein (EW) und käme früh (PO); A-37 käme nach dem PO spät. · betrifft A-37, A-38, A-10, A-13
  **Wahl (Person):** Nein. Die drei Fachstellen geben nur Stellungnahmen ab, und jede nötige Fachstelle wird beteiligt. A-37 und A-38 gehören nicht dazu.

## Vorgemerkt für den kleinen Workshop

<!-- Einzelheiten einer Aufgabe, die eine Rolle von selbst genannt hat. Eine Zeile je Angabe. Hier entscheidet die Person nichts. -->

- A-5 · VdB · Das Verfahren steht mit Aktenzeichen, Bauherr, Entwurfsverfasser, Grundstück und Tag des Eingangs da; etwa acht neue Verfahren je Woche im Team.
- A-5 · DA, FE, EW · Keine Regel sagt, wie ein Entwurfsverfasser dem Verfahren zugeordnet wird, das die Bauaufsicht anlegt; EW und VdB sehen die Zuordnung beim Anlegen.
- A-5, A-18 · EW · Unbekannt ist, ob die Bauvorlagen als Dateien abgelegt werden oder nur als Verweis; das bestimmt den Aufwand.
- A-6 · FE · Das Gesetz gibt für die Prüfung drei Wochen nach Eingang.
- A-7 · FE, EW · Die Aufforderung nennt eine Frist, bis wann die Mängel behoben sein sollen.
- A-8 · VdB, FE · Etwa zehnmal im Jahr; die Folge tritt nur ein, wenn auf sie hingewiesen wurde.
- A-10 · VdB · Etwa 24 Beteiligungen je Woche im Team.
- A-11 · EW · Die Fachstelle sieht dabei auch die Bauvorlagen der Fassung.
- A-13 · DA · Unklar ist, ob eine Auflage mit der Stellungnahme entsteht oder eine eigene Aufgabe braucht.
- A-13 · FE · Das Gesetz unterscheidet Stellungnahme und Zustimmung oder Einvernehmen; ob eine der drei Fachstellen eine Zustimmung gibt, ist unbekannt.
- A-13 · VdB · Der Eingangstag der Stellungnahme soll ohne Eintragen von Hand feststehen.
- A-15 · VdB · Der Überblick gilt für alle vier Sachbearbeiter; heute kostet er jeden Montag eine Stunde.
- A-16 · VdB · Etwa jeder dritte Antrag; im äußersten Fall wird festgehalten, dass das Verfahren ohne die Stellungnahme weitergeht.
- A-17 · VdB · Etwa jede achte Stellungnahme; heute steht die Entscheidung nur in der Akte.
- A-19 · VdB · Etwa jeder vierte Antrag; eine Fachstelle nimmt erneut Stellung oder bekommt die Fassung nur zur Kenntnis.
- alle Aufgaben · EW · Unbekannt ist, ob jemand benachrichtigt wird, zum Beispiel bei neuer Fassung oder ablaufender Frist, oder ob das Einsehen genügt.
- A-6, A-7 · VdB · Bei der Vollständigkeitsprüfung prüft er in einem Arbeitsgang und schreibt sofort, was fehlt und bis wann.
- A-7 · VdB, FE, PO · Nachgefordert wird auch später, wenn einer Fachstelle eine Unterlage fehlt; ob auch nach einer Stellungnahme mit Bedenken und mit welcher Folge, weiß keine Rolle (vorher O1.1).
- A-7, A-12 · VdB · Fehlt einer Fachstelle eine Unterlage, fordert der Sachbearbeiter sie beim Entwurfsverfasser an, während die anderen Fachstellen weiterprüfen.
- A-9 · FE · Eine Regel trägt nur die Frist von drei Wochen, den Überblick selbst verlangt keine.
- A-14 · VdB · Gebraucht bei Anrufen von Entwurfsverfassern (etwa fünf am Tag im Team) und vor dem Bescheid.
- A-16 · FE · Das Nachfordern darf keine neue Frist setzen (seine Ableitung aus der internen Vorschrift zur Frist).
- A-17 · FE · Das Gesetz verlangt die Entscheidung: Eine verspätete Stellungnahme bleibt unberücksichtigt, außer sie ist für die Rechtmäßigkeit von Bedeutung.
- A-21 · FE · Die Beteiligung wird beendet, nicht gelöscht.
- A-23 · VdB · Fällt das Ende der Frist auf Samstag, Sonntag oder Feiertag, nimmt er heute den nächsten Werktag.
- A-24 · DA · Die Idee sagt, jeder Beteiligte sieht, wo das Verfahren steht und welche Stellungnahme noch fehlt; A-11 nennt nur Fassung und Frist der eigenen Beteiligung.
- A-22 · VdB · Außerhalb bleiben der Text des Bescheids, die Unterschrift der Leitung und der Versand mit der Post.
- A-12, A-16 · VdB, EW · Telefonate mit den Fachstellen bleiben außerhalb; im Produkt steht höchstens das Ergebnis. Klein, solange nur festgehalten wird; größer, sobald das Produkt selbst jemanden anschreibt.
- A-13 · VdB · Ob eine Stellungnahme fachlich richtig ist, beurteilt die Bauaufsicht nicht, auch nicht im Produkt.
- A-8, A-21 · EW · Endet ein Verfahren ohne Bescheid, müssen A-10, A-13 und A-18 ein beendetes Verfahren abweisen; klein, wenn das Ende schon bei A-22 mitgedacht wird.
- A-10, A-13 · DA · Beteiligung und Stellungnahme nennen ihre Fassung von Anfang an, auch solange es nur eine Fassung gibt.
- A-10, A-11 · FE · Die Frist läuft ab der Aufforderung, also muss sie der Fachstelle zugehen; dass sie über das Produkt zugeht, schreibt keine Regel vor.
- alle Aufgaben · PO · Benachrichtigungen nennt die Idee nicht; sein Vorschlag, nicht belegt: Im ersten Umfang genügt das Einsehen.
- alle Aufgaben · DA · Die Idee sagt nicht, ob eine abgegebene Stellungnahme, ein Bescheid oder die Angaben eines Verfahrens berichtigt werden dürfen. Auswertungen über A-9 und A-15 hinaus nennt sie nicht.
- A-22 · PO, FE · Die Idee sagt „Bescheide bleiben erhalten“; ob damit das Schriftstück oder der Eintrag am Verfahren gemeint ist, sagt sie nicht.
- A-22 · EW · Klein, wenn die Auflagen schon mit der Stellungnahme entstehen und nur übernommen werden; mittel, wenn die Bauaufsicht beim Abschluss Auflagen auswählt, ändert oder ergänzt.
- A-13, A-17, A-22 · EW, FE · Vor A-13 und A-22 muss feststehen, was mit einer verspäteten Stellungnahme gilt, bis über sie entschieden ist; das Produkt gibt ihre Auflagen nicht von selbst in den Bescheid.
- A-7, A-18 · PO · Der Entwurfsverfasser muss auch ohne A-20 erfahren, dass und was er nachbessern soll; wie, weiß er nicht.
- A-20 · VdB · Am Telefon sagt er heute nur, welche Stellungnahme da ist und welche fehlt, nicht, was darin steht.
- A-5 · VdB · Das Aktenzeichen vergibt der Sachbearbeiter von Hand; die übrigen Angaben kommen aus dem Antrag.
- A-10 · VdB, FE · Der VdB beteiligt heute erst nach A-6; eine Regel, die das verlangt, nennt die Idee nicht.
- A-22 · VdB, FE · Der VdB schreibt den Bescheid erst, wenn zu jeder Beteiligung der letzten Fassung eine Stellungnahme da ist oder feststeht, dass es ohne sie weitergeht; eine Regel dazu nennt die Idee nicht.
- A-14, A-15, A-22 · FE · Sie unterscheiden von Anfang an nach Fassung.
- A-15 · VdB · Er legt seine Tabelle ab A-15 weg; die Spalte „Bemerkung“ führt er bis A-12, A-16, A-17 und A-21 als Notiz weiter.
- A-10, A-13 · VdB · A-13 spart ihm etwa zwei Stunden je Woche für das Eintragen der Eingänge, A-10 etwa 80 Minuten je Woche und den Fehler mit der vergessenen Kopie.
- A-16 · VdB · Ohne Vermerk weiß seine Vertretung nicht, wen er schon erinnert hat.
- A-10 · EW, VdB · Vor A-10 muss feststehen, ob das Produkt das Beteiligen vor festgestellter Vollständigkeit verhindert; der VdB will daran nicht gehindert werden, solange A-6 fehlt.
- A-14, A-17, A-22 · DA · Gilt O1.2 mit „ja“, lesen auch sie Stellungnahmen aus zwei Aufgaben (A-13 und A-25).
- A-22 · DA · Keine Regel bindet den Bescheid an Stellungnahmen; ein Verfahren ohne Stellungnahme kann einen Bescheid bekommen.
- A-27, A-10 · FE, EW, DA · Wird übernommen, rechnet die Frist ab der ursprünglichen Aufforderung; eine Beteiligung braucht dann einen früheren Tag der Aufforderung. Der Tabelle von heute fehlen die Fassung, das Ergebnis mit den Auflagen und der zugeordnete Entwurfsverfasser.
- A-2 · EW · „Verwalten“ schließt ein, ein Konto zu sperren und einen Zugang zu erneuern; gelöscht wird kein Konto. Unbekannt ist, was gilt, wenn eine Fachstelle wegfällt, die offene Beteiligungen hat.
- A-19 · DA · Eine offene Beteiligung zu einer Fassung, die durch A-18 überholt ist, müsste A-19 mit erledigen; sein Ergebnis nennt das bisher nicht.
- A-18 · FE · Auch das Nachreichen einzelner Bauvorlagen ohne Aufforderung zählt als neue Fassung (seine Ableitung aus dem Begriff „Fassung“).
- A-21, A-22 · PO, DA · Nach jedem Ende eines Verfahrens, auch nach der Genehmigung, steht keine seiner Beteiligungen mehr als fehlend in A-15.
- A-22 · PO, FE · Die Idee sagt nicht, ob ein Verfahren im Produkt abgeschlossen werden kann, dessen Genehmigung nach Art. 68 Abs. 2 BayBO als erteilt gilt; A-22 nennt bisher nur Genehmigung und Ablehnung durch Bescheid.
- A-21, A-25 · VdB · Eine Stellungnahme kommt noch, nachdem die Beteiligung beendet ist; eine Stellungnahme kommt doppelt, als E-Mail und als Brief.
- A-8, A-21, A-25, A-26, A-27 · EW · Beim Bauen des ersten Umfangs mitzudenken: beendetes Verfahren und beendete Beteiligung; wer eine Stellungnahme abgegeben hat und wann sie einging; frühere Angaben behalten; früherer Tag der Aufforderung.
- A-26 · DA · Auch ein irrtümlich oder doppelt angelegtes Verfahren hängt an O2.2; gelöscht wird nichts.
- A-29 · VdB · Seltener als fünfmal im Jahr; die Entscheidung trifft der Sachbearbeiter nach der Leitung.
- A-34 · VdB · Zweimal im letzten Jahr; ob nach dem Bescheid sonst noch etwas kommt, weiß er nicht.
- A-30, A-34 · FE · Die zurückgenommene Beteiligung und der frühere Bescheid bleiben sichtbar, weil nichts gelöscht wird.
- A-36 · FE · Der Wortlaut der Regel, ein Entwurfsverfasser sehe nur die Verfahren, „die er eingereicht hat“, deckt einen Wechsel nicht.
- A-29 · FE · Ist die Stellungnahme für die Rechtmäßigkeit von Bedeutung, zählt sie auch verspätet (A-17); wie die Bauaufsicht ohne eine Stelle weitermacht, ohne deren Stellungnahme der Antrag nicht beurteilt werden kann, sagt die Idee nicht.
- A-22 · EW · Vor A-22 muss feststehen, ob der Abschluss verweigert wird, solange eine Beteiligung offen ist.
- A-22, A-34 · EW, DA · Nach dem Abschluss kann wieder beteiligt werden und ein zweiter Abschluss folgen; das berührt auch O2.2, weil ein Bescheid geändert wird.
- A-5, A-32 · VdB, EW, DA · Am Verfahren steht, wer der Sachbearbeiter ist, weil er entscheidet; soll ein Verfahren einen zuständigen Sachbearbeiter bekommen, muss das vor A-5 feststehen.
- A-10, A-13, A-38 · EW · Gilt O4.2 mit „ja“, kennen A-10 und A-13 zwei Arten mit verschiedener Folge der Frist.
- A-29, A-30 · PO, EW, DA, VdB · Für PO und EW ist es eine Aufgabe „einzelne Beteiligung ohne Stellungnahme beenden“ mit verschiedenem Grund; für den VdB sind es zwei, und A-30 kennt er aus dem Alltag nicht. Am Ding ist es ein Vorgang (DA).
- A-15, A-29 · VdB, PO · „Fehlt“ und „bewusst ohne sie weiter“ sind im Überblick und vor dem Bescheid zu unterscheiden; nach dem Abschluss steht die Beteiligung nicht mehr als fehlend da.
