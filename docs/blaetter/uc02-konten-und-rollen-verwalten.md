# UC-02 — Konten und Rollen verwalten

- **Use Case:** UC-02 · Konten und Rollen verwalten
- **Baut auf:** UC-01
- **Risiko:** hoch
- **Status:** In Arbeit (1/2)
- **Code:** `api/routes/api.php`, `api/routes/console.php`, `api/app/Http/Controllers/UserController.php`, `api/app/Http/Requests/StoreUserRequest.php`, `api/app/Enums/Role.php`, `api/app/Models/User.php`, `api/database/migrations/0001_01_01_000000_create_users_table.php`, `api/database/factories/UserFactory.php`, `api/config/sanctum.php`

## Kurz gesagt

Die Administration richtet Konten ein, pflegt ihre Angaben und vergibt die Rollen für das Bauantragsverfahren. Verlässt jemand den Dienst, kann sie das Konto deaktivieren.

## Eine kleine Geschichte

Mira verwaltet die Konten der Behörde. Nora beginnt bei der Bauaufsicht und braucht dafür Zugang. Als Nora zur Fachstelle wechselt, trägt Mira ihre neue E-Mail-Adresse ein und ändert ihre Rolle. An Noras letztem Arbeitstag sperrt Mira ihren Zugang.

## Wer will was?

- **Wer:** Administration.
- **Ziel:** Einer Person für ihre Aufgabe Zugang geben, ihn anpassen und bei ihrem Ausscheiden beenden.
- **Auslöser:** Eine Person tritt ein, ihre Angaben oder Aufgaben ändern sich oder sie scheidet aus.
- **Vorher:** Mira hat ein aktives Konto mit der Rolle Administration und ein gültiges Token aus UC-01. Für Änderungen kennt sie die Kennung des Zielkontos. E5 klärt den ersten Zugang.
- **Nachher (Erfolg):** Das Konto besteht mit den angeforderten Angaben, Rollen und dem angeforderten Zustand. Eine Deaktivierung erhält die Kennung des Kontos.
- **Nachher (Fehler):** Die abgelehnte Anfrage ändert weder Kontodaten und Rollen noch die Gültigkeit von Token.

## Der normale Ablauf

1. Die Administration sendet Namen, E-Mail-Adresse, Passwort und die gewünschte Rolle für das neue Konto.
2. Das System prüft Miras Token und ihre aktuelle Berechtigung.
3. Das System prüft die Angaben, legt das Konto aktiv an und gibt seine Kennung zurück.
4. Die Administration sendet für diese Kennung Noras geänderte Adresse und ihre neue Rolle.
5. Das System prüft Miras Berechtigung und die neuen Angaben. Das System speichert Adresse und Rolle gemeinsam in Noras Konto.
6. Die Administration fordert später die Deaktivierung des Kontos an.
7. Das System prüft erneut die Berechtigung, deaktiviert das Konto und beendet Noras Zugriff.

Anlegen, Ändern und Deaktivieren sind eigenständige Anfragen. Mira kann auch nur eine Adresse oder nur die Rollen ändern.

## Was schiefgehen kann

- **2a** Das Token fehlt oder ist ungültig. Das System antwortet bei jeder Verwaltungsanfrage mit HTTP 401.
- **2b** Das angemeldete Konto hat die Rolle Administration nicht. Das System verweigert den Zugriff mit HTTP 403, auch wenn dieses Konto die Rolle früher hatte.
- **3a** Eine Pflichtangabe fehlt oder hat eine ungültige Form. Das System meldet HTTP 422 mit dem betroffenen Feld. Das gilt auch für ungültige Änderungsangaben.
- **3b** Ein anderes Konto verwendet die Adresse bereits. Das System weist das Anlegen oder die Änderung mit HTTP 422 für `email` zurück.
- **3c** Eine angegebene Rolle gehört zu keinem der vier Akteure. Das System weist die Vergabe mit HTTP 422 für das Rollenfeld zurück.
- **5a** Unter der Kennung gibt es kein Zielkonto. Das System meldet HTTP 404. Das gilt auch beim Deaktivieren.
- **5b** Mira würde dem letzten aktiven Administrationskonto die Rolle entziehen oder es deaktivieren. Die Reaktion bestimmt E4.

## Regeln, die hier gelten

### BR-003 · Nur ein Konto mit der Rolle Administration darf Konten verwalten. (neu)

