# UC-01 — Am Produkt anmelden

- **Wer:** Bauaufsicht, Entwurfsverfasser, Fachstelle, Administration
- **Ziel:** Das Produkt weiß, wer arbeitet, und zeigt ihm nur das Seine.
- **Vorher:** Der Akteur hat ein eigenes Konto und kennt sein Passwort. Am Konto stehen Name, E-Mail-Adresse, Passwort, Rolle, bei der Rolle Fachstelle die Fachstelle, und ob das Konto gesperrt ist. Die Leitung hat ein normales Konto der Bauaufsicht. Konten und Fachstellen sind vorgegeben und entstehen mit S1, weil sie erst in UC-17 und UC-18 verwaltet werden:
  - die drei Fachstellen Brandschutz, Standsicherheit und Naturschutz
  - sieben Testkonten, keines gesperrt: Bauaufsicht 1, Entwurfsverfasser 2, Administration 1, Fachstelle 3 (je eines für Brandschutz, Standsicherheit und Naturschutz). Ihre Adressen enden auf „.example“, ihr Testpasswort darf im Repo stehen. Im echten Betrieb werden sie nie angelegt.
  - Konten für echte Personen gibt es erst, wenn UC-18 und UC-29 fertig sind. Ihre Passwörter stehen nie im Repo.
- **Nachher:** Nach dem Anmelden ist eine neue Anmeldung zu diesem Konto gespeichert, die von selbst beendeten Anmeldungen dieses Kontos sind gelöscht, und die falschen Versuche zählen wieder ab null. Die Anmeldung genügt dem Entwurfsverfasser auch für das Nachreichen von Bauvorlagen (UC-12). Nach dem Abmelden ist genau diese Anmeldung gelöscht. Konto, Rolle und Fachstelle bleiben unverändert.
- **Bei Fehler:** Der Aufruf wird nicht ausgeführt: Es entsteht keine Anmeldung, es endet keine, und am Konto ändert sich nichts.
- **Nutzt:**
  - `api/app/Models/User.php` · `User` (Konto mit Name, E-Mail-Adresse und Passwort; Rolle, Fachstelle und „gesperrt“ fehlen noch)
  - `api/database/migrations/2026_12_01_185008_create_personal_access_tokens_table.php` (Nachweise, mit Zeitpunkt der letzten Nutzung)
  - `api/config/sanctum.php` (heute läuft eine Anmeldung nie ab)
  - `api/bootstrap/app.php` (Fehler als JSON für alle Pfade unter `/api`)
  - `api/routes/api.php` (`GET /api/user`, der einzige vorhandene Endpunkt)
  - `api/app/Http/Controllers/Controller.php` · `Controller`
  - `api/database/seeders/DatabaseSeeder.php` · `DatabaseSeeder.run` (ein Testkonto ohne Rolle; die sieben Testkonten ersetzen es)
  - `api/database/factories/UserFactory.php` · `UserFactory.definition`
- **Status:** Blatt

## Ablauf

„Der Akteur“ ist jede der vier Gruppen für sich.

1. Der Akteur gibt die E-Mail-Adresse seines eigenen Kontos und sein Passwort an.
2. Das System sucht das eine Konto, zu dem die E-Mail-Adresse gehört, und prüft, ob das Passwort stimmt.
3. Das System erkennt am Konto die Rolle und bei der Rolle Fachstelle, welche es ist; der Akteur wählt beides nicht selbst.
4. Das System speichert die Anmeldung und nennt dem Akteur seinen Namen, seine E-Mail-Adresse, seine Rolle, seine Fachstelle oder dass er keine hat, und nach wie vielen Stunden ohne Nutzung die Anmeldung endet. Dazu gibt es ihm einen Nachweis (Bearer-Token) für die weiteren Aufrufe; den Nachweis bekommt er nur dieses eine Mal.
5. Der Akteur arbeitet weiter und schickt den Nachweis bei jedem Aufruf mit; er kann dabei nachsehen, als wer er angemeldet ist.
6. Das System erkennt bei jedem Aufruf die Person und liest Rolle und Fachstelle, wie sie gerade am Konto stehen. Es merkt sich den Zeitpunkt als letzte Nutzung; als erste Nutzung zählt das Anmelden. Beim Nachsehen nennt es dem Akteur dasselbe wie in Schritt 4, aber ohne den Nachweis.
7. Der Akteur meldet sich ab, wenn er fertig ist.
8. Das System beendet und löscht diese eine Anmeldung und nennt dem Akteur, dass sie beendet ist und dass seine anderen Anmeldungen weiter gelten.

