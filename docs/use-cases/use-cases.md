# Beteiligt

<!-- Diese Datei hält die Use-Case-Liste, die Aufgaben ohne Use Case, das Regel-Register und die Daten.
Was die App ist und erreichen soll, die Benutzergruppen (Akteure) und die Begriffe stehen in docs/idee.md. -->

## Use Cases

<!-- Nur eine Zeile pro Use Case: Name, wer, Ziel. Details entstehen erst im Blatt.
Die Reihenfolge der Zeilen ist die vorgeschlagene Reihenfolge des Bauens. Die Nummer sagt darüber nichts und wird nie neu verwendet.
Aus: die Rollen, die die Aufgabe in einem Workshop genannt haben; „Person“, wenn die Person den Use Case selbst eingetragen hat.
Code: die wichtigsten Dateien des gebauten Use Case; daraus füllt der Analyst „Nutzt“ in späteren Blättern.
Status: 💡 Idee · 💡 später: <Grund> (gehört dazu, wird aber jetzt noch nicht gebraucht) · 📄 Blatt (setzt der Analyst; „später“ fällt dann weg) · ✅ fertig (setzt die Person nach der Abnahme) -->

| Nr | Use Case | Wer? | Ziel | Aus | Code | Status |
|---|---|---|---|---|---|---|
| UC-01 | Am Produkt anmelden | Sachbearbeiter, Teamleiter, Abteilungsleiter, Fachstellen, Entwurfsverfasser, Administration | Er kann mit seiner Rolle arbeiten. | Entwickler | S1: `api/app/Http/Controllers/AuthController.php`, `api/app/Http/Requests/LoginRequest.php`, `api/app/Http/Resources/LoginResource.php`, `api/app/Enums/Role.php`, `api/app/Models/User.php`, `api/bootstrap/app.php` (deutsche Fehlertexte), `api/lang/de/`, `api/config/auth.php`, `api/database/factories/UserFactory.php`, `api/database/seeders/DatabaseSeeder.php` · S2: `api/app/Http/Controllers/AuthController.php`, `api/app/Http/Resources/UserResource.php`, `api/routes/api.php`, `api/bootstrap/app.php` (Anmeldepflicht für alle Endpunkte), `api/lang/de/http.php`, `api/config/sanctum.php` | ✅ |
| UC-62 | Vom Produkt abmelden | Sachbearbeiter, Teamleiter, Abteilungsleiter, Fachstellen, Entwurfsverfasser, Administration | Niemand kann mit seiner Anmeldung weiterarbeiten, wenn er fertig ist. | Product Owner, Vertreter der Benutzer (Administration), UX Designer, Entwickler | S1: `api/app/Http/Controllers/AuthController.php`, `api/routes/api.php`, `api/lang/de/auth.php`, `api/config/sanctum.php` (nur der Zugangsschlüssel gilt als Anmeldung) | ✅ |
| UC-02 | Benutzerkonto einrichten | Administration | Die Person kann sich anmelden und sieht, was sie für ihre Arbeit braucht. | Product Owner, Vertreter der Benutzer (Sachbearbeiter, Administration), Data Analyst, Entwickler | S1: `api/app/Http/Controllers/UserController.php`, `api/app/Http/Requests/StoreUserRequest.php`, `api/app/Http/Resources/InvitationResource.php`, `api/app/Notifications/InvitationNotification.php`, `api/resources/views/mail/invitation.blade.php`, `api/lang/de/invitation.php`, `api/app/Providers/AppServiceProvider.php` (Rechteprüfung „nur Administration“), `api/routes/api.php`, `api/bootstrap/app.php` (Protokoll ohne Angaben aus dem Konto), `api/config/auth.php` (Einladung, Mindestlänge des Passworts), `api/config/database.php`, `api/database/migrations/0001_01_01_000000_create_users_table.php`, `docker-compose.yml` (Mailpit) · S2: `api/app/Http/Controllers/UserController.php`, `api/app/Http/Requests/SetPasswordRequest.php`, `api/lang/de/invitation.php`, `api/routes/api.php` (Ausnahme von der Anmeldepflicht) · S3: `api/app/Http/Controllers/UserController.php`, `api/app/Http/Requests/InviteUserRequest.php`, `api/lang/de/invitation.php`, `api/routes/api.php` | ✅ |
| UC-03 | Verfahren anlegen | Sachbearbeiter, Teamleiter | Der Bauantrag ist mit seiner ersten Fassung der Bauvorlagen im Produkt. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), Data Analyst, Entwickler | – | 💡 |
| UC-04 | Stand eines Verfahrens nachsehen | Sachbearbeiter, Teamleiter, Abteilungsleiter | Er findet das Verfahren sofort und kann Auskunft geben oder als Vertretung weiterarbeiten. | Vertreter der Benutzer (Sachbearbeiter, Teamleiter, Abteilungsleiter), UX Designer | – | 💡 |
| UC-05 | Bauantrag auf Vollständigkeit prüfen | Sachbearbeiter | Es steht fest, ob er beteiligen kann oder ob etwas fehlt. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), Fachexperte, Entwickler | – | 💡 |
| UC-06 | Fachstelle und ihre Prüfer pflegen | Administration | Die Bauaufsicht kann die Fachstelle beteiligen, und die Anfrage kommt bei den richtigen Menschen an. | Product Owner, Vertreter der Benutzer (Administration), Data Analyst, Entwickler | – | 💡 |
| UC-07 | Fachstellen beteiligen | Sachbearbeiter | Alle nötigen Fachstellen haben die richtige Fassung und eine Frist. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-08 | Bauvorlagen prüfen | Fachstellen | Sein Ergebnis zur aktuellen Fassung steht fest, auch nach erneuter Beteiligung zur neuen Fassung. | Vertreter der Benutzer (Fachstellen) | – | 💡 |
| UC-09 | Eigene offene Prüfungen und Fristen überblicken | Fachstellen | Er weiß ohne eigene Liste, was er bis wann in welcher Fassung prüfen muss. | Vertreter der Benutzer (Fachstellen), UX Designer, Data Analyst | – | 💡 |
| UC-10 | Stellungnahme abgeben | Fachstellen | Die Bauaufsicht hat sein Ergebnis und seine Auflagen zu genau einer Fassung. | Product Owner, Vertreter der Benutzer (Fachstellen), Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-11 | Nachbesserung anfordern | Sachbearbeiter | Der Entwurfsverfasser weiß, was er bis wann beheben oder nachreichen muss. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-12 | Fristen und Stellungnahmen überwachen | Sachbearbeiter | Er weiß ohne Tabelle, welche Stellungnahmen fehlen oder überfällig sind und welche Frist einer Nachbesserung abläuft. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-13 | Gesetzte Frist ändern | Sachbearbeiter | Die Frist im Produkt stimmt mit dem überein, was abgesprochen ist. | Vertreter der Benutzer (Sachbearbeiter, Teamleiter), UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-14 | Per Brief oder E-Mail erhaltene Stellungnahme eintragen | Sachbearbeiter | Sie fehlt nicht mehr in der Übersicht. | Vertreter der Benutzer (Sachbearbeiter), UX Designer | – | 💡 |
| UC-15 | Nachgebesserte Bauvorlagen einreichen | Entwurfsverfasser | Die neue Fassung ist angekommen, und er weiß es sicher. | Product Owner, Vertreter der Benutzer (Entwurfsverfasser), Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-16 | Außerhalb erhaltene neue Fassung eintragen | Sachbearbeiter | Eine Fassung, die per E-Mail oder Brief kam, steht als neue Fassung im Verfahren. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), UX Designer, Data Analyst, Entwickler | – | 💡 |
| UC-17 | Nachgebesserte Bauvorlagen prüfen und über erneute Beteiligung entscheiden | Sachbearbeiter | Er weiß, ob die Mängel behoben sind, und für jede Fachstelle steht fest, ob sie die neue Fassung prüft. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-18 | Stellungnahme bearbeiten | Sachbearbeiter | Die eingegangene Stellungnahme ist zur richtigen Fassung geprüft, die Auflagen sind für den Bescheid festgehalten. | Vertreter der Benutzer (Sachbearbeiter) | – | 💡 |
| UC-19 | Bauantrag fachlich prüfen | Sachbearbeiter | Es steht fest, zu welcher Fassung das Ergebnis der eigenen Prüfung der Bauaufsicht gehört. | Fachexperte | – | 💡 |
| UC-20 | Bescheid erstellen | Sachbearbeiter | Der Entwurf des Bescheids enthält nur Auflagen zur letzten Fassung. | Product Owner, Vertreter der Benutzer (Sachbearbeiter), Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-21 | Sachbearbeiter einem Team zuordnen | Administration | Der Teamleiter sieht die Sachbearbeiter und Verfahren seines Teams. | Vertreter der Benutzer (Teamleiter) | – | 💡 |
| UC-22 | Bauantrag zuweisen | Teamleiter | Jeder Bauantrag hat einen zuständigen Sachbearbeiter, keiner bleibt liegen. | Product Owner, Vertreter der Benutzer (Teamleiter), Data Analyst, Entwickler | – | 💡 |
| UC-23 | Bescheidentwurf freigeben | Teamleiter | Der Bescheid kann verschickt werden, oder der Entwurf ist mit Anmerkungen zurück beim Sachbearbeiter. | Vertreter der Benutzer (Sachbearbeiter, Teamleiter) | – | 💡 |
| UC-24 | Freigabe eines Bescheidentwurfs zurücknehmen | Teamleiter, Abteilungsleiter | Ein freigegebener Bescheid, der nicht mehr zur letzten Fassung passt, geht nicht hinaus. | Vertreter der Benutzer (Sachbearbeiter, Teamleiter), UX Designer | – | 💡 |
| UC-25 | Verfahren abschließen | Sachbearbeiter | Das Verfahren ist vollständig dokumentiert und nicht mehr offen. | Vertreter der Benutzer (Sachbearbeiter) | – | 💡 |
| UC-26 | Bearbeitungsstand des Teams überwachen | Teamleiter | Er weiß bei jedem auffälligen Verfahren, worauf es wartet und wer als Nächstes dran ist. | Product Owner, Vertreter der Benutzer (Teamleiter), Data Analyst, Entwickler | – | 💡 |
| UC-27 | Überschrittene Frist nachverfolgen | Teamleiter | Die Stellungnahme ist da, oder der Fall liegt beim Abteilungsleiter. | Product Owner, Vertreter der Benutzer (Teamleiter), Data Analyst | – | 💡 |
| UC-28 | Gesamtüberblick über alle Verfahren gewinnen | Abteilungsleiter | Er weiß, wo es hängt, bei welchem Team und welcher Fachstelle, und wer sich kümmert. | Product Owner, Vertreter der Benutzer (Abteilungsleiter), Data Analyst | – | 💡 |
| UC-29 | Eigene offene Arbeit überblicken | Sachbearbeiter | Er weiß, was heute zu tun ist. | Vertreter der Benutzer (Sachbearbeiter), UX Designer | – | 💡 |
| UC-30 | Verfahrensstand einsehen | Entwurfsverfasser, Fachstellen | Er weiß ohne Anruf, worauf das Verfahren wartet. | Product Owner, Vertreter der Benutzer (Fachstellen, Entwurfsverfasser), Data Analyst, Entwickler | – | 💡 |
| UC-31 | Rolle eines Benutzers ändern | Administration | Die Person darf genau das, was zu ihrer Aufgabe gehört. | Product Owner, Vertreter der Benutzer (Administration), Data Analyst, Entwickler | – | 💡 |
| UC-32 | Angaben zum Benutzerkonto berichtigen | Administration | Name und E-Mail-Adresse des Kontos stimmen, und die Person kommt hinein. | Vertreter der Benutzer (Administration) | – | 💡 |
| UC-33 | Zugang sperren | Administration | Die Person kommt nicht mehr hinein, und es bleibt sichtbar, was sie getan hat. | Vertreter der Benutzer (Administration), UX Designer | – | 💡 |
| UC-34 | Zugang wiederherstellen | Sachbearbeiter, Teamleiter, Abteilungsleiter, Fachstellen, Entwurfsverfasser, Administration | Er kann wieder arbeiten. | Vertreter der Benutzer (Administration), UX Designer | – | 💡 |
| UC-35 | Verfahren ohne Bescheid beenden | Sachbearbeiter | Niemand arbeitet an einem zurückgenommenen Bauantrag weiter. | UX Designer, Fachexperte | – | 💡 |
| UC-36 | Beendetes Verfahren wieder öffnen | Sachbearbeiter | Ein irrtümlich oder zu früh beendetes Verfahren läuft mit seinen Fassungen und Stellungnahmen weiter. | Product Owner, UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 |
| UC-37 | Beteiligung zurücknehmen | Sachbearbeiter | Eine irrtümlich beteiligte Fachstelle prüft nicht umsonst. | UX Designer | – | 💡 |
| UC-38 | Angaben zum Verfahren berichtigen | Sachbearbeiter | Alle sehen die richtigen Angaben. | Vertreter der Benutzer (Sachbearbeiter), UX Designer | – | 💡 |
| UC-39 | Vertretung für laufende Verfahren organisieren | Teamleiter, Sachbearbeiter | Für jedes Verfahren eines Abwesenden ist klar, wer sich kümmert. | Vertreter der Benutzer (Teamleiter), UX Designer | – | 💡 |
| UC-40 | Früheren Verlauf eines Verfahrens nachvollziehen | Abteilungsleiter, Sachbearbeiter, Teamleiter | Er weiß und kann belegen, wer wann was zu welcher Fassung entschieden hat und warum. | Vertreter der Benutzer (Sachbearbeiter, Teamleiter, Abteilungsleiter), UX Designer | – | 💡 |
| UC-41 | Fehlende Unterlagen nachfordern | Fachstellen | Die Bauaufsicht weiß, warum er nicht prüfen kann, und er kann danach weiterprüfen. | Vertreter der Benutzer (Fachstellen), UX Designer | – | 💡 |
| UC-42 | Prüfung an eine Vertretung übergeben | Fachstellen | Die Stellungnahme kommt trotz Abwesenheit. | Vertreter der Benutzer (Fachstellen), UX Designer | – | 💡 |
| UC-43 | Abgegebene Stellungnahme berichtigen | Fachstellen | Die Bauaufsicht arbeitet nicht mit einem Irrtum weiter. | Vertreter der Benutzer (Fachstellen), UX Designer | – | 💡 |
| UC-44 | Fall an den Abteilungsleiter weitergeben | Teamleiter | Der Abteilungsleiter kann den Fall entscheiden. | Vertreter der Benutzer (Teamleiter, Abteilungsleiter) | – | 💡 |
| UC-45 | Eskalation entscheiden | Abteilungsleiter | Die Entscheidung steht mit Grund in der Akte, der Teamleiter kann weitermachen. | Product Owner, Vertreter der Benutzer (Abteilungsleiter), Entwickler | – | 💡 |
| UC-46 | Strittigen Bescheid freigeben | Abteilungsleiter | Der Bescheid ist freigegeben und stützt sich auf Stellungnahmen zur letzten Fassung. | Vertreter der Benutzer (Abteilungsleiter) | – | 💡 |
| UC-47 | Rückfrage klären | Sachbearbeiter, Fachstellen | Die Frage zu einer Auflage oder zu den Bauvorlagen ist geklärt, und alle sprechen über dieselbe Fassung. | Vertreter der Benutzer (Sachbearbeiter, Fachstellen, Entwurfsverfasser) | – | 💡 später: Telefon und E-Mail reichen vorerst |
| UC-48 | Auswertung für die Behördenleitung erstellen | Abteilungsleiter | Die Behördenleitung hat verlässliche Zahlen für den Zeitraum. | Product Owner, Vertreter der Benutzer (Abteilungsleiter), Data Analyst, Entwickler | – | 💡 später: nur zum Quartal, und offen ist, welche Zahlen gebraucht werden |
| UC-49 | Eigene Vertretung regeln | Teamleiter, Abteilungsleiter | Neue Bauanträge, Freigaben und Eskalationen bleiben nicht liegen, wenn er weg ist. | Vertreter der Benutzer (Teamleiter, Abteilungsleiter) | – | 💡 später: die Vertretung kann zuerst abgesprochen werden |
| UC-50 | Um mehr Zeit für eine Prüfung bitten | Fachstellen | Er weiß, bis wann er abgeben kann, und die Bauaufsicht weiß Bescheid. | Vertreter der Benutzer (Fachstellen) | – | 💡 später: vorerst reichen ein Anruf und UC-13; offen ist, ob die Frist länger sein darf |
| UC-51 | Bescheid einsehen | Entwurfsverfasser | Er kennt alle Auflagen und weiß, zu welcher Fassung sie gehören. | Vertreter der Benutzer (Entwurfsverfasser) | – | 💡 später: offen ist, ob der Entwurfsverfasser den Bescheid im Produkt sehen soll |
| UC-52 | Berechtigungen überprüfen | Administration | Sie weiß, wer welche Rolle hat und welche Konten weg müssen, ohne eigene Liste. | Vertreter der Benutzer (Administration) | – | 💡 später: nur einmal im Jahr |
| UC-53 | Zugriffe und Änderungen nachsehen | Administration | Es ist geklärt, wer was getan hat. | Vertreter der Benutzer (Administration) | – | 💡 später: nur zwei- bis dreimal im Jahr; aufgezeichnet wird von Anfang an |
| UC-54 | Nachweise zu Standsicherheit und Brandschutz prüfen lassen | Sachbearbeiter | Geprüfte Nachweise liegen spätestens vor Baubeginn vor, vielleicht erst nach dem Bescheid. | Fachexperte | – | 💡 später: erst zum Baubeginn nötig, und wer die Prüfer genau sind, ist offen |
| UC-55 | Akten dem Archiv anbieten | Bauaufsicht (wer genau, ist offen) | Die Akten dürfen danach vernichtet werden, wenn das Archiv sie nicht übernimmt. | Product Owner, UX Designer, Fachexperte, Data Analyst, Entwickler | – | 💡 später: im Test wird nichts gelöscht, und die Regeln stehen erst vor dem produktiven Einsatz fest |
| UC-56 | Falsch zugeschickte Anfrage zurückgeben | Fachstellen | Die Bauaufsicht kann die richtige Fachstelle beteiligen. | Vertreter der Benutzer (Fachstellen) | – | 💡 später: selten; bis dahin Anruf und UC-37 |
| UC-57 | Verschickten Bescheid berichtigen | Sachbearbeiter | Ein Fehler im verschickten Bescheid ist berichtigt, und das steht im Verfahren. | Vertreter der Benutzer (Teamleiter), Data Analyst | – | 💡 später: erst klärt ein Fachexperte für öffentliches Baurecht oder das Rechtsamt, ob und wie ein verschickter Bescheid berichtigt werden darf |
| UC-58 | Anfrage in der Fachstelle einem Prüfer zuteilen | Fachstellen (Leitung der Fachstelle; ob sie einen Zugang bekommt, ist offen) | Jede Anfrage hat einen Prüfer, auch bei Überlastung oder Krankheit. | Vertreter der Benutzer (Fachstellen) | – | 💡 später: UC-42 reicht vorerst, wenn die Beteiligung an die Fachstelle geht |
| UC-59 | Dringendes Verfahren vorziehen | Teamleiter | Der Sachbearbeiter weiß, was vorgeht. | Vertreter der Benutzer (Teamleiter) | – | 💡 später: selten und mündlich möglich |
| UC-60 | Bauanträge zwischen den Teams ausgleichen | Abteilungsleiter, Teamleiter | Die Arbeit ist gleichmäßiger auf die drei Teams verteilt. | Vertreter der Benutzer (Teamleiter, Abteilungsleiter) | – | 💡 später: selten; dann als Zuweisen über die Teams hinweg (UC-22) |
| UC-61 | Heiklen Fall zur Kenntnis melden | Teamleiter | Der Abteilungsleiter weiß von dem Fall, ohne entscheiden zu müssen. | Vertreter der Benutzer (Abteilungsleiter) | – | 💡 später: es geht bis dahin mündlich |

