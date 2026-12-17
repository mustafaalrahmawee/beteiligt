# Ein bestehendes Blatt vergleichen und ändern

Ein Blatt gilt für den Stand, zu dem es geschrieben wurde. Sagt eine Benutzergruppe später etwas anderes oder etwas Neues, erfährt das Blatt davon nichts. Dann läuft zu diesem Use Case wieder ein kleiner Workshop (Schritte 1 bis 4 in `SKILL.md`). Danach bringt diese Datei das Blatt nach: zuerst vergleichen, dann entscheidet die Person, dann ändern.

Welcher Teil gilt, ergibt die Tabelle in Schritt 1 von `SKILL.md`.

## Vergleichen

1. Lies das Blatt ganz, das Whiteboard dieses Use Case (`docs/whiteboard/ucNN-<slug>.md`) ganz mit jeder Wahl der Person, `docs/idee.md` und `docs/use-cases/use-cases.md`. Was vom Whiteboard gilt, steht in `references/blatt-schreiben.md`, Abschnitt 2. Code liest du nicht.
2. Vergleiche Vorher, Nachher, Daten, Bei Fehler, Ablauf, andere Wege, Fälle, „Bewusst nicht behandelt“, Regeln und „Woran es die Benutzer merken“ mit dem, was auf dem Whiteboard gilt. Eine Abweichung ist:
   - **Widerspruch:** Das Blatt sagt etwas, dem das Whiteboard widerspricht.
   - **Fehlt:** Das Whiteboard nennt ein Verhalten, einen Fall oder eine Regel, die im Blatt nicht vorkommt.

   Keine Abweichung ist: ein anderer Weg, der in einem älteren Blatt ohne „Andere Wege“ unter „Fälle“ steht; was im Blatt steht und auf dem Whiteboard nicht (es kommt aus einer früheren Entscheidung der Person oder aus dem Code); was nur eine Rolle gesagt hat und weder unter „Einig“ noch unter „Von den Rollen entschieden“ steht; eine andere Wortwahl bei gleichem Inhalt.
3. Wo die Person „bleibt offen“ gewählt hat, ist nichts geklärt. Daraus wird keine Abweichung; du nennst es in der Meldung.
4. „Wer“ und „Ziel“ folgen der Zeile des Use Case in `docs/use-cases/use-cases.md`. Steht auf dem Whiteboard dazu etwas anderes, nennst du es in der Meldung; die Person ändert zuerst die Liste.
5. Jede Abweichung wird ein neuer Eintrag unter „Offene Punkte“ im Blatt, mit leerer Wahl:

   ```
   - O<n> · S<n> · <Fälle> | – · Abweichung · Blatt: <was das Blatt sagt, oder „nichts“>. Whiteboard: <was dort gilt> (<Frage und Nummer>). Vorschlag: <welche Stelle wie lauten würde>.
     **Wahl (Person):**
   ```

   Der Vorschlag nennt jede Stelle, die sich ändern würde, mit ihrem neuen Wortlaut. Würde sich der Satz einer bestehenden Regel ändern, heißt der Vorschlag „BR-NNN ersetzen durch: <neuer Satz>“. Lässt sich eine Stelle nicht aus dem Whiteboard schreiben, weil etwas nach außen Sichtbares offen bleibt (z. B. ein Statuscode), nennt der Vorschlag das als Frage.
6. Sonst änderst du am Blatt nichts: keine Stelle, keinen Status. Gibt es zu einer Abweichung schon einen offenen Punkt, auch einen mit „nicht übernehmen“, schreibst du sie nicht noch einmal.
7. Trage ein, was die Person unter „Ohne Use Case“ gewählt hat, wie in `references/blatt-schreiben.md`, Abschnitt 5. Trage dann im Whiteboard unter „Entstanden daraus“ den Pfad des Blatts ein.
8. **Melden und stoppen:** jede Abweichung mit ihrer Nummer in einem Satz, oder „Das Blatt stimmt mit dem Whiteboard überein.“; was nicht geklärt ist (Punkt 3); was die Liste betrifft (Punkt 4). Als Nächstes füllt die Person bei jeder Abweichung die Wahl („übernehmen“, „nicht übernehmen: <Grund>“ oder ihren eigenen Wortlaut) und ruft `blatt` für diesen Use Case wieder auf. Solange eine Wahl leer ist, wird an diesem Blatt nicht weitergebaut.

## Ändern