## Fälle

**Für jede Ablehnung gilt:**

- Sprache der Texte: [E1]
- Form: [E3]
- Sie kommt auch dann als JSON, wenn der Client das nicht ausdrücklich verlangt.
- Sie nennt nie das Passwort, den Nachweis oder technische Einzelheiten.

**Anlaufstelle**, für alle gleich: Mitarbeiter wenden sich an die Administration (administration@landratsamt.example), Entwurfsverfasser an die Bauaufsicht (bauaufsicht@landratsamt.example). Die Adressen sind Beispielwerte und stehen in der Konfiguration, nicht fest im Code.

**Falscher Versuch** heißt: ein Anmelden, das mit 2a oder 2b endet. Nur diese werden gezählt, je E-Mail-Adresse.

- 1a · Falls E-Mail-Adresse oder Passwort fehlt oder leer ist oder die E-Mail-Adresse keine gültige Form hat, dann antwortet das System mit 422; der Akteur erfährt für jede betroffene Angabe, was fehlt oder nicht stimmt, alle auf einmal.
- 1b · Falls die E-Mail-Adresse anders groß- oder kleingeschrieben ist als am Konto oder Leerzeichen am Rand hat, dann antwortet das System mit 201; der Akteur erfährt dasselbe wie in Schritt 4, und die Anmeldung ist gespeichert.
- 2a · Falls es zu der E-Mail-Adresse kein Konto gibt, dann antwortet das System mit [E4]; der Akteur erfährt, dass E-Mail-Adresse oder Passwort nicht stimmt, dass die eigene E-Mail-Adresse und das Passwort für Beteiligt gemeint sind, und die Anlaufstelle. Er erfährt nicht, dass es kein Konto gibt. Der falsche Versuch wird gezählt.
- 2b · Falls es das Konto gibt, aber das Passwort falsch ist, auch weil der Akteur es vergessen hat (2c), dann antwortet das System mit [E4]; der Akteur erfährt wortgleich dasselbe wie bei 2a, auch wenn das Konto gesperrt oder unvollständig ist. Der falsche Versuch wird gezählt.
- 2d · Falls E-Mail-Adresse und Passwort stimmen, aber das Konto gesperrt ist, dann antwortet das System mit 403; der Akteur erfährt, dass sein Konto gesperrt ist, und die Anlaufstelle. Die falschen Versuche zählen wieder ab null, weil das Passwort stimmt.
- 2e · Falls jemand fünf falsche Versuche hintereinander mit derselben E-Mail-Adresse gemacht hat und in den 15 Minuten danach (Wartezeit) wieder ein falsches Passwort angibt, dann antwortet das System mit 429; der Akteur erfährt, dass es zu viele falsche Versuche waren, wie lange er noch warten muss und dass bis dahin auch das richtige Passwort nicht hilft. Der fünfte falsche Versuch bekommt noch die Antwort aus 2a oder 2b, erst der sechste wird so abgewiesen. Das gilt auch für E-Mail-Adressen ohne Konto. Versuche während der Wartezeit zählen nicht und verlängern sie nicht. Hat es 15 Minuten lang keinen falschen Versuch gegeben, beginnt die Zählung neu.
- 2f · Falls ein Fremder herausfinden will, welche E-Mail-Adressen ein Konto haben, dann antwortet das System mit [E4], ob es das Konto gibt oder nicht; er erfährt keinen Unterschied, weder am Text noch an der Form noch deutlich an der Antwortzeit.
- 2h · Falls der Akteur während der Wartezeit das richtige Passwort angibt, dann antwortet das System mit 429; der Akteur erfährt dasselbe wie bei 2e. Sind genau 15 Minuten seit dem fünften falschen Versuch vergangen, kann er sich wieder anmelden.
- 3a · Falls E-Mail-Adresse und Passwort stimmen, aber am Konto die Rolle fehlt oder bei der Rolle Fachstelle die Fachstelle, dann antwortet das System mit 403; der Akteur erfährt, dass sein Konto nicht vollständig eingerichtet ist, und die Anlaufstelle. Die falschen Versuche zählen wieder ab null, weil das Passwort stimmt.
- 4a · Falls der Akteur schon angemeldet ist und sich noch einmal anmeldet, dann antwortet das System mit 201; der Akteur erfährt dasselbe wie in Schritt 4. Es entsteht eine weitere Anmeldung, die früheren gelten weiter.
- 5a · Falls der Nachweis beim Aufruf fehlt, dann antwortet das System mit 401; der Akteur erfährt, dass er nicht angemeldet ist, dass der Aufruf nicht ausgeführt und nichts gespeichert wurde und dass er sich neu anmelden muss.
- 6a · Falls der Nachweis zu keiner Anmeldung gehört, dann antwortet das System mit 401; der Akteur erfährt wortgleich dasselbe wie bei 5a.
- 6b · Falls der Akteur nach dem Abmelden mit demselben Nachweis weiterarbeitet, dann antwortet das System mit 401; der Akteur erfährt wortgleich dasselbe wie bei 5a.
- 6c · Falls die Anmeldung 12 Stunden oder länger nicht benutzt wurde, auch weil der Akteur das Abmelden vergessen hat (7a), dann antwortet das System mit 401; der Akteur erfährt wortgleich dasselbe wie bei 5a.
- 6d · Falls das Konto gesperrt wird, während die Anmeldung noch gilt, dann antwortet das System ab dem nächsten Aufruf mit 401; der Akteur erfährt wortgleich dasselbe wie bei 5a.
- 6e · Falls Rolle oder Fachstelle am Konto geändert wird, während die Anmeldung noch gilt, dann antwortet das System mit 200; der Akteur erfährt beim Nachsehen sofort die neue Rolle oder Fachstelle, ohne sich neu anzumelden.
- 7b · Falls der Akteur sich abmeldet, obwohl die Anmeldung schon beendet ist, dann antwortet das System mit 401; der Akteur erfährt wortgleich dasselbe wie bei 5a. Der Text beginnt damit, dass er nicht angemeldet ist, damit er nicht glaubt, das Abmelden sei misslungen.
- 8a · Falls der Akteur beim Abmelden noch andere Anmeldungen hat, dann antwortet das System mit 200; der Akteur erfährt, dass nur diese eine Anmeldung beendet ist. Die anderen gelten weiter.

