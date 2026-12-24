# UC-02 — Benutzerkonto einrichten

- **Wer:** Administration
- **Ziel:** Die Person kann sich anmelden und sieht, was sie für ihre Arbeit braucht.
- **Vorher:** Ein Konto mit der Rolle Administration ist angemeldet; dafür genügt das Beispielkonto, einen eigenen Weg für das erste Konto baut UC-02 nicht. Die Administration hat Name, E-Mail-Adresse und Rolle des neuen Benutzers, gemeldet von jemandem, der den Zugang genehmigen darf; das geschieht außerhalb des Produkts. Zu dieser E-Mail-Adresse gibt es noch kein Benutzerkonto.
- **Nachher:** Es gibt ein Benutzerkonto mit genau einer Rolle und dem Passwort, das der neue Benutzer selbst gesetzt hat. Am Konto steht, wer es wann angelegt hat, wer den neuen Benutzer zuletzt wann eingeladen hat und wann er sein erstes Passwort gesetzt hat. Die Einladung ist verbraucht und gelöscht. Angemeldet ist er noch nicht; das geschieht mit UC-01. Verfahren, Fachstelle und Team kommen mit UC-03, UC-06 und UC-21.
- **Daten:** Benutzerkonto, neu: angelegt am, angelegt von, erstes Passwort gesetzt am, zuletzt eingeladen am, zuletzt eingeladen von · Einladung, neu: Benutzerkonto, ausgestellt am, gültig bis
- **Bei Fehler:** Bei 403, 422 und 429 ändert sich nichts: Es entstehen weder Benutzerkonto noch Einladung, eine gültige Einladung gilt weiter, und das Passwort bleibt, wie es ist. Bei 500 ist das nicht sicher: Das Benutzerkonto kann schon gespeichert oder die frühere Einladung schon ungültig sein, ohne dass eine E-Mail hinausging; dann hilft eine neue Einladung (1a). Bei 500 können „zuletzt eingeladen am“ und „zuletzt eingeladen von“ schon gefüllt sein, obwohl es keine Einladung gibt; die nächste Einladung überschreibt beide. Beim Setzen des Passworts kann bei 500 das neue Passwort schon gelten und die Einladung noch da sein; der neue Benutzer meldet sich dann damit an oder versucht es mit derselben Einladung noch einmal, sonst endet sie von selbst (4a).
- **Nutzt:**
  - `api/app/Models/User.php` · `User` · Benutzerkonto; `CanResetPassword` und `Notifiable` bringt es schon mit, damit kann es einen Einmal-Schlüssel und eine E-Mail bekommen
  - `api/app/Enums/Role.php` · `Role` · die sechs Rollen
  - `api/vendor/laravel/framework/src/Illuminate/Auth/Passwords/PasswordBroker.php` · `PasswordBroker.sendResetLink`, `PasswordBroker.reset` · der fertige Weg „Passwort zurücksetzen“: Einmal-Schlüssel erzeugen, prüfen und nach Gebrauch löschen
  - `api/app/Http/Controllers/AuthController.php`, `api/app/Http/Requests/LoginRequest.php`, `api/app/Http/Resources/UserResource.php` · Muster für Endpunkt, Eingabeprüfung und Antwort
  - `api/routes/api.php` · Endpunkte; `POST /api/login` zeigt, wie eine Ausnahme von der Anmeldepflicht aussieht
  - `api/bootstrap/app.php` · Anmeldepflicht für alle Endpunkte; setzt zu jedem Statuscode den deutschen Text ein
  - `api/config/auth.php` · `passwords` (Dauer und Wartezeit des Einmal-Schlüssels), `timebox_duration` (Mindestdauer einer Ablehnung), `admin_email` (E-Mail-Adresse der Administration)
  - `api/config/mail.php`, `api/config/database.php`, `api/config/app.php` · Einstellungen für E-Mail und Absender, Datenbank und Zeitzone (UTC, bleibt so)
  - `api/lang/de/auth.php`, `api/lang/de/http.php`, `api/lang/de/validation.php` · deutsche Texte; für 403, zu lange Angaben, unbekannte Rolle und vergebene E-Mail-Adresse fehlen sie noch
  - `api/database/migrations/0001_01_01_000000_create_users_table.php` · speichert das Benutzerkonto mit „angelegt am“ und die Einmal-Schlüssel, je E-Mail-Adresse höchstens einen
  - `api/database/factories/UserFactory.php`, `api/database/seeders/DatabaseSeeder.php` · Konten für Tests und die sechs Beispielkonten
  - `docker-compose.yml`, `api/.env.example`, `api/phpunit.xml` · lokale Umgebung; im Test verlässt keine E-Mail das Programm
- **Wissen:** Entwurf, bis ein echter Benutzer es bestätigt: Administration (ausgedacht)
- **Status:** fertig
- **Durchsicht:** erledigt

<!--
Kopf = Kontext.
- Wer: Stehen dort mehrere Gruppen, kann jede den ganzen Ablauf allein ausführen; im Ablauf und in den Fällen heißen sie dann „Der Akteur“.
- Daten: nur die Änderung. Woraus ein Ding besteht und was dafür gilt, steht in docs/use-cases/use-cases.md unter „Daten“.
- Nutzt: nur Klassen und Methoden, die der Analyst im Code gelesen hat.
  Der Bauer liest und benutzt genau diese, statt sie neu zu bauen.
- Wissen: ein Satz, woher das Wissen der Gruppen unter „Wer“ kommt, nach dem Whiteboard. Es ändert nichts daran, was gebaut und geprüft wird.
- Status: Blatt → Entschieden (Person) → In Arbeit (k/n) → Abnahme → fertig (Person).
- Durchsicht: „–“, bis der Prüfer das Blatt vor dem Bauen gelesen hat; dann „erledigt“. Will die Person keine: „entfällt“.
-->

„Die Person“ im Ziel ist der Mensch, für den das Konto ist. Er heißt in diesem Blatt „der neue Benutzer“ und kann jede der sechs Rollen haben. „Einladung“ heißt die E-Mail, mit der er sein erstes Passwort setzen kann; darin steht ein Schlüssel, der nur einmal gilt.