- 🚫 Blockiert → Vor jeder Änderung prüft das System das Token und die aktuelle Rolle.
- **Warum:** Mit der Rollenvergabe entscheidet die Administration über den Zugang anderer Personen.
- **Kann sich ändern:** nein → im Code
- **Fälle:** 2a, 2b
- **Geprüft in:** `api/routes/api.php`, Middleware `auth:sanctum` der Route `POST /api/users`; `api/app/Http/Requests/StoreUserRequest.php`, `StoreUserRequest::authorize`

### BR-004 · Ein Konto hat immer eine eindeutige E-Mail-Adresse. (neu)

- 📌 Ist so → Eine Adresse gehört auch nach einer Änderung höchstens einem Konto.
- **Warum:** UC-01 ordnet eine Anmeldung anhand dieser Adresse einem Konto zu.
- **Kann sich ändern:** nein → im Code
- **Fälle:** 3b
- **Geprüft in:** `api/app/Http/Requests/StoreUserRequest.php`, `StoreUserRequest::rules`; `api/app/Http/Controllers/UserController.php`, `UserController::store`

### BR-002 · Nur ein aktives Konto darf ein neues Zugangstoken erhalten.

- 🚫 Blockiert → Nach der Deaktivierung weist UC-01 auch eine Anmeldung mit richtigem Passwort zurück.
- **Warum:** Nora darf ihren beendeten Zugang durch erneutes Anmelden nicht wiedererlangen.
- **Kann sich ändern:** nein → im Code
- **Fälle:** – (Folge einer erfolgreichen Deaktivierung)
- **Geprüft in:**

## Beispiele = Fertig, wenn …

Mira ist als Administration angemeldet. Nora soll das Konto mit der Adresse `nora@example.org` erhalten. Jedes Beispiel beginnt mit dem jeweils beschriebenen Bestand. Bei jeder abgelehnten Anfrage bleiben Konten, Rollen und vorhandene Token unverändert.

**BR-003 · Wer Konten verwalten darf**

- ❌ **S1 / 2a** Mira sendet Noras vollständige Angaben ohne Token. HTTP 401. Es entsteht kein Konto.
- ❌ **S1 / 2b** Nora versucht als Bauaufsicht, ein weiteres Konto anzulegen. HTTP 403. Es entsteht kein Konto.
- ❌ **S2 / 2b** Mira hat noch ein gültiges Token, inzwischen aber nur die Rolle Fachstelle. Sie will Noras Rolle ändern. HTTP 403. Noras Rolle bleibt erhalten.

**BR-004 · Belegte Adresse**

- ❌ **S1 / 3b** Mira legt Nora mit der Adresse eines deaktivierten Kontos an. HTTP 422 für `email`. Es entsteht kein Konto.
- ❌ **S2 / 3b** Mira sendet für Nora einen neuen Namen zusammen mit Miras eigener Adresse. HTTP 422 für `email`. Nora behält Namen und Adresse.

**BR-002 · Anmeldung nach der Deaktivierung**

- ❌ **S2** Nach erfolgreicher Deaktivierung meldet Nora sich mit ihrem richtigen Passwort an. UC-01 liefert HTTP 401. Es entsteht kein Token.

**Anlegen, Ändern und Deaktivieren**

