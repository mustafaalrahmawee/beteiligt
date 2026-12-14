# Eine Regel ersetzen

Eigener Aufruf, nur auf Anweisung der Person, z. B. „BR-003 wird ersetzt: Ein Passwort hat mindestens 10 Zeichen.“ Ein Workshop läuft dafür nicht. Die Schritte in `SKILL.md` gelten dann nicht.

1. **Lesen:** `docs/use-cases/use-cases.md` (Regel-Register), „Begriffe“ in `docs/idee.md` und „Regeln schreiben“ in `references/blatt-schreiben.md`. Die Blätter erst in Schritt 4.
2. **Vorprüfung:** Die alte Regel steht im Register und hat noch kein „Ersetzt durch“. Die Person hat den neuen Satz genannt (bei einer Tabelle auch die neue Tabelle). Sonst: nachfragen und sonst nichts tun. Nenne dann in einer Zeile, was du verstanden hast, bevor du weiterarbeitest: „BR-NNN wird ersetzt durch: <neuer Satz>“.
3. **Register:** Die neue Regel kommt als neue Zeile mit der nächsten freien ID ins Register, geschrieben nach „Regeln schreiben“, Herkunft `Person`. Bei der alten Regel trägst du unter „Ersetzt durch“ die neue ID ein. Den Satz der alten Regel änderst du nicht.
4. **Blätter finden:** `grep -l <alte ID> docs/use-cases/uc*.md`, ohne die Prüfungsdateien.
5. **In jedem dieser Blätter:**
   - In der Regel-Zeile alte ID und Satz durch neue ID und Satz ersetzen, wortgleich aus dem Register. „einstellbar“, Schritte und Fälle der Zeile bleiben. Eine Tabelle unter der Zeile ebenso ersetzen.
   - Ändert die neue Regel mehr als diese Zeile (z. B. einen Fall, einen Statuscode oder „Nachher“): nicht selbst ändern. Neuer Eintrag unter „Offene Punkte“ mit dem Vermerk „Person entscheidet“.
   - Die Schritte aus der Regel-Zeile auf `offen` setzen.
   - Kopf-Status auf `In Arbeit (k/n)` (k = Zahl der GRÜNEN Schritte), auch wenn er `Abnahme` oder `fertig` war.
   - Steht der Use Case in `docs/use-cases/use-cases.md` auf ✅: zurück auf 📄.
6. **Melden und stoppen:** neue Regel mit ID und Satz; pro Blatt die Schritte, die wieder `offen` sind; neue offene Punkte. Dann stoppen. Danach ruft die Person für jedes betroffene Blatt `bauen` auf.