## Ablauf

1. Die Administration gibt Name, E-Mail-Adresse und genau eine der sechs Rollen an; sie darf jede vergeben, auch „Administration“.
2. Das System legt das Benutzerkonto an und hält fest, wer es wann angelegt hat. Das System setzt als Passwort einen zufälligen Wert, den niemand kennt, bis der neue Benutzer sein eigenes setzt. · mehr, weil: der Standard hält nur fest, wann; wer es war, braucht die Administration beim Überprüfen und Nachsehen (UC-52, UC-53), und es lässt sich nicht nachholen
3. Das System schickt die Einladung im selben Aufruf an die E-Mail-Adresse des neuen Benutzers und hält am Konto fest, wer ihn zuletzt wann eingeladen hat. Das System bestätigt der Administration Name, E-Mail-Adresse und Rolle, dass er sich erst anmelden kann, wenn er sein Passwort gesetzt hat, dass die Einladung an diese E-Mail-Adresse verschickt wurde, bis wann sie gilt und wie viele Zeichen sein Passwort mindestens braucht; ein Passwort oder den Schlüssel der Einladung bekommt sie nie zu sehen. · mehr, weil: der Standard kennt nur „Passwort zurücksetzen“ mit englischem Text; niemand soll ein fremdes Passwort kennen oder weitergeben, und nach einem Schaden lässt sich nicht nachholen, wer eingeladen hat
4. Der neue Benutzer setzt mit der Einladung sein erstes Passwort selbst: Er gibt seine E-Mail-Adresse, den Schlüssel der Einladung und einmal das Passwort an, ohne angemeldet zu sein. Das System lässt im Passwort alle Zeichen zu, außer dem Nullzeichen (4i); Leerzeichen zählen mit und werden nie abgeschnitten.
5. Das System bestätigt ihm, dass sein Passwort gilt, dass er noch nicht angemeldet ist und mit welcher E-Mail-Adresse er sich jetzt anmelden kann.

<!-- Das Ziel ist nach Schritt 4 erreicht. Schritt 5 bleibt, weil der neue Benutzer sonst nicht weiß, ob er hineinkommt, und sich der Use Case nicht abnehmen lässt. -->

## Andere Wege

- 1a · Wenn es das Benutzerkonto schon gibt, der neue Benutzer aber noch kein eigenes Passwort gesetzt hat, z. B. nach einer verlorenen Einladung oder als eingelesener Entwurfsverfasser, dann antwortet das System mit 200; die Administration gibt nur die E-Mail-Adresse an und erfährt Name, gespeicherte E-Mail-Adresse und Rolle des Kontos, zur neuen Einladung dasselbe wie in Schritt 3 und dazu, dass eine frühere Einladung nicht mehr gilt. Es gilt nur noch die neue Einladung, und am Konto steht, wer sie wann ausgestellt hat. Name, E-Mail-Adresse, Rolle, Passwort und wer das Konto wann angelegt hat, bleiben unverändert; es geht mit Schritt 4 weiter.

<!-- Wege, die das Ziel auch erreichen. Wird das Ziel nicht erreicht, steht es unter „Fälle“.
Die Buchstaben laufen mit „Fälle“ gemeinsam; jede Nummer kommt im Blatt nur einmal vor. Gibt es keine: „Keine.“ -->

## Fälle

