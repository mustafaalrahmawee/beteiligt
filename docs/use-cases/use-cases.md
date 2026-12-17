# Beteiligt

<!-- Diese Datei hält die Use-Case-Liste, die Aufgaben ohne Use Case, das Regel-Register und die Daten.
Was die App ist und erreichen soll, die Benutzergruppen (Akteure) und die Begriffe stehen in docs/idee.md. -->

## Use Cases

<!-- Nur eine Zeile pro Use Case: Name, wer, Ziel. Details entstehen erst im Blatt.
Die Reihenfolge der Zeilen ist die vorgeschlagene Reihenfolge des Bauens. Die Nummer sagt darüber nichts und wird nie neu verwendet.
Aus: die Rollen, die die Aufgabe in einem Workshop genannt haben; „Person“, wenn die Person den Use Case selbst eingetragen hat.
Code: die wichtigsten Dateien des gebauten Use Case; daraus füllt der Analyst „Nutzt“ in späteren Blättern.
Status: 💡 Idee · 📄 Blatt (setzt der Analyst) · ✅ fertig (setzt die Person nach der Abnahme) -->

| Nr | Use Case | Wer? | Ziel | Aus | Code | Status |
|---|---|---|---|---|---|---|
| UC-01 | Am Produkt anmelden | Bauaufsicht, Entwurfsverfasser, Fachstelle, Administration | Das Produkt weiß, wer arbeitet, und zeigt ihm nur das Seine. | Entwickler | – | 💡 |
| UC-02 | Verfahren anlegen | Bauaufsicht | Antrag und erste Fassung sind erfasst, dem Entwurfsverfasser zugeordnet und lassen sich wiederfinden und ansehen. | Product Owner, Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-03 | Vollständigkeit prüfen | Bauaufsicht | Es steht fest, ob der Antrag vollständig ist. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-04 | Fachstellen beteiligen | Bauaufsicht | Jede nötige Fachstelle hat Fassung und Frist. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-05 | Offene Beteiligungen überblicken | Fachstelle | Sie weiß, was bis wann zu prüfen ist. | Product Owner, Vertreter der Benutzer (Fachstelle), UX Designer, Data Analyst, Entwickler | – | 💡 |
| UC-06 | Bauvorlagen der genannten Fassung einsehen | Fachstelle | Sie hat die richtigen Pläne und weiß, ob sie noch die neuesten sind. | Vertreter der Benutzer (Fachstelle), Fachexperte, Entwickler | – | 💡 |
| UC-07 | Stellungnahme abgeben | Fachstelle | Ergebnis und Auflagen liegen der Bauaufsicht zu dieser Fassung vor, auch nach einer erneuten Beteiligung zu einer neuen Fassung. | Product Owner, Vertreter der Benutzer (Fachstelle), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-08 | Eingegangene Stellungnahme festhalten | Bauaufsicht | Klar ist, was zu welcher Fassung vorliegt, auch wenn es als Brief oder E-Mail kam. | Vertreter der Benutzer (Bauaufsicht) | – | 💡 |
| UC-09 | Fehlende Stellungnahmen überwachen und nachfordern | Bauaufsicht | Keine abgelaufene Frist bleibt unbemerkt, über alle Verfahren, und die Fachstelle ist erinnert. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-10 | Nachbesserung fordern | Bauaufsicht | Der Entwurfsverfasser kennt Mängel und Frist. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-11 | Unterlage für eine Fachstelle nachfordern | Bauaufsicht | Die Fachstelle kann weiterprüfen. | Vertreter der Benutzer (Bauaufsicht) | – | 💡 |
| UC-12 | Neue Fassung einreichen | Entwurfsverfasser | Die neue Fassung liegt vor und gilt ab dann als letzte, ob nach Aufforderung, von sich aus oder nach einer falschen Datei, und er weiß, dass sie angekommen ist. | Product Owner, Vertreter der Benutzer (Entwurfsverfasser), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-13 | Nach neuer Fassung über die erneute Beteiligung entscheiden | Bauaufsicht | Für jede Fachstelle steht fest, ob sie neu prüft. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-14 | Stand des Verfahrens einsehen | Entwurfsverfasser, Bauaufsicht, Fachstelle | Er weiß ohne Anruf und ohne Suchen, welche Fassung gilt, worauf gewartet wird und ob er selbst etwas tun muss. | Product Owner, Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-15 | Bescheid erteilen | Bauaufsicht | Das Verfahren ist mit Genehmigung oder Ablehnung entschieden, nur mit gültigen Auflagen, auch wenn eine Stellungnahme verspätet ist oder fehlt. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-16 | Verfahren ohne Bescheid beenden | Bauaufsicht | Das Verfahren ist abgeschlossen, offene Beteiligungen sind beendet. | Product Owner, Vertreter der Benutzer (Bauaufsicht), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-17 | Fachstellen verwalten | Administration | Jede Fachstelle ist wählbar. | Product Owner, Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-18 | Konten und Rollen verwalten | Administration | Jede Gruppe kann arbeiten. | Product Owner, Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-29 | Eigenes Passwort ändern | Bauaufsicht, Entwurfsverfasser, Fachstelle, Administration | Nur er selbst kennt sein Passwort. | Person | – | 💡 |
| UC-19 | Beteiligung zurücknehmen | Bauaufsicht | Die Fachstelle weiß, dass keine Stellungnahme mehr nötig ist, und prüft nicht umsonst. | Vertreter der Benutzer (Bauaufsicht, Fachstelle), UX Designer, Data Analyst | – | 💡 |
| UC-20 | Abgegebene Stellungnahme berichtigen | Fachstelle | Die falsche Auflage gilt nicht mehr. | Vertreter der Benutzer (Fachstelle), UX Designer | – | 💡 |
| UC-21 | Erteilten Bescheid ändern | Bauaufsicht | Die Auflagen passen wieder zu den Bauvorlagen. | Vertreter der Benutzer (Bauaufsicht), UX Designer | – | 💡 |
| UC-22 | Falsch angelegtes Verfahren berichtigen | Bauaufsicht | Die Angaben stimmen wieder. | UX Designer, Data Analyst | – | 💡 |
| UC-23 | Bescheid lesen | Entwurfsverfasser | Er kennt die Auflagen und kann die Pläne für den Bau anpassen. | Vertreter der Benutzer (Entwurfsverfasser), Data Analyst | – | 💡 |
| UC-24 | Beteiligung in der Fachstelle übernehmen | Fachstelle | Es ist klar, wer den Antrag bearbeitet. | Vertreter der Benutzer (Fachstelle) | – | 💡 |
| UC-25 | Fehlende Unterlage bei der Bauaufsicht anfragen | Fachstelle | Die Bauaufsicht weiß, was der Fachstelle fehlt. | Vertreter der Benutzer (Fachstelle) | – | 💡 |
| UC-26 | Frist für die Nachbesserung verlängern | Bauaufsicht | Der Entwurfsverfasser hat die Zeit, die er braucht. | Data Analyst | – | 💡 |
| UC-27 | Verfahren einem anderen Entwurfsverfasser zuordnen | Bauaufsicht | Das neue Büro sieht das Verfahren. | Data Analyst | – | 💡 |
| UC-28 | Beendetes Verfahren wieder aufnehmen | Bauaufsicht | Ein irrtümlich beendetes Verfahren läuft weiter. | UX Designer | – | 💡 |