**Ohne eigenen Fall und ohne Test:**

- 2c und 7a sind für das System dasselbe wie 2b und 6c.
- 2g (Anmelden mit den Zugangsdaten einer anderen Person), 3b (falsche Rolle oder Fachstelle am Konto) und 5b (ein anderer arbeitet mit der Anmeldung weiter) kann das System nicht erkennen. Name, Rolle und Fachstelle in Schritt 4 und beim Nachsehen helfen dem Akteur, es selbst zu merken.
- 4b (Anmelden mit einem Passwort, das die Administration vergeben hat) läuft hier wie jedes Anmelden. Neu vergeben wird ein Passwort in UC-18, das eigene ändert man in UC-29.
- 6f (das Passwort wird geändert, während Anmeldungen gelten) gehört zu UC-18 und UC-29.

## Regeln

- BR-001 · Nur wer gültig angemeldet ist, darf im Produkt etwas sehen oder ändern. · S2, S3 · Fall 5a, 6a, 6b, 7b
- BR-002 · Jede Person darf nur mit ihrem eigenen Konto arbeiten. · S1 · – (Schritt 1; das System kann es nicht prüfen)
- BR-003 · Jedes Konto hat genau eine Rolle. · S1 · Fall 3a
- BR-004 · Jedes Konto mit der Rolle Fachstelle gehört zu genau einer Fachstelle. · S1 · Fall 3a
- BR-005 · Nur ein Konto mit der Rolle Fachstelle darf zu einer Fachstelle gehören. · S1 · – (Schritt 4)
- BR-006 · Jede E-Mail-Adresse gehört zu höchstens einem Konto. · S1 · – (Schritt 2)
- BR-007 · Groß- und Kleinschreibung und Leerzeichen am Rand machen bei einer E-Mail-Adresse keinen Unterschied. · S1 · Fall 1b
- BR-008 · Für jede Person gelten immer die Rolle und die Fachstelle, die gerade an ihrem Konto stehen. · S2 · Fall 6e
- BR-009 · Mit einem gesperrten Konto darf niemand arbeiten. · S1, S2 · Fall 2d, 6d
- BR-010 · Wenn seit dem fünften falschen Versuch hintereinander mit einer E-Mail-Adresse weniger als 15 Minuten vergangen sind, dann ist das Anmelden mit dieser E-Mail-Adresse gesperrt. · einstellbar · S1 · Fall 2e, 2h
- BR-011 · Wenn seit dem letzten falschen Versuch mit einer E-Mail-Adresse mindestens 15 Minuten vergangen sind, dann beginnt die Zählung der falschen Versuche neu. · einstellbar · S1 · Fall 2e
- BR-012 · Wenn eine Anmeldung seit mindestens 12 Stunden nicht benutzt wurde, dann gilt sie als beendet. · einstellbar · S2 · Fall 6c
- BR-013 · Wer kein richtiges Passwort angibt, darf nicht erfahren, ob es zu der E-Mail-Adresse ein Konto gibt. · S1 · Fall 2a, 2b, 2f
- BR-014 · Jedes Konto darf mehrere Anmeldungen zugleich haben. · S1 · Fall 4a
- BR-015 · Wenn sich jemand abmeldet, dann endet nur die Anmeldung, mit der er gerade arbeitet. · S3 · Fall 8a
- BR-016 · Wenn sich jemand abmeldet, dann wird diese Anmeldung sofort gelöscht. · S3 · Fall 6b
- BR-017 · Wenn sich jemand anmeldet, dann werden die von selbst beendeten Anmeldungen seines Kontos gelöscht. · S1 · – (Nachher)