- 1b · Falls ein Angemeldeter mit einer anderen Rolle als Administration ein Konto anlegen will, z. B. für sich selbst mit mehr Rechten, dann antwortet das System mit 403; er erfährt, dass er diese Aufgabe mit seiner Rolle nicht ausführen darf und nichts geändert ist. Das gilt zuerst, auch wenn Angaben fehlen oder falsch sind. · mehr, weil: im Standard darf es jeder Angemeldete, und jeder könnte sich ein Konto der Administration anlegen
- 1e · Falls es zu der E-Mail-Adresse schon ein Benutzerkonto gibt, dann antwortet das System mit 422; die Administration erfährt, dass es schon eines gibt, dass kein zweites angelegt wurde und dass sie eine neue Einladung ausstellen kann, wenn der Benutzer noch kein eigenes Passwort hat. Schreibweisen, die sich nur in Groß- und Kleinschreibung oder in Akzenten unterscheiden, gelten als dieselbe E-Mail-Adresse.
- 1j · Falls eine Angabe fehlt, keine Zeichenkette ist oder länger als 255 Zeichen ist, der Name nur aus Leerzeichen besteht, die E-Mail-Adresse nicht die Form einer E-Mail-Adresse hat oder die Rolle keine der sechs ist, dann antwortet das System mit 422; die Administration erfährt zu jeder Angabe, was daran nicht stimmt. Leerzeichen am Rand von Name und E-Mail-Adresse fallen weg; Längeres wird nie gekürzt.
- 1k · Falls jemand Angaben mitschickt, die niemand angeben darf, z. B. „angelegt von“, dann antwortet das System beim Anlegen mit 201 und auf dem Weg 1a mit 200; die Administration erfährt dasselbe wie in Schritt 3, auf dem Weg 1a dasselbe wie dort. Die Angaben fallen still weg. Wer das Konto angelegt hat, kommt beim Anlegen aus der Anmeldung und bleibt auf dem Weg 1a unverändert; dort kommt nur aus der Anmeldung, wer zuletzt eingeladen hat.
- 1l · Falls für das Konto auf dem Weg 1a schon ein eigenes Passwort gesetzt ist, dann antwortet das System mit 422; die Administration erfährt, dass es deshalb keine Einladung gibt und dass sich der Benutzer mit dieser E-Mail-Adresse und seinem Passwort anmeldet. Das geht 1s vor, auch wenn die vorige Einladung noch keine Minute alt ist. · mehr, weil: der Standard lädt auch ein Konto mit eigenem Passwort ein, und wer diese Einladung in der Hand hat, übernimmt das Konto
- 1n · Falls es auf dem Weg 1a zu der E-Mail-Adresse kein Benutzerkonto gibt, dann antwortet das System mit 422; die Administration erfährt, dass es zu dieser E-Mail-Adresse kein Benutzerkonto gibt.
- 1q · Falls ein Angemeldeter mit einer anderen Rolle auf dem Weg 1a an den Antworten ablesen will, welche Konten es gibt, dann antwortet das System mit 403; er erfährt immer dasselbe wie bei 1b, ob es zu der E-Mail-Adresse ein Konto gibt oder nicht.
- 1s · Falls die Administration für ein Konto eine neue Einladung ausstellt und die vorige noch keine Minute alt ist, auch die vom Anlegen, dann antwortet das System mit 429; sie erfährt, dass gerade keine neue Einladung verschickt wurde und dass sie nach einer Minute noch einmal eine ausstellen kann, nicht, dass die vorige angekommen ist. Das gilt nur für Konten ohne eigenes Passwort, sonst gilt 1l. · einstellbar: 60 Sekunden
- 2a · Falls zwei Aufrufe mit derselben E-Mail-Adresse zugleich kommen, z. B. durch einen Doppelklick, dann antwortet das System auf den zweiten mit 422; die Administration erfährt dort dasselbe wie bei 1e. Es gibt nur ein Konto. · mehr, weil: der Standard antwortet mit 500 und schreibt die E-Mail-Adresse in die Protokolldatei
- 2e · Falls das Speichern in der Datenbank oder das Verschicken der Einladung scheitert, dann antwortet das System mit 500; wer den Aufruf geschickt hat, erfährt nur den allgemeinen Fehler des Servers. In der technischen Protokolldatei stehen Zeitpunkt, Art und Stelle des Fehlers und, wenn jemand angemeldet ist, seine Nummer, aber weder Name noch E-Mail-Adresse, Passwort, sein Prüfwert oder der Schlüssel der Einladung. Das gilt für alle drei Endpunkte. Gemeint ist ein Scheitern, das als Ausnahme kommt. Ein Abbruch ohne Ausnahme wird nicht behandelt, solange kein eigener Event-Listener ihn auslöst. · mehr, weil: der Standard schreibt diese Angaben lesbar in die Protokolldatei
- 3b · Falls die Einladung nicht ankommt, übersehen oder für Betrug gehalten wird, dann antwortet das System beim Anlegen mit 201 und auf dem Weg 1a mit 200; die Administration erfährt, dass die Einladung an die genannte E-Mail-Adresse verschickt wurde, nicht, dass sie angekommen ist. Damit der neue Benutzer ihr traut, liest er in der Einladung, dass sie von der Administration kommt, wofür das Konto ist, bis wann sie gilt, wie viele Zeichen das Passwort mindestens braucht, mit welcher E-Mail-Adresse er sich danach anmeldet, dass sie nur für ihn persönlich ist und an wen er sich wendet, mit der E-Mail-Adresse der Administration aus UC-01. Die ganze E-Mail ist deutsch, auch Anrede und Gruß. Wo ein Satz das Ende nennt, in der Einladung und in der Bestätigung, steht es mit Tag und Uhrzeit in deutscher Zeit; in der Antwort steht es dazu als Zeitpunkt mit Zeitzone, wie beim Anmelden. · mehr, weil: es kommt oft vor, und der fertige Text ist englisch und spricht vom Zurücksetzen
- 3c · Falls die Administration die Rolle Fachstelle vergibt und danach die Fachstelle vergisst, dann antwortet das System beim Anlegen mit 201 und auf dem Weg 1a mit 200; sie erfährt zusätzlich, dass die Fachstelle noch fehlt und der neue Benutzer so lange keine Verfahren sieht. Bei den anderen fünf Rollen steht dieser Hinweis nicht da. · mehr, weil: es kommt oft vor, und die Administration will den Hinweis, weil sie den zweiten Gang vergessen kann
- 4a · Falls die Einladung nicht mehr gilt, weil sie abgelaufen, durch eine neuere ersetzt oder schon benutzt ist, dann antwortet das System mit 422; der neue Benutzer erfährt, dass er mit dieser Einladung kein Passwort setzen kann, dass sie abgelaufen, ersetzt, schon benutzt oder nicht vollständig sein kann oder die E-Mail-Adresse nicht dazu passt, dass er sich anmeldet, falls er sein Passwort schon gesetzt hat, dass er sich sonst von der Administration eine neue Einladung geben lässt und dass er ihr sofort meldet, wenn jemand anderes das Passwort gesetzt hat, mit ihrer E-Mail-Adresse aus UC-01. Welcher Grund zutrifft, erfährt er nicht. Genau zum genannten Ende gilt die Einladung noch, danach nicht mehr. Das genannte Ende darf höchstens um die Dauer eines Aufrufs vor dem tatsächlichen Ende liegen; bis zum genannten Ende gilt die Einladung immer. Eine geänderte Dauer wirkt auch auf Einladungen, die schon verschickt sind. · mehr, weil: es kommt oft vor, und die 60 Minuten des Standards sind der Administration zu kurz, weil sie Konten vor dem ersten Arbeitstag einrichtet · einstellbar: 7 Tage
- 4b · Falls das Passwort zu kurz ist, dann antwortet das System mit 422; der neue Benutzer erfährt, wie viele Zeichen es mindestens braucht und dass seine Einladung dadurch nicht verbraucht ist. Das System prüft das Passwort vor der Einladung. · mehr, weil: der Standard sagt nicht, dass die Einladung nicht verbraucht ist, und es kommt oft vor · einstellbar: 12 Zeichen
- 4c · Falls er ein kurzes, leicht zu erratendes Passwort wählt, z. B. „12345678“, das bei der Voreinstellung von zwölf Zeichen an der Länge scheitert, dann antwortet das System mit 422; der neue Benutzer erfährt dasselbe wie bei 4b. Das System prüft nur die Länge, nicht, wie leicht das Passwort zu erraten ist. Ziffern oder Sonderzeichen sind keine Pflicht, und mit bekannten gestohlenen Passwörtern wird nicht verglichen. · mehr, weil: im Standard geht „12345678“ durch, und ein Fremder könnte sich damit anmelden
- 4f · Falls jemand ohne Anmeldung Einladungen durchprobiert oder an den Antworten erkennen will, zu welcher E-Mail-Adresse es ein Konto gibt, dann antwortet das System mit 422; er erfährt dasselbe wie bei 4a, mit demselben Text, in derselben Form und frühestens nach derselben Mindestdauer, ob es zu der E-Mail-Adresse ein Konto gibt oder nicht. · mehr, weil: der Standard unterscheidet, ob das Konto fehlt oder der Schlüssel falsch ist
- 4h · Falls das Passwort, der Schlüssel der Einladung oder die E-Mail-Adresse fehlt oder keine Zeichenkette ist, dann antwortet das System mit 422; beim Passwort erfährt der neue Benutzer, dass es fehlt oder keine Zeichenkette ist, und sonst dasselbe wie bei 4b, beim Schlüssel oder bei der E-Mail-Adresse dasselbe wie bei 4a, in derselben Form. Ein Passwort nur aus Leerzeichen gilt als fehlend. Stimmt beides nicht, geht das Passwort vor. Die Einladung ist nicht verbraucht.
- 5a · Falls die Bestätigung nicht ankommt und er es mit derselben Einladung noch einmal versucht, dann antwortet das System mit 422; der neue Benutzer erfährt dasselbe wie bei 4a, auch dass er sich anmeldet, falls er sein Passwort schon gesetzt hat. Sein Passwort vom ersten Versuch gilt weiter.

