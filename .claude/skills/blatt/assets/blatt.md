# UC-NN — <Titel>

- **Wer:** <Benutzergruppe aus docs/idee.md; mehrere mit Komma getrennt>
- **Ziel:** <ein Satz: was der Akteur erreichen will>
- **Vorher:** <was gelten muss, bevor es losgeht> | –
- **Nachher:** <was danach gespeichert oder geändert ist; was von einer Entscheidung abhängt: [En]>
- **Daten:** <was dieser Use Case neu dazubringt oder ändert, z. B. „Rechnung, neu: Datum der Freigabe“> | –
- **Bei Fehler:** <was bei jedem Fehler gilt, z. B. „Es wird nichts geändert.“>
- **Nutzt:** <Pfad · Klasse.methode> | nichts
- **Status:** Blatt
- **Durchsicht:** –

<!--
Kopf = Kontext.
- Wer: Stehen dort mehrere Gruppen, kann jede den ganzen Ablauf allein ausführen; im Ablauf und in den Fällen heißen sie dann „Der Akteur“.
- Daten: nur die Änderung. Woraus ein Ding besteht und was dafür gilt, steht in docs/use-cases/use-cases.md unter „Daten“.
- Nutzt: nur Klassen und Methoden, die der Analyst im Code gelesen hat.
  Der Bauer liest und benutzt genau diese, statt sie neu zu bauen.
- Status: Blatt → Entschieden (Person) → In Arbeit (k/n) → Abnahme → fertig (Person).
- Durchsicht: „–“, bis der Prüfer das Blatt vor dem Bauen gelesen hat; dann „erledigt“. Will die Person keine: „entfällt“.
-->

## Ablauf

1. <Wer> <tut …>
2. Das System <tut …> und nennt <dem Akteur, was er beim Erfolg erfährt>.

## Andere Wege

- 1a · Wenn <was anders ist als in Schritt 1>, dann antwortet das System mit <Erfolgs-Statuscode> | [En]; <der Akteur> erfährt, <was er dann beim Erfolg erfährt>. <Was danach anders ist als unter „Nachher“>

<!-- Wege, die das Ziel auch erreichen. Wird das Ziel nicht erreicht, steht es unter „Fälle“.
Die Buchstaben laufen mit „Fälle“ gemeinsam; jede Nummer kommt im Blatt nur einmal vor. Gibt es keine: „Keine.“ -->

## Fälle

- 2a · Falls <was bei Schritt 2 schiefgeht>, dann antwortet das System mit <Statuscode> | [En]; <der Akteur> erfährt, <was los ist, woran es liegt, was er jetzt tun kann>.
- 2b · Falls <…>, dann antwortet das System mit <Statuscode>; <der Akteur> erfährt, <…>. · einstellbar: <Wert, z. B. 15 Minuten>

<!-- Der Satz nennt den Bedarf, nicht die genaue Lösung. Verlangt er mehr als den Standard des Frameworks, steht der Grund dabei: „· mehr, weil: <Grund>“. „einstellbar“ steht immer zuletzt.
Was nur eine Oberfläche erfüllen kann (z. B. wo etwas steht oder wie es aussieht), gehört nicht ins Blatt. -->

## Bewusst nicht behandelt

- 2c · <Problem> · später | gar nicht · <warum; was dann geschieht>

<!-- Was hier steht, wird nicht gebaut und nicht getestet. Die Person hat es so gewählt.
später: Es kommt mit einem neuen kleinen Workshop. gar nicht: Der Standard des Frameworks genügt.
Gibt es nichts: „Nichts.“ -->

## Regeln

- BR-NNN · <Satz wortgleich aus dem Register> · S<n> · Fall <Nummern> | –
- BR-NNN · <Satz wortgleich aus dem Register> · einstellbar · S<n> · Fall <Nummern> | –

<!-- Nur Regeln des Fachs, die auch ohne die App gelten. Gibt es keine: „Keine.“ -->

## Entscheidungen

### E1 · <S-Nummer, falls nur ein Schritt betroffen> · <Frage>
**Warum sich die Frage stellt:** <1–2 Sätze>

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | <was gebaut würde> · [E1] <Stelle>: <Wert> | <was daraus folgt> |
| 2 | <was gebaut würde> · [E1] <Stelle>: <Wert> | <was daraus folgt> |

**Wahl (Person):**

<!-- Vorschlag 1 ist der Standard des Frameworks, wenn es einen gibt. Bei den anderen steht unter „Was daraus folgt“, was zusätzlich entsteht.
Keine Entscheidungen offen → „Keine offenen Entscheidungen.“ -->

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Status |
|---|---|---|---|---|---|
| S1 | <Methode> <Pfad> \| [En] | <ein Satz; Eingabefelder> | <Statuscode> \| [En] | <Nummern> \| – | offen |

<!-- Ein Schritt = genau ein REST-Endpunkt. Reihenfolge: jeder Schritt baut nur auf früheren auf.
In der Spalte „Fälle“ stehen auch die Nummern aus „Andere Wege“. -->

## Offene Punkte

<!-- Von Analyst, Bauer oder Prüfer ergänzt, wenn etwas fehlt oder strittig ist. Format:
- O1 · S<n> · <Fälle/Funde> | – · <was offen ist>
  **Wahl (Person):**
Weicht ein bestehendes Blatt von dem ab, was nach einem neuen Workshop auf dem Whiteboard gilt, schreibt der Analyst:
- O2 · S<n> · <Fälle> | – · Abweichung · Blatt: <…>. Whiteboard: <…> (<Frage und Nummer>). Vorschlag: <…>.
  **Wahl (Person):**
  **Eingearbeitet (Analyst):**
Ein Punkt des Prüfers aus der Durchsicht vor dem Bauen hat dieselben Felder:
- O3 · S<n> · <Fälle> | – · Durchsicht · <kein klarer Test | Widerspruch | fehlt | zu streng> · Blatt: <…>. <…>. Vorschlag: <…>.
-->
Keine.

## Abnahme

**Woran es die Benutzer merken:**

- <Benutzergruppe> · <Satz vom Whiteboard>

<!-- Die Person spielt diese Sätze bei der Abnahme durch, dazu den normalen Ablauf, die anderen Wege und einige Fälle. -->

**Durchlauf (Person):**