## Entscheidungen

Es gibt noch keinen Endpunkt, von dem sich ein Muster übernehmen lässt. Was hier gewählt wird, gilt danach für alle Use Cases.

### E1 · In welcher Sprache sind Pfade, Feldnamen und Texte?
**Warum sich die Frage stellt:** Die Fachwörter und die Benutzer sind deutsch, das Framework ist englisch. Rolle und Fachstelle kommen in jedem Vorschlag als Wert in den Wörtern aus `docs/idee.md` zurück, zum Beispiel „Bauaufsicht“ oder „Brandschutz“.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Alles deutsch · [E1] Fälle · Sprache der Texte: deutsch · [E1] S1 · Endpunkt: `POST /api/anmeldungen` · [E1] S1 · Eingabefelder: `email`, `passwort` · [E1] S1 · Antwortfelder: `nachweis`, `name`, `email`, `rolle`, `fachstelle`, `gilt_stunden_ohne_nutzung` · [E1] S2 · Endpunkt: `GET /api/konto` · [E1] S3 · Endpunkt: `DELETE /api/anmeldungen/aktuell` | Vorschlag aus dem Workshop. Im Produkt stehen dieselben Wörter wie in der Idee und in den Blättern. `GET /api/user` entfällt. Feldnamen sind klein und ohne Umlaute. Für `passwort` ist eine Ausnahme nötig, damit Leerzeichen am Rand nicht abgeschnitten werden. Deutsche Texte für falsche Eingaben fehlen noch und entstehen mit S1. |
| 2 | Pfade und Feldnamen englisch, Texte deutsch · [E1] Fälle · Sprache der Texte: deutsch · [E1] S1 · Endpunkt: `POST /api/logins` · [E1] S1 · Eingabefelder: `email`, `password` · [E1] S1 · Antwortfelder: `token`, `name`, `email`, `role`, `specialist_office`, `valid_hours_without_use` · [E1] S2 · Endpunkt: `GET /api/user` · [E1] S3 · Endpunkt: `DELETE /api/logins/current` | Passt zum Framework und zum vorhandenen `GET /api/user`. Jedes Fachwort braucht eine englische Übersetzung, zum Beispiel für Fassung, Beteiligung und Auflage; die gibt es noch nicht. Deutsche Texte für falsche Eingaben entstehen mit S1. |
| 3 | Alles englisch · [E1] Fälle · Sprache der Texte: englisch · [E1] S1 · Endpunkt: `POST /api/logins` · [E1] S1 · Eingabefelder: `email`, `password` · [E1] S1 · Antwortfelder: `token`, `name`, `email`, `role`, `specialist_office`, `valid_hours_without_use` · [E1] S2 · Endpunkt: `GET /api/user` · [E1] S3 · Endpunkt: `DELETE /api/logins/current` | Am wenigsten Aufwand, Texte für falsche Eingaben bringt das Framework mit. Wer die Texte ungeändert anzeigt, zeigt den Benutzern Englisch. Die Übersetzungen der Fachwörter fehlen wie bei 2. |

