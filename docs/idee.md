# Beteiligt

Beteiligt ist eine REST-API für Bauaufsichtsbehörden, mit der ein Bauantrag digital an mehrere Fachstellen gleichzeitig zur Prüfung gegeben wird. Der Entwurfsverfasser reicht die Bauvorlagen ein, die Bauaufsicht beteiligt die nötigen Fachstellen (z. B. Brandschutz, Standsicherheit) mit Frist, jede Fachstelle gibt ihre Stellungnahme zu einer bestimmten Fassung der Unterlagen ab, und am Ende erteilt die Bauaufsicht den Bescheid mit allen Auflagen. Statt Papierakten und E-Mails sieht jeder Beteiligte jederzeit, wo das Verfahren steht und wer noch fehlt.

## Akteure

- **Entwurfsverfasser:** reicht im Auftrag des Bauherrn den Bauantrag und die Bauvorlagen ein und bessert sie nach.
- **Bauaufsicht:** führt das Verfahren, prüft die Vollständigkeit, beteiligt Fachstellen und erteilt den Bescheid.
- **Fachstelle:** prüft die Unterlagen in ihrem Fachgebiet und gibt eine Stellungnahme ab.
- **Administration:** verwaltet Konten, Rollen und Fachstellen.

## Use Cases

<!-- Nur eine Zeile pro Use Case: Name, wer, Ziel. Details entstehen erst im Blatt.
Code: die wichtigsten Dateien des gebauten Use Case; daraus füllt der Schreiber „Nutzt“ in späteren Blättern.
Status: 💡 Idee · 📄 Blatt (setzt der Schreiber) · ✅ fertig (setzt die Person nach der Abnahme) -->

| Nr | Use Case | Wer? | Ziel | Code | Status |
|---|---|---|---|---|---|
| UC-01 | Anmelden | alle | sich ausweisen und ein Zugangstoken erhalten | – | 💡 |
| UC-02 | Konten und Rollen verwalten | Administration | Konten anlegen, ändern, deaktivieren und Rollen vergeben | – | 💡 |
| UC-03 | Fachstellen verwalten | Administration | Fachstellen mit Fachgebiet anlegen und Mitglieder zuordnen | – | 💡 |
| UC-04 | Bauantrag einreichen | Entwurfsverfasser | einen Bauantrag mit erster Fassung der Bauvorlagen einreichen | – | 💡 |
| UC-05 | Vollständigkeit prüfen | Bauaufsicht | den Antrag als vollständig annehmen oder fehlende Unterlagen nachfordern | – | 💡 |
| UC-06 | Neue Fassung einreichen | Entwurfsverfasser | nachgebesserte Bauvorlagen als neue Fassung einreichen | – | 💡 |
| UC-07 | Fachstellen beteiligen | Bauaufsicht | Fachstellen auswählen und ihnen das Verfahren mit Frist zur Prüfung geben | – | 💡 |
| UC-08 | Stellungnahme abgeben | Fachstelle | das Prüfergebnis zu einer Fassung mit Begründung und Auflagen abgeben | – | 💡 |
| UC-09 | Nachbesserung anfordern | Fachstelle | konkrete Mängel benennen, damit eine neue Fassung eingereicht wird | – | 💡 |
| UC-10 | Beteiligungsstand einsehen | Bauaufsicht | sehen, welche Fachstellen geantwortet haben, wer überfällig ist und was offen ist | – | 💡 |
| UC-11 | Verfahrensstand einsehen | Entwurfsverfasser | sehen, wo das Verfahren steht und was nachzubessern ist | – | 💡 |
| UC-12 | Bescheid erteilen | Bauaufsicht | das Verfahren mit Genehmigung (mit Auflagen) oder Ablehnung abschließen | – | 💡 |
| UC-13 | Verfahrensverlauf abrufen | alle Beteiligten | lückenlos nachvollziehen, wer wann was getan hat | – | 💡 |
| UC-14 | Verfahrensdauer auswerten | Administration | Dauer der Verfahren und Fristüberschreitungen je Fachstelle sehen | – | 💡 |

## Regel-Register

<!-- Jede Regel steht genau einmal hier. Blätter übernehmen ID und Satz wortgleich.
Eine Regel wird nie geändert, nur ersetzt: neue ID, bei der alten „Ersetzt durch“.
Tabellen (Bereiche, Entscheidungstabellen): in der Zeile „(Tabelle unten)“,
die Tabelle selbst nach dem Register unter einer Überschrift „### BR-NNN · <Kurzname>“. -->

| ID | Regel | Warum | Herkunft | Kann sich ändern | Ersetzt durch |
|---|---|---|---|---|---|

## Glossar

- **Bauantrag:** der Antrag auf Baugenehmigung für ein Vorhaben; hier zugleich das Verfahren.
- **Bauvorlagen:** alle Unterlagen eines Bauantrags, z. B. Pläne, Baubeschreibung, Brandschutz- und Standsicherheitsnachweis.
- **Fassung:** ein eingereichter Stand der Bauvorlagen; jede Nachbesserung ist eine neue Fassung, alte bleiben erhalten.
- **Fachstelle:** eine prüfende Stelle mit einem Fachgebiet, z. B. Brandschutz oder Standsicherheit.
- **Beteiligung:** die Aufforderung an eine Fachstelle, das Verfahren bis zu einer Frist zu prüfen.
- **Frist:** der späteste Tag, bis zu dem eine Fachstelle ihre Stellungnahme abgeben soll.
- **Stellungnahme:** das Prüfergebnis einer Fachstelle zu einer Fassung: keine Bedenken, mit Auflagen oder Bedenken.
- **Auflage:** eine Bedingung aus einer Stellungnahme, die in den Bescheid übernommen wird.
- **Nachbesserung:** die Aufforderung, Mängel in den Bauvorlagen zu beheben und eine neue Fassung einzureichen.
- **Bescheid:** die abschließende Entscheidung der Bauaufsicht: Genehmigung (ggf. mit Auflagen) oder Ablehnung.