## Aufgaben ohne Use Case

<!-- Aufgaben aus einem Workshop, aus denen kein Use Case wurde, mit dem Grund.
So geht keine Aufgabe verloren, wenn das Whiteboard neu beginnt. -->

| Aufgabe | Grund |
|---|---|
| Früheres Verfahren wiederfinden | gehört nicht dazu: steckt in „Stand des Verfahrens einsehen“ (UC-14) |
| Mehr Zeit für die Nachbesserung erbitten | gehört nicht dazu: ein Anruf genügt, die Bauaufsicht verlängert die Frist (UC-26) |
| Rücknahme des Antrags mitteilen | gehört nicht dazu: ein Schreiben genügt, die Bauaufsicht beendet das Verfahren (UC-16) |
| Verfahren von einem anderen Büro übernehmen | gehört nicht dazu: ein Anruf genügt, die Bauaufsicht ordnet das Verfahren neu zu (UC-27) |
| Mitteilen, dass die Prüfung länger dauert | gehört nicht dazu: eine E-Mail genügt, an der Frist ändert die Mitteilung nichts |
| Laufende Verfahren aus der Tabelle übernehmen | gehört nicht dazu: Wahl der Person, „Nein, nur neue Verfahren“ |

## Regel-Register

<!-- Jede Regel steht genau einmal hier. Blätter übernehmen ID und Satz wortgleich.
Eine Regel wird nie geändert, nur ersetzt: neue ID, bei der alten „Ersetzt durch“.
Tabellen (Bereiche, Entscheidungstabellen): in der Zeile „(Tabelle unten)“,
die Tabelle selbst nach dem Register unter einer Überschrift „### BR-NNN · <Kurzname>“. -->

| ID | Regel | Warum | Herkunft | Kann sich ändern | Ersetzt durch |
|---|---|---|---|---|---|

## Daten

<!-- Jedes Ding, mit dem das Produkt arbeitet, steht genau einmal hier: woraus es besteht und was dafür gilt.
In den Wörtern des Fachs, ohne Technik (keine Tabellennamen, keine Datentypen).
Was dafür gilt: was Pflicht ist, was nur einmal vorkommen darf, wie viele es höchstens gibt, welche Werte erlaubt sind.
Aus: die Use Cases, die das Ding angelegt oder um eine Angabe ergänzt haben. Blätter nennen nur, was sie neu dazubringen oder ändern.
Beispiel: | Rechnung | Nummer, Datum, Betrag, Kunde | Nummer nur einmal vergeben; genau ein Kunde; Betrag ist Pflicht | UC-03, UC-07 | -->

| Ding | Woraus es besteht | Was dafür gilt | Aus |
|---|---|---|---|