### Der Strich

<!-- Bis zu diesem Use Case wird die Liste gebraucht, damit das Ziel aus docs/idee.md erreicht ist. Was danach steht, ist zusätzlich.
Vorschlag: vom Analysten. Strich (Person): eine Nummer oder „wie vorgeschlagen“. -->

- **Vorschlag:** nach UC-46, weil die Person gewählt hat, dass der echte Start erst beginnt, wenn alles ohne „später“ fertig ist, und UC-46 der letzte Use Case ohne „später“ ist. Nach den Rollen ist Z1 mit UC-17 erreicht und Z3 mit UC-25; für Z2 kann die Tabelle mit UC-12 und UC-13 weg, den Überblick für Teamleiter und Abteilungsleiter bringen UC-26 bis UC-28. Was danach bis UC-46 steht, ist „nötig“ oder hilft einem dieser Ziele. Z4 und Z5 zählen nicht mit, weil dort Stand und Ziel „nicht erfragt“ sind.
- **Strich (Person):** UC-28

## Aufgaben ohne Use Case

<!-- Aufgaben aus einem Workshop, aus denen kein Use Case wurde, mit dem Grund.
So geht keine Aufgabe verloren, wenn das Whiteboard neu beginnt. -->

| Aufgabe | Grund |
|---|---|
| Erstes Administrator-Konto und feste Rollen bereitstellen | niemand beginnt es |
| Entwurfsverfasser gesammelt aufnehmen | nein: keine Aufgabe im Produkt; die Liste der Entwurfsverfasser wird bei der Einrichtung einmal eingelesen, danach reicht UC-02 (Wahl der Person) |
| Fachstellen bei Nachtrag oder Verlängerung beteiligen | nein: Das Produkt endet mit dem Bescheid; Nachtrag und Verlängerung gehören nicht dazu (Wahl der Person) |
| Bescheid an den Bauherrn bringen | nein: geschieht außerhalb des Produkts; der Sachbearbeiter gibt den Bescheid als Dokument aus (UC-20), verschickt ihn selbst und hält den Tag des Versands beim Abschließen fest (UC-25) (Wahl der Person) |
| Laufende Verfahren aus der heutigen Tabelle übernehmen | nein: keine Übernahme; die laufenden Verfahren laufen in der Tabelle aus (Wahl der Person) |
| Zahlen für den Abteilungsleiter zusammenstellen | nein: Der Abteilungsleiter sieht die Zahlen bei UC-28 selbst |
| Festlegen, wer welche Informationen sehen darf | nein: eine einmalige Festlegung vor dem Start, keine Aufgabe im Produkt |
| Frühere Stellungnahme heraussuchen | keine eigene Aufgabe: im selben Verfahren Teil von UC-08; über Verfahren hinweg suchen später |
| Widerspruch zwischen Auflagen verschiedener Fachstellen klären | nein: ein Gespräch; das Ergebnis kommt über UC-43 ins Produkt |
| Unterschied zur früheren Fassung erkennen | keine eigene Aufgabe: geht in UC-08 auf, beim Sachbearbeiter in UC-17 |
| Um mehr Zeit für eine Nachbesserung bitten | nein: ein Anruf genügt; die neue Frist trägt der Sachbearbeiter ein (UC-13) |
| Falsch eingereichte Fassung ersetzen | keine eigene Aufgabe: geht in UC-15 auf |
| Fristüberschreitung an den Teamleiter melden | nein: Der Teamleiter sieht die Überschreitung bei UC-26 und UC-27 selbst |
| Falsches Verfahren mitteilen | keine eigene Aufgabe: geht in UC-05 auf |
| Abweichung von einer Stellungnahme mit der Fachstelle besprechen | nein: ein Gespräch; Abweichung und Grund werden bei UC-18 oder UC-20 festgehalten |
| Passwort ändern | keine eigene Aufgabe: geht in UC-34 auf; jeder kann von Anfang an selbst ein neues Passwort setzen |
| Neuen Bauantrag einem Team zuteilen | keine eigene Aufgabe: Wer zuweist (UC-22), bestimmt damit das Team; niemand trägt es eigens ein (Wahl der Person) |
| Einladungen für die eingelesenen Entwurfsverfasser gesammelt verschicken | nein: Das Einlesen gehört zur Einrichtung, nicht zu UC-02; die Administration stellt die Einladungen einzeln aus (UC-02, 1a) (Wahl der Person) |