<!-- Der Satz nennt den Bedarf, nicht die genaue Lösung. Verlangt er mehr als den Standard des Frameworks, steht der Grund dabei: „· mehr, weil: <Grund>“. „einstellbar“ steht immer zuletzt.
Was nur eine Oberfläche erfüllen kann (z. B. wo etwas steht oder wie es aussieht), gehört nicht ins Blatt. -->

## Bewusst nicht behandelt

- 1c · Niemand hat den Zugang genehmigt, oder der Gemeldete ist nicht der, für den er sich ausgibt · gar nicht · Das System kann es nicht erkennen; genehmigt wird außerhalb des Produkts.
- 1d · In der Anfrage fehlt, was der neue Benutzer darf, oder sie kommt zu spät · gar nicht · Es kommt oft vor, geschieht aber außerhalb des Produkts; das System erfährt davon nichts.
- 1f · Derselbe Mensch bekommt mit einer anderen E-Mail-Adresse ein zweites Konto · gar nicht · Das System kann es nicht erkennen: Eindeutig ist nur die E-Mail-Adresse.
- 1g · Die Rolle erlaubt mehr, als zur Aufgabe gehört · gar nicht · Das System kennt die Aufgabe nicht; die Bestätigung nennt die Rolle, ändern lässt sie sich mit UC-31.
- 1h · Die E-Mail-Adresse ist vertippt oder veraltet · gar nicht · Das System kann es nicht erkennen, wenn die Form stimmt; die Einladung ist dann schon beim Fremden. Die Bestätigung nennt die Adresse, die Einladung endet von selbst, berichtigen geht mit UC-32.
- 1i · Mehrere Menschen benutzen ein Konto · gar nicht · Das System kann es nicht erkennen; dass die Einladung nur für ihn persönlich ist, steht darin.
- 1m · Die neue Einladung wird für den Falschen ausgestellt, z. B. weil sich jemand am Telefon als der Benutzer ausgibt · gar nicht · Das System weiß nicht, wer angerufen hat; an Name, E-Mail-Adresse und Rolle in der Bestätigung kann die Administration es merken, die Einladung ist dann aber schon draußen.
- 1o · Der Name ist falsch geschrieben, oder zwei Benutzer heißen gleich · gar nicht · Es kommt selten vor; die E-Mail-Adresse unterscheidet beide, berichtigen geht mit UC-32.
- 1p · Ein Mensch braucht zwei Rollen · gar nicht · Es kommt selten vor; er bekommt ein zweites Konto mit einer anderen E-Mail-Adresse.
- 1r · Die alte Einladung gilt nicht mehr, und die neue geht nicht hinaus · gar nicht · Es kommt selten vor, und der Standard genügt: Es kommt 500, und die Administration stellt nach einer Minute (1s) noch einmal eine aus.
- 1t · Zwei neue Einladungen für dasselbe Konto werden zugleich ausgestellt, z. B. durch einen Doppelklick · gar nicht · Der Standard genügt: Es gilt immer nur eine Einladung, die zuletzt gespeicherte. Es können zwei E-Mails hinausgehen, oder der zweite Aufruf endet mit 500.
- 2b · Das Konto ist gespeichert, aber die Einladung geht nicht hinaus oder die Antwort kommt nicht an · gar nicht · Es kommt selten vor, und der Standard genügt: Es kommt 500, das Konto bleibt, und beim zweiten Versuch führt 1e zu 1a, nach einer Minute (1s).
- 2c · Es steht nirgends, in wessen Auftrag das Konto angelegt wurde · gar nicht · Es kommt selten vor; wer es angelegt hat, steht am Konto.
- 2d · Das Konto wird nie benutzt, und die Angaben bleiben gespeichert · gar nicht · Es kommt selten vor; im Test wird nichts gelöscht, die Löschregeln für den echten Betrieb sind offen. Sperren geht mit UC-33.
- 3a · Ein anderer setzt mit der Einladung das Passwort zuerst · gar nicht · Das System kann nicht erkennen, wer die Einladung benutzt; sie gilt nur einmal und endet, und der Text aus 4a sagt dem Richtigen, dass er es sofort melden soll. Helfen kann die Administration erst mit UC-33 und UC-34. Bedingung im Betrieb: Verschickte E-Mails landen nicht in der Protokolldatei.
- 3d · Der neue Benutzer erfährt nicht, wozu seine Angaben gespeichert werden · später · Die Pflicht trifft nach dem Fachexperten die Stadt, die sie auch außerhalb des Produkts erfüllen kann, z. B. mit einem Merkblatt; vor dem ersten echten Benutzer ist es mit dem Datenschutzbeauftragten zu klären.
- 4d · Vom Passwort zählen nur die ersten 72 Bytes (ein Umlaut braucht zwei) · später · Es kommt selten vor und ist kein Schaden; der Rest zählt still nicht. Ablehnen braucht eine kleine eigene Prüfung.
- 4e · Zwei Aufrufe mit derselben Einladung kommen zugleich · gar nicht · Es kommt selten vor, und der Standard genügt: Beide können gelingen, dann gilt das zuletzt gespeicherte Passwort.
- 4g · Er vergisst das Passwort oder vertippt sich beim Setzen · später · Dafür gibt es UC-34; einen eigenen Weg bekommt UC-02 nicht (Wahl der Person).
- 4i · Im Passwort steht ein Nullzeichen (U+0000) · gar nicht · Es kommt praktisch nicht vor, weil es sich normalerweise nicht tippen lässt, und der Standard kann es nicht speichern: Es kommt 500, und nichts wird geändert.