**Wahl (Person):**

### E2 · Welche Form hat eine Antwort beim Erfolg?
**Warum sich die Frage stellt:** Jeder Client liest die Antworten aller Endpunkte auf dieselbe Weise. Später kommen Listen dazu, zum Beispiel in UC-05.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Mit Hülle · [E2] S1 · Form: die Felder stehen unter `data` · [E2] S2 · Form: die Felder stehen unter `data` · [E2] S3 · Form: nur ein Text im Feld `message`, ohne `data` | Vorschlag aus dem Workshop. Neben dem Inhalt ist Platz, zum Beispiel für Seitenzahlen bei Listen. Der Client liest immer eine Ebene tiefer. |
| 2 | Ohne Hülle · [E2] S1 · Form: die Felder stehen direkt in der Antwort · [E2] S2 · Form: die Felder stehen direkt in der Antwort · [E2] S3 · Form: nur ein Text im Feld `message` | Kürzere Antworten. Brauchen Listen später Seitenzahlen, haben sie eine andere Form als einzelne Antworten. |

**Wahl (Person):**

### E3 · Welche Form hat eine Ablehnung?
**Warum sich die Frage stellt:** Ein Client muss manche Ablehnungen unterscheiden, zum Beispiel „Konto gesperrt“ und „Konto nicht vollständig“, die beide 403 haben. Die Namen `message` und `errors` kommen vom Framework und bleiben in jedem Vorschlag und bei jeder Wahl in E1 gleich.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Text und feste Kennung · [E3] Fälle · Form: `message` (Text), `code` (Kennung des Falls: `eingabe_ungueltig` bei 1a, `zugangsdaten_falsch` bei 2a und 2b, `konto_gesperrt` bei 2d, `zu_viele_versuche` bei 2e und 2h, `konto_unvollstaendig` bei 3a, `nicht_angemeldet` bei 5a, 6a, 6b, 6c, 6d und 7b), bei 1a dazu `errors` (Texte je Feld), bei 2e und 2h dazu `wartezeit_sekunden` (Zahl) | Vorschlag aus dem Workshop. Der Client erkennt den Fall, ohne den Text zu lesen; Texte lassen sich später ändern. Jeder weitere Use Case legt für seine Fälle Kennungen fest. Die Kennungen und `wartezeit_sekunden` bleiben deutsch, auch wenn in E1 Vorschlag 2 oder 3 gewählt wird. |
| 2 | Nur Text · [E3] Fälle · Form: `message` (Text), bei 1a dazu `errors` (Texte je Feld); die Wartezeit bei 2e und 2h steht im Text und als Zahl in Sekunden im Antwortkopf `Retry-After` | Weniger Aufwand, so liefert es das Framework. Fälle mit demselben Statuscode unterscheidet der Client nur am Text. Kennungen später nachzutragen betrifft alle Endpunkte. |

