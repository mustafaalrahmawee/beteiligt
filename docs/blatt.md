# UC-NN — <Titel>

- **Use Case:** UC-NN · <Titel> · <Release>
- **Baut auf:** <UC-IDs> | nichts
- **Risiko:** niedrig | mittel | hoch
- **Status:** Blatt
- **Code:** (wird beim Bauen ergänzt)

<!--
Kopf = Kontext.
- Baut auf: Vor dem Bauen werden die Blätter dieser Use Cases und dort die
  Pfade unter „Code“ gelesen, und nur diese.
- Status: Blatt → Entschieden (Person) → In Arbeit (k/n) → Abnahme → fertig (Person).
- Code: die wichtigsten Pfade; das Gedächtnis für spätere Use Cases.
-->

## Kurz gesagt
<1–2 Sätze: was passiert und wozu>

## Eine kleine Geschichte
<3–4 Sätze: konkrete Person mit Namen, konkrete Situation, warum jetzt, was am Ende passiert. Keine Fachbegriffe.>

## Wer will was?
- **Wer:** <Akteur>
- **Ziel:** <was der Akteur erreichen will>
- **Auslöser:** <was den Use Case startet>
- **Vorher:** <was gelten muss>
- **Nachher (Erfolg):** <was danach gilt>
- **Nachher (Fehler):** <was mindestens gilt, wenn es schiefgeht>

## Der normale Ablauf
1. <Akteur tut …>
2. <Das System tut …>

<!-- 3–9 Schritte, ohne Fehler und Sonderfälle. Erst festlegen, dann Fälle nummerieren. -->

## Was schiefgehen kann
- <N><a> <was bei Schritt N schiefgeht>
     → <was das System dann tut>

<!-- Zahl = Schritt im normalen Ablauf, Buchstabe = 1., 2., … Problem dort.
Schritte ohne Problem bekommen keinen Eintrag. Bei niedrigem Risiko reicht
„Keine nennenswerten Sonderfälle.“ -->

## Regeln, die hier gelten

### BR-NNN · <Nur … darf … | Wenn …, dann … | … wird berechnet als … | Ein … hat immer …>
- <🚫 Blockiert | ⚡ Löst aus | 🧮 Berechnet | 💡 Folgert | 📌 Ist so> → <was bei einem Verstoß passiert>
- **Warum:** <ein Satz>
- **Kann sich ändern:** nein → im Code | ja → in Einstellungen
- **Fälle:** <Nummern> | –
- **Geprüft in:** (wird beim Bauen eingetragen)

<!-- Bekannte Regeln: ID und Satz wortgleich aus dem Register. Neue Regeln: „(neu)“ hinter den Satz. -->

## Beispiele = Fertig, wenn …

**BR-NNN · <Kurzname>**
- ✅ <Person> <tut X>
     → <erwartetes Ergebnis>
- ❌ <Person> <tut Y>
     → <Fehler>, <was sich nicht ändert>
- ⚠️ <Teil schlägt fehl>
     → <was trotzdem gilt>

**<Eingabe / Sonstiges ohne Regel>**
- ❌ …

<!-- Jedes Beispiel prüft genau eine Sache und wird genau ein Test. -->

## Entscheidungen

### E1 · <S-Nummer, falls nur ein Schritt betroffen> · <Frage>
**Warum sich die Frage stellt:** <1–2 Sätze>

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | | |
| 2 | | |

**Wahl (Person):**

### Vom Schreiber entschieden
| Was | Entscheidung | Warum |
|---|---|---|
| | | |

<!-- Keine Entscheidungen offen → „Keine offenen Entscheidungen.“ -->

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Beispiele | Status |
|---|---|---|---|---|---|---|
| S1 | <Methode> <Pfad> | <ein Satz; Eingabefelder> | <Statuscode> | <Nummern> \| – | <Anzahl> | offen |

<!-- Ein Schritt = genau ein REST-Endpunkt. Reihenfolge: jeder Schritt baut nur auf früheren auf. -->


**Nicht abgedeckt:** <Fälle ohne Schritt> | alles abgedeckt

## Offene Punkte

<!-- Von Bauer oder Prüfer ergänzt, wenn etwas fehlt oder strittig ist. Format:
- O1 · S<n> · <Fälle/Funde> | – · <was offen ist>
  **Wahl (Person):**
-->
Keine.

## Abnahme

**Durchlauf (Person):**