<!-- Was hier steht, wird nicht gebaut und nicht getestet. Die Person hat es so gewählt.
später: Es kommt mit einem neuen kleinen Workshop. gar nicht: Der Standard des Frameworks genügt.
Gibt es nichts: „Nichts.“ -->

## Regeln

Keine.

<!-- Nur Regeln des Fachs, die auch ohne die App gelten. Gibt es keine: „Keine.“ -->

## Entscheidungen

### E1 · Wie heißen die Pfade der drei Endpunkte?
**Warum sich die Frage stellt:** Bisher gibt es nur `/login`, `/user` und `/logout`; ein Muster für das Anlegen und Verwalten fehlt. Die Namen werden das Muster für alle weiteren Use Cases, z. B. für Verfahren und Fachstellen. Kein Benutzer braucht das eine oder das andere.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Standard: Der Pfad nennt das Ding, in der Mehrzahl, wenn es viele davon gibt; die Methode sagt, was geschieht. Vorschlag des Entwicklers. · S1 · Endpunkt: POST /api/users · S2 · Endpunkt: POST /api/password · S3 · Endpunkt: POST /api/invitations | Spätere Endpunkte passen ohne neue Namen dazu, z. B. `GET /api/users` für eine Liste. `/api/user` (das eigene Konto) und `/api/users` (alle Konten) sehen sich ähnlich. |

**Wahl (Person):** Vorschlag 1

### E2 · S1 · Mit welchem Statuscode antwortet das System, wenn das Konto angelegt ist?
**Warum sich die Frage stellt:** Es ist der erste Endpunkt, der ein neu angelegtes Ding zurückgibt; das Anmelden antwortet mit 200. Den Unterschied merkt nur das Programm, das die Administration benutzt. Kein Benutzer braucht mehr als den Standard. S2 und S3 geben kein neues Konto zurück und antworten bei beiden Vorschlägen mit 200.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Standard: Das Framework nimmt von selbst 201 („angelegt“), wenn ein Endpunkt ein neu gespeichertes Ding zurückgibt. Vorschlag des Entwicklers. · Fall 1k: 201 · Fall 3b: 201 · Fall 3c: 201 · S1 · Erfolg: 201 | Nichts zusätzlich. Ein Programm erkennt am Statuscode, dass etwas Neues entstanden ist. So antworten dann alle Endpunkte, die etwas anlegen; das Anmelden bleibt bei 200. |

**Wahl (Person):** Vorschlag 1: 201

### E3 · Wo steht der Satz, wenn eine Antwort Angaben und einen Satz enthält?
**Warum sich die Frage stellt:** Bisher stehen Angaben unter `data` (UC-01) und ein Satz allein unter `message` (UC-62). S1 und S3 brauchen zum ersten Mal beides: die Angaben zum Konto und den Satz, wie es weitergeht. Die Form wird das Muster für alle weiteren Use Cases. Fehler behalten ihre Form: `message`, bei Eingabefehlern dazu `errors`. Kein Benutzer braucht das eine oder das andere.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 1 | Standard: Der Satz steht neben `data`; das Framework hat dafür ein fertiges Mittel. Vorschlag des Entwicklers. · S1 · Antwort: `{"data": {"name": "…", "email": "…", "role": "Sachbearbeiter", "invitation_expires_at": "…"}, "message": "…"}` · S3 · Antwort: `{"data": {"name": "…", "email": "…", "role": "Sachbearbeiter", "invitation_expires_at": "…"}, "message": "…"}` | Ein Programm findet jeden Satz an derselben Stelle, beim Erfolg, beim Abmelden und bei Fehlern. Unter `data` stehen nur Angaben. |

**Wahl (Person):** 1: neben data

### E4 · S1 · Wie steht der Schlüssel in der E-Mail?
**Warum sich die Frage stellt:** Der fertige Weg verschickt einen Link auf eine Seite, auf der man das Passwort eingibt. Eine solche Oberfläche gibt es noch nicht, und ihre Adresse steht nirgends. Der neue Benutzer braucht nur den Schlüssel und seine E-Mail-Adresse, um S2 aufzurufen.

| Vorschlag | Was gebaut würde | Was daraus folgt |
|---|---|---|
| 2 | Der Schlüssel als eigene Zeile, ohne Link. · S1 · Schlüssel in der E-Mail: als eigene Zeile zum Kopieren, ohne Link | Keine Einstellung, und nichts führt ins Leere; bei Test und Abnahme kopiert man die Zeile in den Aufruf. Kommt eine Oberfläche, muss der Text der E-Mail geändert werden. |

**Wahl (Person):** 2: eigene Zeile

<!-- Vorschlag 1 ist der Standard des Frameworks, wenn es einen gibt. Bei den anderen steht unter „Was daraus folgt“, was zusätzlich entsteht.
Keine Entscheidungen offen → „Keine offenen Entscheidungen.“ -->

## Schritte

