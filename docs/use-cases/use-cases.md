# Beteiligt

<!-- Diese Datei hält die Use-Case-Liste, die Aufgaben ohne Use Case und das Regel-Register.
Was die App ist und erreichen soll, die Benutzergruppen (Akteure) und die Begriffe stehen in docs/idee.md. -->

## Use Cases

<!-- Nur eine Zeile pro Use Case: Name, wer, Ziel. Details entstehen erst im Blatt.
Die Reihenfolge der Zeilen ist die vorgeschlagene Reihenfolge des Bauens. Die Nummer sagt darüber nichts und wird nie neu verwendet.
Aus: die Rollen, die die Aufgabe im breiten Workshop genannt haben; „Person“, wenn die Person den Use Case selbst eingetragen hat.
Code: die wichtigsten Dateien des gebauten Use Case; daraus füllt der Analyst „Nutzt“ in späteren Blättern.
Status: 💡 Idee · 📄 Blatt (setzt der Analyst) · ✅ fertig (setzt die Person nach der Abnahme) -->

| Nr | Use Case | Wer? | Ziel | Aus | Code | Status |
|---|---|---|---|---|---|---|
| UC-01 | Am Produkt anmelden | Administration, Bauaufsicht, Entwurfsverfasser, Fachstelle | Der Benutzer ist dem Produkt bekannt und sieht nur, was seiner Gruppe zusteht. | Entwickler | – | 💡 |
| UC-02 | Fachstellen verwalten | Administration | Die drei Fachstellen sind angelegt. | Product Owner, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-03 | Konten und Rollen verwalten | Administration | Jeder Benutzer hat ein Konto mit Rolle. | Product Owner, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-04 | Verfahren zu einem eingegangenen Bauantrag anlegen | Bauaufsicht | Der Bauantrag ist als Verfahren vorhanden, mit den eingereichten Bauvorlagen als erster Fassung. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-05 | Fachstellen beteiligen | Bauaufsicht | Jede nötige Fachstelle ist zu einer bestimmten Fassung mit Frist zur Stellungnahme aufgefordert. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-06 | Eigene Beteiligungen einsehen | Fachstelle | Die Fachstelle weiß, zu welcher Fassung sie bis wann Stellung nehmen soll. | Product Owner, Fachexperte, Entwickler | – | 💡 |
| UC-07 | Stellungnahme zu einer Fassung abgeben | Fachstelle | Die Stellungnahme liegt der Bauaufsicht vor, mit der Fassung und einem der drei Ergebnisse. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-08 | Offene und überfällige Beteiligungen des ganzen Teams überblicken | Bauaufsicht | Die Bauaufsicht weiß über alle Verfahren hinweg, welche Stellungnahme fehlt und wo die Frist vorbei ist. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-09 | Stand eines Verfahrens einsehen | Bauaufsicht | Die Bauaufsicht weiß für dieses Verfahren, welche Stellungnahme zu welcher Fassung vorliegt und welche fehlt. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-10 | Vollständigkeit eines Bauantrags prüfen | Bauaufsicht | Es steht fest, ob der Antrag vollständig ist. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-11 | Nachbesserung fordern | Bauaufsicht | Der Entwurfsverfasser weiß, welche Mängel er mit einer neuen Fassung beheben soll. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-12 | Neue Fassung der Bauvorlagen einreichen | Entwurfsverfasser | Die nachgebesserten Bauvorlagen liegen als weitere Fassung am Verfahren; die früheren bleiben unverändert. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-13 | Nach einer neuen Fassung über erneute Beteiligung entscheiden | Bauaufsicht | Für jede Fachstelle steht fest, ob sie zur neuen Fassung erneut Stellung nehmen soll. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-14 | Über eine verspätete Stellungnahme entscheiden | Bauaufsicht | Am Verfahren steht, ob die verspätete Stellungnahme noch zählt. | Vertreter der Benutzer | – | 💡 |
| UC-15 | Beteiligung ohne Stellungnahme beenden | Bauaufsicht | Die Fachstelle ist nicht mehr gefragt, die Beteiligung gilt nicht mehr als fehlend, und der Bescheid kann kommen. | Product Owner, Vertreter der Benutzer, Data Analyst, Entwickler | – | 💡 |
| UC-16 | Bescheid erteilen | Bauaufsicht | Das Verfahren ist mit Genehmigung, auch mit Auflagen aus den Stellungnahmen zur letzten Fassung, oder mit Ablehnung abgeschlossen. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-17 | Fehlende Stellungnahme nachfordern | Bauaufsicht | Die Fachstelle ist erinnert, und es ist festgehalten, dass und wann nachgefragt wurde. | Vertreter der Benutzer | – | 💡 |
| UC-18 | Stand des eigenen Verfahrens einsehen | Entwurfsverfasser | Der Entwurfsverfasser weiß ohne Anruf, welche Fassung gilt, was noch fehlt und wie weit das Verfahren ist. | Product Owner, Vertreter der Benutzer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-19 | Rückfrage zu einer Beteiligung stellen | Fachstelle | Es ist sichtbar, dass die Fachstelle eine Rückfrage hat und noch keine Stellungnahme vorliegt. | Vertreter der Benutzer | – | 💡 |
| UC-20 | Rückfrage einer Fachstelle klären | Bauaufsicht | Die Fachstelle hat, was ihr fehlte. | Vertreter der Benutzer | – | 💡 |
| UC-21 | Mitteilen, dass eine Stellungnahme länger braucht oder ein Teil noch folgt | Fachstelle | Es ist sichtbar, dass noch keine vollständige Stellungnahme vorliegt; die Frist bleibt. | Vertreter der Benutzer | – | 💡 |
| UC-22 | Beteiligungen beenden, wenn das Verfahren ohne Genehmigung endet | Bauaufsicht | Die Fachstellen mit offener Beteiligung wissen, dass keine Stellungnahme mehr nötig ist. | Vertreter der Benutzer | – | 💡 |
| UC-23 | Verfahren beenden, wenn der Antrag zurückgenommen wird | Bauaufsicht | Das Verfahren ist ohne Bescheid beendet, und der Grund ist sichtbar. | Vertreter der Benutzer | – | 💡 |
| UC-24 | Verfahren einem anderen Entwurfsverfasser übergeben | Bauaufsicht | Der neue Entwurfsverfasser sieht das Verfahren und kann eine neue Fassung einreichen. | Data Analyst, Entwickler | – | 💡 |
| UC-25 | Fristen der Vollständigkeitsprüfung im Team überblicken | Bauaufsicht | Das Team sieht, welcher Antrag wie lange schon auf die Prüfung wartet. | Vertreter der Benutzer | – | 💡 |
| UC-26 | Verfahren schließen, wenn Mängel nicht behoben werden | Bauaufsicht | Der Antrag gilt als zurückgenommen, und das Verfahren ist beendet. | Vertreter der Benutzer, Fachexperte | – | 💡 |
| UC-27 | Bescheid nach erneuter Prüfung ändern | Bauaufsicht | Der Bescheid passt wieder zu den Bauvorlagen. | Vertreter der Benutzer | – | 💡 |
| UC-28 | Ansprechpartner einer Fachstelle nachsehen | Bauaufsicht | Auch ein weniger geübter Kollege weiß, wen er anrufen kann. | Vertreter der Benutzer | – | 💡 |
| UC-29 | Stand eines Verfahrens mit eigener Beteiligung einsehen | Fachstelle | Die Fachstelle sieht, wo das Verfahren steht und welche Stellungnahme noch fehlt. | Data Analyst | – | 💡 |