Gilt für Abweichungen und für Punkte aus der Durchsicht des Prüfers.

1. Lies das Blatt ganz und `docs/use-cases/use-cases.md` (Regel-Register). Nennt die Person ihre Wahl im Aufruf, trägst du sie zuerst wortgleich ins Feld „Wahl (Person)“ ein.
2. Für jeden Punkt mit einer Wahl, die nicht mit „nicht übernehmen“ beginnt:
   - Ändere genau die Stellen, die der Vorschlag nennt. Nennt die Wahl einen eigenen Wortlaut, gilt dieser.
   - Ein neuer anderer Weg kommt unter „Andere Wege“; fehlt der Abschnitt, legst du ihn nach „Ablauf“ an, nur mit dem neuen Weg. Ein neuer anderer Weg und ein neuer Fall bekommen den nächsten freien Buchstaben seines Schritts im Ablauf und stehen in der Schritt-Tabelle bei genau einem Schritt. Stand das Problem bisher unter „Bewusst nicht behandelt“, behält es seine Nummer, und die Zeile dort fällt weg.
   - Eine neue Regel schreibst du nach „Regeln schreiben“ in `references/blatt-schreiben.md`, mit der nächsten freien ID und der Herkunft `Workshop` oder `Person`, und trägst sie ins Regel-Register ein.
   - Eine neue Angabe zu den Daten trägst du auch in `docs/use-cases/use-cases.md` unter „Daten“ ein, wie in `references/blatt-schreiben.md`, Abschnitt 5. Ändert der Punkt dort eine bestehende Angabe, nennst du in der Meldung die anderen Use Cases aus der Spalte „Aus“. Ebenso trägst du eine neue Vorgabe für alle Use Cases in `AGENTS.md` ein.
   - Heißt der Vorschlag „BR-NNN ersetzen durch …“, ersetzt du die Regel nach `references/regel-ersetzen.md`, in allen Blättern.
   - Braucht die Änderung einen weiteren Endpunkt, kommt ein neuer Schritt mit der nächsten Nummer ans Ende der Tabelle, Status `offen`.
   - Verboten: mehr ändern, als der Punkt nennt. Reicht das nicht, weil etwas nach außen Sichtbares offen bleibt, das weder die Wahl noch der Vorschlag festlegt: Du arbeitest den Punkt nicht ein und nennst in der Meldung, was fehlt.
   - Passt der Use Case danach nicht mehr auf die Zielebene (siehe „Festlegungen“ in `SKILL.md`): Du arbeitest den Punkt nicht ein. Stopp, melden („teilen“).
3. Unter jeden eingearbeiteten Punkt schreibst du, was geändert ist:

   ```
     **Eingearbeitet (Analyst):** <geänderte Stellen> · wieder offen: S<n> | –
   ```
4. **Status:** Jeder Schritt, dessen Endpunkt, Erfolg, andere Wege, Fälle oder Regeln sich geändert haben und der nicht `offen` ist, steht wieder auf `offen`. Ist dadurch ein Schritt zurückgesetzt oder ein neuer dazugekommen und war der Kopf-Status `In Arbeit (k/n)`, `Abnahme` oder `fertig`: Kopf-Status `In Arbeit (k/n)` (k = Zahl der GRÜNEN Schritte); steht der Use Case in `docs/use-cases/use-cases.md` auf ✅: zurück auf 📄. War der Kopf-Status `Blatt` oder `Entschieden`, bleibt er.
5. **Prüfen:** Führe das Prüfskript aus (Schritt 6 in `SKILL.md`). Seine Befunde zu Kopf-Status, Schritt-Status und ausgefüllten Feldern „(Person)“ gelten für ein bestehendes Blatt nicht; jeden anderen behebst du. Prüfe danach: Jede geänderte Stelle steht in einem Punkt mit „Eingearbeitet“; kein Punkt mit „nicht übernehmen“ hat etwas geändert; jeder Fall steht bei genau einem Schritt; jede Regel-ID steht mit demselben Satz im Register.
6. **Melden und stoppen:** pro Punkt, was geändert ist; die Schritte, die wieder `offen` sind; neue Regeln mit ID und Satz; Punkte, die du nicht einarbeiten konntest, mit dem, was fehlt. Dann stoppen. Danach ruft die Person `bauen` auf; steht der Kopf-Status noch auf `Blatt`, setzt sie ihn vorher auf `Entschieden`.