## Regel-Register

<!-- Jede Regel steht genau einmal hier. Blätter übernehmen ID und Satz wortgleich.
Eine Regel wird nie geändert, nur ersetzt: neue ID, bei der alten „Ersetzt durch“.
Tabellen (Bereiche, Entscheidungstabellen): in der Zeile „(Tabelle unten)“,
die Tabelle selbst nach dem Register unter einer Überschrift „### BR-NNN · <Kurzname>“. -->

| ID | Regel | Warum | Herkunft | Kann sich ändern | Ersetzt durch |
|---|---|---|---|---|---|

## Daten

<!-- Jedes Ding, mit dem das Produkt arbeitet, steht genau einmal hier: woraus es besteht und was dafür gilt.
In den Wörtern des Fachs, ohne Technik (keine Tabellennamen, keine Datentypen).
Was dafür gilt: was Pflicht ist, was nur einmal vorkommen darf, wie viele es höchstens gibt, welche Werte erlaubt sind.
Aus: die Use Cases, die das Ding angelegt oder um eine Angabe ergänzt haben. Blätter nennen nur, was sie neu dazubringen oder ändern.
Beispiel: | Rechnung | Nummer, Datum, Betrag, Kunde | Nummer nur einmal vergeben; genau ein Kunde; Betrag ist Pflicht | UC-03, UC-07 | -->