## Aufgaben ohne Use Case

<!-- Aufgaben vom Whiteboard des breiten Workshops, aus denen kein Use Case wurde, mit dem Grund.
So geht keine Aufgabe verloren, wenn das Whiteboard neu beginnt. -->

| Aufgabe | Grund |
|---|---|
| Erstes Konto der Administration bereitstellen | niemand beginnt es |
| Bauantrag über den Online-Assistenten des Landes einreichen | gehört nicht dazu: geschieht außerhalb des Produkts; das Produkt nimmt den Bauantrag nicht selbst entgegen |
| Feiertage für das Rechnen der Frist pflegen | gehört nicht dazu (Wahl der Person): Das Pflegen der Feiertage gehört nicht dazu. |
| Stellungnahme eintragen, die als Brief oder E-Mail eingegangen ist | gehört nicht dazu (Wahl der Person): Die drei Fachstellen geben ihre Stellungnahme nur im Produkt ab. |
| Falsche Angabe an einem Verfahren, einer Stellungnahme oder einem Bescheid berichtigen | gehört nicht dazu (Wahl der Person): Das Berichtigen gehört nicht dazu. |
| Laufende Verfahren und Beteiligungen beim Start übernehmen | gehört nicht dazu (Wahl der Person): Laufende Verfahren und Beteiligungen werden nicht übernommen; ins Produkt kommen nur neue Bauanträge. |
| Verfahren einer abwesenden Kollegin weiterführen | keine eigene Aufgabe: Jeder in der Bauaufsicht kann in jedem Verfahren arbeiten; das gilt für alle ihre Aufgaben von Anfang an |
| Neue Fassung eintragen, die nicht über das Produkt gekommen ist | gehört nicht dazu (Wahl der Person): Jede weitere Fassung reicht der Entwurfsverfasser im Produkt ein. |
| Festhalten, dass die Anhörung einer Fachstelle entfällt, weil sie vorher zugestimmt hat | gehört nicht dazu (Wahl der Person): Jede nötige Fachstelle wird beteiligt. |
| Festhalten, dass eine Zustimmung oder ein Einvernehmen als erteilt gilt | gehört nicht dazu (Wahl der Person): Die drei Fachstellen geben nur Stellungnahmen ab. |

## Regel-Register

<!-- Jede Regel steht genau einmal hier. Blätter übernehmen ID und Satz wortgleich.
Eine Regel wird nie geändert, nur ersetzt: neue ID, bei der alten „Ersetzt durch“.
Tabellen (Bereiche, Entscheidungstabellen): in der Zeile „(Tabelle unten)“,
die Tabelle selbst nach dem Register unter einer Überschrift „### BR-NNN · <Kurzname>“. -->

| ID | Regel | Warum | Herkunft | Kann sich ändern | Ersetzt durch |
|---|---|---|---|---|---|