- ✅ **S1** Mira legt Nora mit Namen, freier Adresse, Passwort und Rolle Bauaufsicht an. HTTP 201 mit der Kennung. Unter dieser Kennung besteht ein aktives Konto mit diesen Angaben und einem Prüfwert für das Passwort.
- ❌ **S1 / 3a** Mira lässt das Passwort weg. HTTP 422 für `password`. Es entsteht kein Konto.
- ❌ **S1 / 3c** Mira gibt „Bauherr“ als Rolle an. HTTP 422 für das Rollenfeld. Es entsteht kein Konto.
- ✅ **S2** Mira ändert nur Noras Adresse auf `nora.fachstelle@example.org`. HTTP 200 oder 204 nach E1. Unter derselben Kennung ist nur die Adresse geändert.
- ✅ **S2** Mira weist Nora die Rolle Fachstelle zu. HTTP 200 oder 204 nach E1. Noras bisherige Zuweisung ist durch die übermittelte Zuweisung ersetzt.
- ⚠️ **S2** Mira sendet für Nora die Liste mit Bauaufsicht und Fachstelle als Wert des Rollenfelds. Bei E2.1 erhält sie HTTP 422 und Noras Rolle bleibt erhalten. Bei E2.2 erhält sie HTTP 200 oder 204 nach E1 und Nora hat genau diese beiden Rollen.
- ✅ **S2** Mira deaktiviert Nora, während Nora ein gültiges Token hat. HTTP 200 oder 204 nach E1. Noras Konto besteht als inaktiv fort. Mit dem alten Token liefert `GET /api/user` jetzt HTTP 401 (E3).
- ❌ **S2 / 2a** Mira sendet die Deaktivierung mit einem ungültigen Token. HTTP 401. Nora bleibt aktiv.
- ❌ **S2 / 3a** Mira gibt `nora@` als neue Adresse an. HTTP 422 für `email`. Noras Adresse bleibt erhalten.
- ❌ **S2 / 3c** Mira will Noras Rolle durch „Bauherr“ ersetzen. HTTP 422 für das Rollenfeld. Nora behält ihre Rolle.
- ❌ **S2 / 5a** Mira deaktiviert die unbekannte Kennung 999. HTTP 404. Der Kontobestand bleibt gleich.
- ⚠️ **S2 / 5b** Mira deaktiviert ihr eigenes Konto als letzte aktive Administration. Bei E4.1 erhält sie HTTP 409 und bleibt aktiv. Bei E4.2 erhält sie HTTP 200 oder 204 nach E1 und ihr Konto ist inaktiv.

## Entscheidungen

### E1 · Wie legt der Client Konten an und wie sendet er Änderungen?

**Warum sich die Frage stellt:** UC-01 kennt den Lesezugriff auf das eigene Konto. Für schreibende Zugriffe auf andere Konten fehlt ein Muster. Beide Vorschläge erwarten JSON. Beim Anlegen sind `name`, `email`, `password` und die Zuweisung aus E2 Pflicht. Beim Ändern sendet der Client mindestens eine Änderung aus Name, Adresse, Passwort, Rollenzuweisung oder Deaktivierung (`is_active: false`). Name und Passwort sind nichtleere Texte, für die Adresse gilt die Form aus UC-01. Fehlende Änderungsfelder behalten ihren Wert. Eingabefehler verwenden wie in UC-01 `message` und `errors`, andere Fehler ein JSON-Feld `message`.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | S1 `POST /api/users` liefert 201. S2 `PATCH /api/users/{id}` liefert 200. Beide Antworten enthalten Kennung, Namen, Adresse, Rollenfeld und Aktivzustand als JSON-Objekt (`id`, `name`, `email`, E2, `is_active`). | Mira sieht nach jedem Schreiben den gespeicherten Stand. |
| 2 | S1 `POST /api/accounts` liefert 201 mit `{"id":…}`. S2 `PATCH /api/accounts/{id}` liefert 204 mit leerer Antwort. | Mira erhält die Kennung beim Anlegen und beim Ändern eine Bestätigung ohne Kontodaten. |

**Wahl (Person):** E1 Vorschlag 1

### E2 · Wie viele Rollen darf die Administration einem Konto zuweisen?

**Warum sich die Frage stellt:** Die Idee nennt vier Akteure. Ob eine Person mehrere Aufgaben gleichzeitig übernehmen kann, ist offen. Die Rollenwerte sind in beiden Vorschlägen `Entwurfsverfasser`, `Bauaufsicht`, `Fachstelle` und `Administration`.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Das Feld `role` enthält genau einen Rollenwert. | Eine neue Rolle ersetzt die bisherige. |
| 2 | Das Feld `roles` enthält eine Liste mit mindestens einem Rollenwert, jeder Wert höchstens einmal. | Eine Person kann mehrere Aufgaben übernehmen. Eine gesendete Liste ersetzt alle bisherigen Zuweisungen. |

**Wahl (Person):** E2 Vorschlag 1

### E3 · Wie endet der Zugriff mit bereits ausgestellten Token?

**Warum sich die Frage stellt:** BR-002 verhindert eine erneute Anmeldung. Der vorhandene Lesezugriff prüft ein bereits ausgestelltes Token.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Mit der Deaktivierung werden alle Token des Zielkontos gelöscht. | Selbst bei einer späteren Freigabe ist eine neue Anmeldung nötig. |
| 2 | Das Token bleibt gespeichert. Jeder geschützte Zugriff eines inaktiven Kontos liefert HTTP 401. | Bei einer späteren Freigabe könnte ein noch gültiges Token wieder genutzt werden. |

**Wahl (Person):** E3 Vorschlag 1