| Nr | Endpunkt | Was er tut | Erfolg | Fälle | Status |
|---|---|---|---|---|---|
| S1 | POST /api/users | Legt das Benutzerkonto an, verschickt die Einladung und bestätigt beides; nur für die Administration. Eingabe: `name`, `email`, `role`; die Rolle mit ihrem Namen aus „Daten“ in `docs/use-cases/use-cases.md`. Antwort: `{"data": {"name": "…", "email": "…", "role": "Sachbearbeiter", "invitation_expires_at": "…"}, "message": "…"}`. Der Satz darin nennt, was in Schritt 3 steht, bei der Rolle Fachstelle auch den Hinweis aus 3c. Schlüssel in der E-Mail: als eigene Zeile zum Kopieren, ohne Link. Was sonst in der E-Mail steht, sagt 3b. Dazu gehören: die neuen Angaben am Benutzerkonto; bei den Beispielkonten bleibt „angelegt von“ leer, „erstes Passwort gesetzt am“ ist gefüllt, und es bleiben sechs; die Rechteprüfung „nur Administration“ mit dem deutschen Text zu 403 für alle Use Cases; für Einladungen eigene Werte für Dauer und Wartezeit, getrennt vom Zurücksetzen des Passworts, damit UC-34 andere haben kann; keine Werte in Fehlermeldungen der Datenbank, für alle Endpunkte; Mailpit als dritter Dienst in `docker-compose.yml`, nur von diesem Rechner aus erreichbar, und die lokalen Einstellungen, damit E-Mails dorthin gehen: zu lesen unter http://localhost:8025. Der Absender kommt aus der vorhandenen Einstellung. Dass die Einladung wirkt, zeigt erst S2; bis S3 gebaut ist, verweist der Text aus 1e auf etwas, das es noch nicht gibt. | 201 | 1b, 1e, 1j, 1k, 2a, 2e, 3b, 3c | GRÜN |
| S2 | POST /api/password | Setzt mit einer gültigen Einladung das erste Passwort, hält den Zeitpunkt fest, verbraucht die Einladung und bestätigt es. Dieser Endpunkt ist ausdrücklich eine Ausnahme von der Anmeldepflicht. Eingabe: `email`, `token` (der Schlüssel der Einladung), `password`. Antwort: `{"message": "…"}` mit dem Satz aus Schritt 5, ohne `data`, wie beim Abmelden. Bei 4a, 4f, 4h (Schlüssel, E-Mail-Adresse) und 5a steht in der Antwort nur `message`, ohne `errors`. Es entsteht keine Anmeldung, und die Antwort enthält keinen Zugangsschlüssel. Bei 2e geht es hier nur um das Speichern, weil S2 keine E-Mail verschickt; was dann gilt, steht im Kopf unter „Bei Fehler“. | 200 | 2e, 4a, 4b, 4c, 4f, 4h, 5a | GRÜN |
| S3 | POST /api/invitations | Stellt für ein vorhandenes Konto ohne eigenes Passwort eine neue Einladung aus, macht die frühere ungültig und bestätigt es; nur für die Administration. Eingabe: `email`; von 1j gelten hier nur die Anforderungen an die E-Mail-Adresse. Antwort: `{"data": {"name": "…", "email": "…", "role": "Sachbearbeiter", "invitation_expires_at": "…"}, "message": "…"}`. Der Satz darin nennt, was in 1a steht, bei der Rolle Fachstelle auch den Hinweis aus 3c. Bei 1k, 3b und 3c gilt hier die Bestätigung aus 1a mit 200. Aus der Anmeldung kommt nur „zuletzt eingeladen von“; „angelegt von“ bleibt unverändert. Die E-Mail ist dieselbe wie in S1 (3b). Für 2e gilt dasselbe wie in S1. Bei 1l und 1n steht die Erklärung in `message` und unter `errors.email`. | 200 | 1a, 1j, 1k, 1l, 1n, 1q, 1s, 2e, 3b, 3c | GRÜN |

<!-- Ein Schritt = genau ein REST-Endpunkt. Reihenfolge: jeder Schritt baut nur auf früheren auf.
In der Spalte „Fälle“ stehen auch die Nummern aus „Andere Wege“. -->

<!-- Für die Tests:
- Genau zum tatsächlichen Ende gilt eine Einladung noch, eine Sekunde später nicht mehr (4a). Das genannte Ende darf höchstens um die Dauer eines Aufrufs davor liegen. Genau 60 Sekunden nach der vorigen Einladung geht die nächste hinaus (1s).
- 2a handelt von zwei Aufrufen zugleich. Zwei Aufrufe nacheinander zeigen es nicht: Ohne die Sperre bestünde der Test auch.
- 4f: gleicher Statuscode, gleicher Text und dieselbe Mindestdauer (die aus UC-01) mit und ohne Konto, nicht eine auf die Millisekunde gleiche Dauer.
- 2e: bei S1 und S3 mit einem Fehler der Datenbank und einem des Mailservers, bei S2 nur mit einem Fehler der Datenbank; geprüft wird, was danach in der Protokolldatei steht.
- Der Schlüssel der Einladung steht in keiner Antwort; der Test liest ihn aus der E-Mail. -->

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

- O1 · S2 · 2e · Durchsicht · Widerspruch · Blatt: 2e gilt für alle drei Endpunkte, fehlt bei S2 aber in der Spalte „Fälle“. Der Testhinweis verlangt auch einen Fehler des Mailservers, obwohl S2 keine E-Mail verschickt. Vorschlag: Bei S2 die Spalte „Fälle“ um 2e ergänzen. Den Fehler des Mailservers nur bei S1 und S3 prüfen. Bei S2 mit einem Datenbankfehler prüfen, dass bei 500 das bisherige Passwort, der Zeitpunkt des ersten Passworts und die Einladung unverändert bleiben und das Protokoll 2e erfüllt.
  **Wahl (Person):** Alle übernehmen
  **Eingearbeitet (Analyst):** Schritte, S2 „Was er tut“ und „Fälle“; Hinweise für die Tests zu 2e · wieder offen: –