| Ding | Woraus es besteht | Was dafür gilt | Aus |
|---|---|---|---|
| Benutzerkonto | Name, E-Mail-Adresse, Passwort, Rolle, angelegt am, angelegt von, erstes Passwort gesetzt am, zuletzt eingeladen am, zuletzt eingeladen von | alle vier Angaben sind Pflicht; jede E-Mail-Adresse gibt es nur einmal, Groß- und Kleinschreibung und Akzente („é“ statt „e“) zählen dabei nicht; gehört genau einer Person; genau eine Rolle; das Passwort wird nie angezeigt; Name und E-Mail-Adresse haben höchstens 255 Zeichen, Leerzeichen am Rand fallen weg; der Name ist eine einzige Angabe, alle Zeichen sind erlaubt, nur Leerzeichen gilt als leer, und derselbe Name darf mehrmals vorkommen; im Passwort sind alle Zeichen erlaubt, außer dem Nullzeichen (Wahl der Person), Leerzeichen zählen mit, auch am Rand, nur Leerzeichen gilt als fehlend; ein selbst gesetztes Passwort braucht die eingestellte Mindestlänge; bis dahin steht dort ein zufälliger Wert, den niemand kennt; „alle vier“ meint Name, E-Mail-Adresse, Passwort und Rolle; die Angaben ab „angelegt am“ setzt nur das System; „angelegt am“ und „angelegt von“ sind unveränderlich, „angelegt von“ ist genau ein Benutzerkonto der Administration, leer heißt „bei der Einrichtung“, z. B. bei Beispielkonten und eingelesenen Konten; „erstes Passwort gesetzt am“ ist ein genauer Zeitpunkt, leer, solange der Benutzer kein eigenes Passwort gesetzt hat, danach unveränderlich; Ausnahme (Wahl der Person): Setzt er es mit derselben Einladung noch einmal, nach einem Fehler des Servers oder bei zwei Aufrufen zugleich, gilt der letzte Zeitpunkt; „zuletzt eingeladen am“ und „zuletzt eingeladen von“ (genau ein Benutzerkonto der Administration) sind leer, solange es keine Einladung gab, die nächste Einladung überschreibt beide; Ausnahme (Wahl der Person): Nach einem Fehler des Servers können beide schon gefüllt sein, obwohl es keine Einladung gibt | UC-01, UC-02 |
| Rolle | ihr Name | genau eine von sechs: Sachbearbeiter, Teamleiter, Abteilungsleiter, Fachstelle, Entwurfsverfasser, Administration; die sechs stehen fest | UC-01 |
| Anmeldung | Benutzerkonto, Beginn, Ende | alle drei Angaben sind Pflicht; genau ein Benutzerkonto, ein Benutzerkonto hat keine bis viele Anmeldungen, auch mehrere zugleich; Beginn und Ende sind genaue Zeitpunkte; das Ende wird beim Anmelden gesetzt und nie verlängert, ein anderer Use Case darf es vorziehen; eine geänderte Dauer gilt nur für neue Anmeldungen; wann sie zuletzt benutzt wurde, wird nicht gespeichert; sie bleibt gespeichert; beim Abmelden wird das Ende auf diesen Zeitpunkt vorgezogen; es liegt nie vor dem Beginn, darf ihm aber gleich sein; Ausnahme von „nie verlängert“: beim Abmelden darf es höchstens um die Dauer eines Aufrufs nach hinten rücken; ob sich jemand selbst abgemeldet hat, bekommt keine eigene Angabe, und das Produkt zeigt es nirgends | UC-01, UC-62 |
| Einladung | Benutzerkonto, ausgestellt am, gültig bis | alle drei Angaben sind Pflicht; genau ein Benutzerkonto, und je Benutzerkonto gilt höchstens eine; es gibt sie nur, solange „erstes Passwort gesetzt am“ leer ist; sie gilt nur einmal; Ausnahme von beidem (Wahl der Person): Nach einem Fehler des Servers kann sie noch da sein und bis zu ihrem Ende gelten, obwohl das Passwort schon gesetzt ist, ebenso wenn sie genau beim Setzen des Passworts neu ausgestellt wird, und bei zwei Aufrufen zugleich können beide gelingen; „gültig bis“ ergibt sich aus „ausgestellt am“ und der eingestellten Dauer, eine geänderte Dauer wirkt auch auf laufende Einladungen; Ausnahme (Wahl der Person): Das genannte Ende darf höchstens um die Dauer eines Aufrufs vor dem tatsächlichen Ende liegen, bis zum genannten Ende gilt die Einladung immer; ihr Schlüssel ist nur für den eingeladenen Benutzer bestimmt und wird sonst nie angezeigt; Ausnahme vom Löschverbot (Wahl der Person): Sie wird gelöscht, sobald das erste Passwort gesetzt ist oder eine neue ausgestellt wird | UC-02 |