### E4 · Darf das letzte aktive Administrationskonto seine Berechtigung verlieren?

**Warum sich die Frage stellt:** Nach einem Rollenentzug oder einer Deaktivierung könnte niemand mehr die Konten über die API verwalten.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Die API weist beide Änderungen mit HTTP 409 zurück, sobald sonst keine aktive Administration übrig wäre. Das gilt auch bei gleichzeitigen Anfragen. | Vor dem Wechsel muss eine zweite aktive Administration vorhanden sein. |
| 2 | Die API erlaubt beide Änderungen mit dem normalen Erfolgscode aus E1. | Für die Wiederherstellung ist ein Eingriff außerhalb der API nötig. |

**Wahl (Person):** E4 Vorschlag 1

### E5 · Wie erhält das erste bestehende Konto die Rolle Administration?

**Warum sich die Frage stellt:** Bestehende Konten kennen noch keine Rolle. Für S1 braucht Mira bereits Verwaltungsrechte. In beiden Vorschlägen erhalten weitere Bestandskonten erst dann eine Rolle, wenn die Administration sie ausdrücklich zuweist. Ihre Anmeldung nach UC-01 bleibt möglich, sofern sie aktiv sind.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Beim Einrichten weist der Betrieb einem ausdrücklich ausgewählten aktiven Konto die erste Administrationsrolle direkt in der Datenbank zu. | Es ist kein zusätzlicher API-Endpunkt nötig. Der Betrieb benötigt Datenbankzugriff. |
| 2 | Ein lokaler Einrichtungsbefehl vergibt die erste Administrationsrolle an ein bestehendes aktives Konto anhand der E-Mail-Adresse. Er ist nur nutzbar, solange es keine aktive Administration gibt. | Der Betrieb kann die erste Administration ohne direkte Datenbankänderung einrichten. Der Befehl gehört zur Einrichtung von S1. |

**Wahl (Person):** E5 Vorschlag 2

### Vom Schreiber entschieden

| Was | Entscheidung | Warum |
|---|---|---|
| Kontodaten | Beide Endpunkte verwenden das Konto aus UC-01 samt Kennung, eindeutigem Adressfeld, Passwort-Prüfwert und Aktivzustand. | Anmeldung und Verwaltung arbeiten damit am selben Bestand. |
| Speichern | Jede Anfrage speichert die zusammengehörenden Änderungen vollständig oder verwirft sie gemeinsam. | Ein Fehler darf keine halbe Rollenänderung oder Deaktivierung hinterlassen. |

## Schritte

Die Pfade in der Tabelle zeigen Vorschlag E1.1. Bei E1.2 gelten für dieselben Schritte die Pfade und Antworten aus dessen Tabellenzeile.

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Beispiele | Status |
|---|---|---|---|---|---|---|
| S1 | `POST /api/users` | Legt ein aktives Konto mit Namen, E-Mail-Adresse, Passwort und Rollenzuweisung an. | 201 | 2a, 2b, 3a, 3b, 3c | 6 | GRÜN |
| S2 | `PATCH /api/users/{id}` | Ändert die gesendeten Kontodaten oder Rollen oder deaktiviert das Konto. | 200 (E1.1) oder 204 (E1.2) | 2a, 2b, 3a, 3b, 3c, 5a, 5b | 12 | offen |

**Nicht abgedeckt:** Alle aufgeführten Fälle sind einem Schritt zugeordnet. Die Zuordnung zu einer bestimmten Fachstelle gehört zu UC-03.

## Offene Punkte

- O1 · S1 · P2 · Die Spalte `role` steht in der Erstmigration `api/database/migrations/0001_01_01_000000_create_users_table.php`. Eine Datenbank mit dem Schema aus UC-01 erhält sie nur durch `migrate:fresh`, nicht durch `migrate`.
  **Wahl (Person):** weil wir am Anfang des Projekt, du kannst api/database/migrations/2026_12_02_000000_add_role_to_users_table.php direkt in users Tabelle verschieben.
- O2 · S1 · P4 · `POST /api/users` prüft beim Passwort keine Grenze von Bcrypt. Ein Passwort über 72 Bytes wird angelegt, Bcrypt berücksichtigt davon nur die ersten 72 Bytes. Ein Passwort mit Nullbyte führt zu HTTP 500.
  **Wahl (Person):** Ja ist ueberfluessig. wir sollen dies rule entfernen.

## Abnahme

**Durchlauf (Person):**
