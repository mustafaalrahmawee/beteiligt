# Beteiligt — Idee, Akteure und Glossar

<!-- Stand vor den Interviews, als Unterlage für sie. Nichts hier ist bestätigt.
Was das Produkt erreichen soll, steht nach dem Interview in docs/vision-und-umfang.md;
Benutzergruppen und Begriffe stehen dann in docs/benutzeranforderungen.md.
Die Use-Case-Liste und das Regel-Register stehen in docs/use-cases.md. -->

Beteiligt ist eine REST-API für Bauaufsichtsbehörden, mit der ein Bauantrag digital an mehrere Fachstellen gleichzeitig zur Prüfung gegeben wird. Der Entwurfsverfasser reicht die Bauvorlagen ein, die Bauaufsicht beteiligt die nötigen Fachstellen (z. B. Brandschutz, Standsicherheit) mit Frist, jede Fachstelle gibt ihre Stellungnahme zu einer bestimmten Fassung der Unterlagen ab, und am Ende erteilt die Bauaufsicht den Bescheid mit allen Auflagen. Statt Papierakten und E-Mails sieht jeder Beteiligte jederzeit, wo das Verfahren steht und wer noch fehlt.

## Akteure

- **Entwurfsverfasser:** reicht im Auftrag des Bauherrn den Bauantrag und die Bauvorlagen ein und bessert sie nach.
- **Bauaufsicht:** führt das Verfahren, prüft die Vollständigkeit, beteiligt Fachstellen und erteilt den Bescheid.
- **Fachstelle:** prüft die Unterlagen in ihrem Fachgebiet und gibt eine Stellungnahme ab.
- **Administration:** verwaltet Konten, Rollen und Fachstellen.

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
