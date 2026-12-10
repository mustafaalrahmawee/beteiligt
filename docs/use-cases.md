# Beteiligt

<!-- Diese Datei hält die Use-Case-Liste, die Aufgaben ohne Use Case und das Regel-Register.
Was die App ist und erreichen soll, steht in docs/vision-und-umfang.md.
Benutzergruppen (Akteure) und Begriffe stehen in docs/benutzeranforderungen.md. -->

## Use Cases

<!-- Nur eine Zeile pro Use Case: Name, wer, Ziel. Details entstehen erst im Blatt.
Die Reihenfolge der Zeilen ist die vorgeschlagene Reihenfolge des Bauens. Die Nummer sagt darüber nichts und wird nie neu verwendet.
Aus: die Aufgaben (A-N) aus docs/benutzeranforderungen.md, aus denen der Use Case stammt; „Person“, wenn die Person ihn ohne Aufgabe eingetragen hat.
Code: die wichtigsten Dateien des gebauten Use Case; daraus füllt der Schreiber „Nutzt“ in späteren Blättern.
Status: 💡 Idee · 📄 Blatt (setzt der Schreiber) · ✅ fertig (setzt die Person nach der Abnahme) -->

| Nr | Use Case | Wer? | Ziel | Aus | Code | Status |
|---|---|---|---|---|---|---|
| UC-01 | Anmelden | alle | sich ausweisen und ein Zugangstoken erhalten | Person | – | 💡 |
| UC-02 | Konten und Rollen verwalten | Administration | Konten anlegen, ändern, deaktivieren und Rollen vergeben | Person | – | 💡 |
| UC-03 | Fachstellen verwalten | Administration | Fachstellen mit Fachgebiet anlegen und Mitglieder zuordnen | Person | – | 💡 |
| UC-04 | Bauantrag einreichen | Entwurfsverfasser | einen Bauantrag mit erster Fassung der Bauvorlagen einreichen | Person | – | 💡 |
| UC-05 | Vollständigkeit prüfen | Bauaufsicht | den Antrag als vollständig annehmen oder fehlende Unterlagen nachfordern | Person | – | 💡 |
| UC-06 | Neue Fassung einreichen | Entwurfsverfasser | nachgebesserte Bauvorlagen als neue Fassung einreichen | Person | – | 💡 |
| UC-07 | Fachstellen beteiligen | Bauaufsicht | Fachstellen auswählen und ihnen das Verfahren mit Frist zur Prüfung geben | Person | – | 💡 |
| UC-08 | Stellungnahme abgeben | Fachstelle | das Prüfergebnis zu einer Fassung mit Begründung und Auflagen abgeben | Person | – | 💡 |
| UC-09 | Nachbesserung anfordern | Fachstelle | konkrete Mängel benennen, damit eine neue Fassung eingereicht wird | Person | – | 💡 |
| UC-10 | Beteiligungsstand einsehen | Bauaufsicht | sehen, welche Fachstellen geantwortet haben, wer überfällig ist und was offen ist | Person | – | 💡 |
| UC-11 | Verfahrensstand einsehen | Entwurfsverfasser | sehen, wo das Verfahren steht und was nachzubessern ist | Person | – | 💡 |
| UC-12 | Bescheid erteilen | Bauaufsicht | das Verfahren mit Genehmigung (mit Auflagen) oder Ablehnung abschließen | Person | – | 💡 |
| UC-13 | Verfahrensverlauf abrufen | alle Beteiligten | lückenlos nachvollziehen, wer wann was getan hat | Person | – | 💡 |
| UC-14 | Verfahrensdauer auswerten | Administration | Dauer der Verfahren und Fristüberschreitungen je Fachstelle sehen | Person | – | 💡 |

## Aufgaben ohne Use Case

<!-- Aufgaben aus „B3 Aufgaben“ in docs/benutzeranforderungen.md, aus denen kein Use Case wurde, mit dem Grund.
So ist jede Aufgabe in dieser Datei zu finden: unter „Aus“ oder hier. -->

| Aufgabe | Grund |
|---|---|

## Regel-Register

<!-- Jede Regel steht genau einmal hier. Blätter übernehmen ID und Satz wortgleich.
Eine Regel wird nie geändert, nur ersetzt: neue ID, bei der alten „Ersetzt durch“.
Tabellen (Bereiche, Entscheidungstabellen): in der Zeile „(Tabelle unten)“,
die Tabelle selbst nach dem Register unter einer Überschrift „### BR-NNN · <Kurzname>“. -->

| ID | Regel | Warum | Herkunft | Kann sich ändern | Ersetzt durch |
|---|---|---|---|---|---|
