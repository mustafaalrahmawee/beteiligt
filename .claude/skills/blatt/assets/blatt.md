# UC-NN — <Titel>

- **Wer:** <Benutzergruppe aus docs/idee.md; mehrere mit Komma getrennt>
- **Ziel:** <ein Satz: was der Akteur erreichen will>
- **Vorher:** <was gelten muss, bevor es losgeht> | –
- **Nachher:** <was danach gespeichert oder geändert ist; was von einer Entscheidung abhängt: [En]>
- **Bei Fehler:** <was bei jedem Fehler gilt, z. B. „Es wird nichts geändert.“>
- **Nutzt:** <Pfad · Klasse.methode> | nichts
- **Status:** Blatt

<!--
Kopf = Kontext.
- Wer: Stehen dort mehrere Gruppen, kann jede den ganzen Ablauf allein ausführen; im Ablauf und in den Fällen heißen sie dann „Der Akteur“.
- Nutzt: nur Klassen und Methoden, die der Analyst im Code gelesen hat.
  Der Bauer liest und benutzt genau diese, statt sie neu zu bauen.
- Status: Blatt → Entschieden (Person) → In Arbeit (k/n) → Abnahme → fertig (Person).
-->

## Ablauf

1. <Wer> <tut …>
2. Das System <tut …> und nennt <dem Akteur, was er beim Erfolg erfährt>.

## Fälle

- 2a · Falls <was bei Schritt 2 schiefgeht>, dann antwortet das System mit <Statuscode> | [En]; <der Akteur> erfährt, <was los ist, woran es liegt, was er jetzt tun kann>.

<!-- Was nur eine Oberfläche erfüllen kann (z. B. wo etwas steht oder wie es aussieht), gehört nicht ins Blatt. -->

## Regeln

- BR-NNN · <Satz wortgleich aus dem Register> · S<n> · Fall <Nummern> | –
- BR-NNN · <Satz wortgleich aus dem Register> · einstellbar · S<n> · Fall <Nummern> | –

## Entscheidungen

### E1 · <S-Nummer, falls nur ein Schritt betroffen> · <Frage>
**Warum sich die Frage stellt:** <1–2 Sätze>

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | <was gebaut würde> · [E1] <Stelle>: <Wert> | <was daraus folgt> |
| 2 | <was gebaut würde> · [E1] <Stelle>: <Wert> | <was daraus folgt> |

**Wahl (Person):**

<!-- Keine Entscheidungen offen → „Keine offenen Entscheidungen.“ -->

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Status |
|---|---|---|---|---|---|
| S1 | <Methode> <Pfad> \| [En] | <ein Satz; Eingabefelder> | <Statuscode> \| [En] | <Nummern> \| – | offen |

<!-- Ein Schritt = genau ein REST-Endpunkt. Reihenfolge: jeder Schritt baut nur auf früheren auf. -->

## Offene Punkte

<!-- Von Analyst, Bauer oder Prüfer ergänzt, wenn etwas fehlt oder strittig ist. Format:
- O1 · S<n> · <Fälle/Funde> | – · <was offen ist>
  **Wahl (Person):**
Weicht ein bestehendes Blatt von dem ab, was nach einem neuen Workshop auf dem Whiteboard gilt, schreibt der Analyst:
- O2 · S<n> · <Fälle> | – · Abweichung · Blatt: <…>. Whiteboard: <…> (<Frage und Nummer>). Vorschlag: <…>.
  **Wahl (Person):**
  **Eingearbeitet (Analyst):**
-->
Keine.

## Abnahme

**Durchlauf (Person):**