- O2 · S2 · 4b, 4c · Durchsicht · kein klarer Test · Blatt: Die Mindestlänge ist einstellbar. 4c nennt „12345678“ als Beispiel für eine Ablehnung. Bei einer Mindestlänge von acht Zeichen bleibt offen, ob das System dieses Passwort wegen der Ziffernfolge trotzdem ablehnen muss. Vorschlag: In 4c festhalten, dass „12345678“ bei der Voreinstellung von zwölf Zeichen an der Länge scheitert. Eine eigene Prüfung, wie leicht das Passwort zu erraten ist, entfällt.
  **Wahl (Person):** Alle übernehmen
  **Eingearbeitet (Analyst):** Fall 4c · wieder offen: –

- O3 · S3 · 1j, 1k, 2e, 3b, 3c · Durchsicht · fehlt · Blatt: S3 verweist auf diese fünf Fälle, in der Spalte „Fälle“ fehlen sie. Damit ist unklar, welche davon beim erneuten Einladen einen eigenen Test bekommen. Vorschlag: Bei S3 alle fünf in der Spalte „Fälle“ ergänzen. Bei 1j gelten nur die Anforderungen an die E-Mail-Adresse.
  **Wahl (Person):** Alle übernehmen
  **Eingearbeitet (Analyst):** Schritte, S3 „Was er tut“ und „Fälle“ · wieder offen: –

- O4 · S3 · 1a, 1k, 3b, 3c · Durchsicht · Widerspruch · Blatt: Für 1k und 3b soll dasselbe wie in S1 gelten. Dort kann der Erfolg 201 sein, und bei 1k kommt „angelegt von“ aus der aktuellen Anmeldung. Nach 1a antwortet S3 mit 200 und lässt „angelegt von“ unverändert, auch wenn jemand anderes erneut einlädt. Vorschlag: Bei S3 gilt für 1k, 3b und 3c die Bestätigung aus 1a mit 200. Zusätzliche Angaben fallen still weg. Aus der Anmeldung kommt nur „zuletzt eingeladen von“. Für die E-Mail gilt 3b, für den Hinweis zur Fachstelle 3c.
  **Wahl (Person):** Alle übernehmen
  **Eingearbeitet (Analyst):** Fälle 1k, 3b und 3c; Schritte, S3 „Was er tut“ · wieder offen: –

- O5 · S3 · 1l, 1s · Durchsicht · kein klarer Test · Blatt: Ist das erste Passwort schon gesetzt, gilt 422. Innerhalb der Wartezeit gilt 429. Setzt der Benutzer sein Passwort sofort und fordert die Administration noch in derselben Minute eine weitere Einladung an, ist die Einladung gelöscht, „zuletzt eingeladen am“ aber noch vorhanden. Vorschlag: 1l geht vor. Die Wartezeit aus 1s gilt nur für Konten ohne eigenes Passwort.
  **Wahl (Person):** Alle übernehmen
  **Eingearbeitet (Analyst):** Fälle 1l und 1s · wieder offen: –

- O6 · S3 · 1l, 1n · Durchsicht · kein klarer Test · Blatt: Bei Eingabefehlern steht neben `message` auch `errors`. Bei 1l und 1n hat die E-Mail-Adresse die richtige Form. Ob ein bereits gesetztes Passwort oder ein fehlendes Konto als Eingabefehler zählt, bleibt offen. Vorschlag: Bei S3 für 1l und 1n die Antwortform mit `message` und der jeweiligen Erklärung unter `errors.email` festlegen.
  **Wahl (Person):** Alle übernehmen
  **Eingearbeitet (Analyst):** Schritte, S3 „Was er tut“ · wieder offen: –

- O7 · S1 · 2e · P1, P3 · Blatt: 2e verlangt 500, wenn das Speichern oder das Verschicken scheitert. Der Code behandelt ein Scheitern, das als Ausnahme kommt. Ohne Ausnahme bricht das Framework nur ab, wenn ein eigener Event-Listener es verlangt: beim Speichern ein Model-Event, beim Verschicken `MessageSending`. Im Projekt gibt es keinen. Weg 1: In 2e ergänzen: „Gemeint ist ein Scheitern, das als Ausnahme kommt. Ein Abbruch ohne Ausnahme wird nicht behandelt, solange kein eigener Event-Listener ihn auslöst.“ Der Code bleibt ohne `abort_unless`; die Prüfungen zu P1 und P3 entfallen. Weg 2: Das Blatt bleibt. Der Code prüft den Rückgabewert von `save()` und, mit einem eigenen Bauteil, ob die E-Mail verschickt wurde.
  **Wahl (Person):** Überall Weg 1
  **Eingearbeitet (Analyst):** Fall 2e · wieder offen: S1

- O8 · S1 · 2e · P2 · Blatt: Nach „Daten“ sind „zuletzt eingeladen am“ und „zuletzt eingeladen von“ leer, solange es keine Einladung gab. Der Code speichert beide zusammen mit dem Konto, in einem einzigen `save()`. Scheitert danach das Speichern der Einladung, bleiben sie gefüllt, bis die nächste Einladung sie überschreibt. Weg 1: Unter „Bei Fehler“ ergänzen: „Bei 500 können ‚zuletzt eingeladen am‘ und ‚zuletzt eingeladen von‘ schon gefüllt sein, obwohl es keine Einladung gibt; die nächste Einladung überschreibt beide.“ Dieselbe Ausnahme in `docs/use-cases/use-cases.md` unter „Daten“ beim Benutzerkonto. Der Code bleibt. Weg 2: Das Blatt bleibt. Der Code speichert beide Angaben erst nach der Einladung, mit einem zweiten `save()`.
  **Wahl (Person):** Überall Weg 1
  **Eingearbeitet (Analyst):** „Bei Fehler“ im Kopf; Benutzerkonto unter „Daten“ in `docs/use-cases/use-cases.md` · wieder offen: S1