**Wahl (Person):**

### E4 · S1 · Welchen Statuscode bekommt ein Anmelden mit falschen Zugangsdaten?
**Warum sich die Frage stellt:** Im Workshop war 401 einig, aber als Vorschlag, weil es noch kein Muster gibt. 401 bekommt auch jeder Aufruf ohne gültige Anmeldung (5a bis 7b). Die anderen Statuscodes stehen in den Fällen, wie sie im Workshop einig waren: 422, 403, 429 und 401.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | [E4] 2a · Statuscode: 401 · [E4] 2b · Statuscode: 401 · [E4] 2f · Statuscode: 401 | Vorschlag aus dem Workshop. 401 heißt immer: Das System weiß nicht, wer da ist. Ein Client, der bei 401 von selbst zum Anmelden führt, muss den Aufruf zum Anmelden davon ausnehmen. |
| 2 | [E4] 2a · Statuscode: 422 · [E4] 2b · Statuscode: 422 · [E4] 2f · Statuscode: 422 | 401 heißt dann nur: neu anmelden. Falsche Zugangsdaten und eine fehlende Angabe (1a) haben denselben Statuscode; unterscheiden kann der Client sie am Feld `errors`, das nur 1a hat. |

**Wahl (Person):**

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Status |
|---|---|---|---|---|---|
| S1 | [E1] | Meldet den Akteur an (Ablauf 1 bis 4). Eingabefelder: [E1], beide Pflicht; beim Passwort zählt jedes Zeichen, auch Leerzeichen am Rand. Antwortfelder: [E1]; ohne Fachstelle ist dieses Feld da und `null`, die Dauer ist die Zahl aus BR-012. Form: [E2]. Geprüft wird in dieser Reihenfolge: 1a, 2e und 2h, 2a und 2b, 2d, 3a. Mit S1 entstehen auch die vorgegebenen Fachstellen und Testkonten (siehe „Vorher“). | 201 | 1a, 1b, 2a, 2b, 2d, 2e, 2f, 2h, 3a, 4a | offen |
| S2 | [E1] | Nennt dem Akteur, als wer er angemeldet ist (Ablauf 5 und 6). Keine Eingabefelder. Antwortfelder wie bei S1, ohne den Nachweis. Form: [E2]. Hier entsteht die Prüfung der Anmeldung, die danach für jeden Endpunkt außer S1 gilt. | 200 | 5a, 6a, 6c, 6d, 6e | offen |
| S3 | [E1] | Beendet die Anmeldung, mit der der Akteur gerade arbeitet (Ablauf 7 und 8). Keine Eingabefelder. Form: [E2]. Davor läuft dieselbe Prüfung wie bei S2. | 200 | 6b, 7b, 8a | offen |

## Offene Punkte

Keine.

## Abnahme

**Durchlauf (Person):**