- O9 · S1 · 3b, 4a · P4 · Blatt: Das genannte Ende ergibt sich aus „ausgestellt am“ und der Dauer, und genau zum genannten Ende gilt die Einladung noch, danach nicht mehr (4a). Der Code nimmt für Konto, E-Mail und Antwort die Uhrzeit vor dem Speichern (`now()`); die Einladung bekommt ihren Zeitpunkt kurz danach vom Framework. Das genannte Ende kann deshalb um die Dauer eines Aufrufs vor dem tatsächlichen liegen, nie danach. Weg 1: In 4a ergänzen: „Das genannte Ende darf höchstens um die Dauer eines Aufrufs vor dem tatsächlichen Ende liegen; bis zum genannten Ende gilt die Einladung immer.“ Dieselbe Ausnahme in `docs/use-cases/use-cases.md` unter „Daten“ bei der Einladung. Der Hinweis für die Tests „eine Sekunde später nicht mehr“ meint dann das tatsächliche Ende. Der Code bleibt. Weg 2: Das Blatt bleibt. Der Code liest den Zeitpunkt aus der gespeicherten Einladung; das braucht eine Abfrage mehr und ein zweites `save()`, also auch Weg 2 bei O8.
  **Wahl (Person):** Überall Weg 1
  **Eingearbeitet (Analyst):** Fall 4a; Hinweise für die Tests zu 4a; Einladung unter „Daten“ in `docs/use-cases/use-cases.md` · wieder offen: S1

- O10 · S2 · 2e, 4e · Blatt: Das Passwort, sein Zeitpunkt und das Verbrauchen der Einladung gelten zusammen oder gar nicht, auch bei 500, und von zwei Aufrufen zugleich gelingt genau einer. Der Standard (`PasswordBroker.reset`) speichert das Passwort und löscht danach die Einladung, ohne beides zu verbinden. Fällt die Datenbank genau dazwischen aus, gilt das Passwort schon, und die Einladung ist noch da; zwei Aufrufe zugleich können beide gelingen. Weg 1: Der Standard genügt, der Code kommt ohne Transaktion und ohne eigene Prüfung aus. „Bei Fehler“ nennt den Stand nach einem 500, 4e kommt unter „Bewusst nicht behandelt“, und unter „Daten“ in `docs/use-cases/use-cases.md` steht die Ausnahme beim Benutzerkonto und bei der Einladung. Weg 2: Das Blatt bleibt. Der Code braucht eine Transaktion und eine eigene Bedingung beim Speichern.
  **Wahl (Person):** Dann sollen wir einfach use case anpassen und den code einfacher geschrieben ohne transaction werden
  **Eingearbeitet (Analyst):** „Bei Fehler“ im Kopf; 4e unter „Bewusst nicht behandelt“; Schritte, S2 „Was er tut“ und „Fälle“; Hinweise für die Tests zu 2e und 4e; Benutzerkonto und Einladung unter „Daten“ in `docs/use-cases/use-cases.md` · wieder offen: S2

- O11 · S2 · P1 · Blatt: Im Passwort sind alle Zeichen erlaubt. Das Hash-Verfahren des Standards (bcrypt) lehnt das Nullzeichen (U+0000) ab; es kommt 500, und nichts wird geändert. Weg 1: Das Blatt nimmt das Nullzeichen aus, als 4i unter „Bewusst nicht behandelt“, in Schritt 4 und beim Benutzerkonto unter „Daten“ in `docs/use-cases/use-cases.md`. Der Code bleibt. Weg 2: Das Blatt bleibt. Der Code wandelt das Passwort vor dem Speichern um, auch beim Anmelden (UC-01).
  **Wahl (Person):** P1 Blatt
  **Eingearbeitet (Analyst):** Ablauf, Schritt 4; 4i unter „Bewusst nicht behandelt“; Benutzerkonto unter „Daten“ in `docs/use-cases/use-cases.md` · wieder offen: –

- O12 · S3 · 1t · Blatt: Von zwei neuen Einladungen zugleich bekommt die zweite 429. Der Standard prüft die Wartezeit und speichert danach, ohne beides zu verbinden; zwei Aufrufe zugleich können beide durchkommen. Zwei gültige Einladungen entstehen dabei nicht, weil je E-Mail-Adresse nur eine gespeichert wird, und die E-Mail-Adresse steht seit S1 auch nach einem Fehler nicht in der Protokolldatei. Weg 1: Der Standard genügt, der Code kommt ohne Sperre aus. 1t kommt unter „Bewusst nicht behandelt“. Wird die Einladung genau in dem Moment neu ausgestellt, in dem der Benutzer sein Passwort setzt, kann sie danach noch gelten; das steht als Ausnahme unter „Daten“ in `docs/use-cases/use-cases.md`. Weg 2: Das Blatt bleibt. Der Code braucht eine Sperre.
  **Wahl (Person):** Nein meinte ich einfach ohne sperre
  **Eingearbeitet (Analyst):** 1t unter „Bewusst nicht behandelt“; Schritte, S3 „Fälle“; Hinweis für die Tests zu 1t; Einladung unter „Daten“ in `docs/use-cases/use-cases.md` · wieder offen: S3

## Abnahme

**Woran es die Benutzer merken:**

- Administration · Ich lege für eine neue Sachbearbeiterin mit Name, E-Mail-Adresse und Rolle in einem Aufruf ein Konto an, sehe in der Bestätigung genau diese drei Angaben und das Ende der Einladung und bekomme nie ein Passwort zu sehen.
- Administration · Ich stelle für jemanden, der seine Einladung verloren hat, eine neue aus: Die alte geht nicht mehr, mit der neuen setzt er sein Passwort selbst, und danach meldet er sich mit der richtigen Rolle an.
- Administration · Ich versuche, für ein Konto mit eigenem Passwort eine Einladung auszustellen, bekomme keine und erfahre warum, und der Benutzer kommt mit seinem bisherigen Passwort weiter hinein.

<!-- Die Person spielt diese Sätze bei der Abnahme durch, dazu den normalen Ablauf, die anderen Wege und einige Fälle. -->

**Durchlauf (Person):** Passt alles
