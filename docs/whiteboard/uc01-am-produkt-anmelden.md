# Whiteboard · kleiner Workshop · UC-01 · Am Produkt anmelden

- **Workshop:** beendet
- **Entstanden daraus:** docs/use-cases/uc01-am-produkt-anmelden.md

<!-- Workshop: läuft → beendet. Entstanden daraus: „–“, bis das Blatt geschrieben oder verglichen ist; dann der Pfad des Blatts. -->

Leitung: Analyst. Teammitglieder: Product Owner, je Benutzergruppe unter „Wer?“ ein Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle, Administration), UX Designer, Fachexperte, Data Analyst, Entwickler.

Nur der Analyst schreibt hier. Was hier steht, gilt erst, wenn die Person es bestätigt.

## Fragen

1. Wer will hier was erreichen, und wie läuft es ab, wenn alles gut geht?
2. Was kann bei jedem Schritt schiefgehen oder anders laufen?
3. Wie soll das System auf jedes dieser Probleme antworten?
4. Welche Regeln des Fachs gelten hier?
5. Was gibt es dafür schon, und in welche Endpunkte teilt es sich?

## Aus dem breiten Workshop

Nichts.

## Frage 1 · Wer will hier was erreichen, und wie läuft es ab, wenn alles gut geht?

Runden: 2 (die zweite zu fünf Punkten: Zugangsdaten, eigenes Konto, eine Rolle, Abmelden, Nachsehen)

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Jeder will mit seiner Arbeit beginnen; die Behörde will, dass jeder nur sieht, was ihn angeht. Ablauf für alle vier Gruppen gleich. Nimmt an: genau eine Rolle je Konto. Ende: Das Produkt erkennt den Akteur beim nächsten Aufruf wieder. Runde 2: für alle fünf Punkte. Abmelden und Nachsehen sind Wünsche, kein Muss für den ersten Nutzen; Nachsehen nur, wenn der Aufwand klein ist. Weiß nicht: ob eine Vorgabe von außen mehr als ein Passwort verlangt. |
| Vertreter der Benutzer (Bauaufsicht) | Beginnt morgens und will sehen, was fehlt. Das Produkt soll wissen, dass sie es ist und nicht „jemand vom Team“. Will Namen und Rolle erfahren und dieselbe Angabe nicht zweimal machen. Arbeitet über den Tag verteilt, oft unterbrochen. Runde 2: E-Mail-Adresse und Passwort ja, aber mit eigener Adresse, nicht der des gemeinsamen Postfachs. Eigenes Konto und eine Rolle: ja. Weiß nicht: wie lange die Anmeldung hält, ob Abmelden oder Nachsehen nötig ist (nichts dagegen), ob die Leitung ein Konto oder eine eigene Rolle braucht. |
| Vertreter der Benutzer (Entwurfsverfasser) | Meldet sich heute nur beim Online-Assistenten des Landes an; bei der Bauaufsicht ruft er an. Kommt alle paar Wochen. Das Anmelden soll kurz sein. Will erfahren, dass es geklappt hat und unter welchem Namen. Reicht selbst ein, nicht der Bauzeichner. Meldet sich ab, wenn er fertig ist (Wunsch). Runde 2: E-Mail-Adresse und Passwort, eigenes Konto, eine Rolle, Abmelden: ja. Nachsehen braucht er nicht, es stört aber nicht. Weiß nicht: wie er die Zugangsdaten bekommt, wie lange die Anmeldung hält, was andere Büros wollen. |
| Vertreter der Benutzer (Fachstelle) | Beginnt meist morgens. Möchte, dass er und seine Kollegin je ein eigenes Konto haben. Will Namen und Fachstelle erfahren. Danach sieht er alle Verfahren des Brandschutzes, auch die der Kollegin. Heute meldet er sich für Bauanträge nirgends an. Runde 2: E-Mail-Adresse und Passwort ja, aber nicht mit der Sammel-Adresse. Eigenes Konto, eine Rolle, eine Fachstelle: ja. Kein Bedarf an Nachsehen, nichts dagegen. Weiß nicht: ob Abmelden nötig ist, wie er die Zugangsdaten bekommt, was die zwei anderen Fachstellen wollen. |
| Vertreter der Benutzer (Administration) | Meldet sich etwa einmal im Monat an. Jeder hat heute ein eigenes Konto, gemeinsame gibt es nicht. E-Mail-Adresse und Passwort passen, jeder Mitarbeiter hat eine eigene Adresse. Will Namen und Rolle erfahren. In die Verfahren sieht sie heute nicht und braucht es nicht. Heute ändert jeder das erste Passwort bei der ersten Anmeldung. Runde 2: eigenes Konto und eine Rolle ja. Weiß nicht: ob das Ändern hier gelten muss, wie die vorgegebenen Konten zu ihrem Passwort kommen, welche Vorschriften für Passwörter gelten, ob Abmelden oder Nachsehen nötig ist. |
| UX Designer | Will schnell an die Arbeit und sicher sein, unter dem richtigen Namen zu handeln. Seine Rolle wählt der Benutzer nicht selbst. Er erfährt Namen, Rolle, Fachstelle und wie lange die Anmeldung gilt. Er kann jederzeit nachsehen, als wer er angemeldet ist, und sich abmelden (beides Vermutung). Runde 2: für alle fünf Punkte; Nachsehen ist weniger dringend als Abmelden. Endet die Anmeldung von selbst, muss der Akteur das vorher wissen. Weiß nicht: wie lange die Anmeldung gilt. |
| Fachexperte | Aus der Regel, wer welche Verfahren sieht, folgt: Das Produkt muss Konto, Rolle und Fachstelle kennen. Keine Vorschrift liegt vor, wie man sich an Beteiligt anmeldet; ob § 2 Abs. 2 DBauV auch hier gilt, weiß er nicht. Was die Administration von den Verfahren sieht, sagt keine Regel. Runde 2: Zu keinem der fünf Punkte liegt eine Regel vor. Für eigenes Konto (Vorschlag) und eine Rolle (abgeleitet aus der Regel zur Sicht). Zugangsdaten, Abmelden, Nachsehen: gibt das Fach nicht vor. |
| Data Analyst | Vier Dinge: Konto (Anmeldename, Passwort, Name, Rolle, bei Fachstelle die Fachstelle), Rolle, Fachstelle, Anmeldung. Ein Konto hat genau eine Rolle und kann mehrere Anmeldungen zugleich haben (abgeleitet). Runde 2: für alle fünf Punkte. Die E-Mail-Adresse gibt es dann je Konto nur einmal. Abmelden soll nur die eine Anmeldung beenden. Weiß nicht: ob Groß- und Kleinschreibung zählt, wie lange eine Anmeldung gilt. |
| Entwickler | Die Person zeigt einmal, wer sie ist, und arbeitet dann mit einem Zugangsschlüssel (Token) weiter. Gespeichert wird nur der Schlüssel zum Konto. „Zeigt ihm nur das Seine“ lässt sich hier nur vorbereiten, weil es noch keine Verfahren gibt. Abmelden würde er hier mitbauen, Aufwand klein. Runde 2: für alle fünf Punkte. Abmelden beendet nur diese eine Anmeldung. Nachsehen ist wenig Aufwand, weil es `GET /api/user` schon gibt; Rolle und Fachstelle fehlen dort. Zum Preis einer Rolle: Wer zwei braucht, braucht zwei Konten mit zwei E-Mail-Adressen. |

### Einig

- **Wer beginnt:** eine Person aus einer der vier Gruppen, über einen beliebigen Client. Der Ablauf ist für alle vier gleich.
- **Vorher:** Die Person hat ein eigenes Konto, das sie mit niemandem teilt. Es hat genau eine Rolle; ein Konto der Fachstelle gehört zu genau einer der drei Fachstellen. Sie kennt ihre Zugangsdaten: ihre eigene E-Mail-Adresse und ihr Passwort.
- **Ablauf:**
  1. Der Akteur gibt seine E-Mail-Adresse und sein Passwort an.
  2. Das System prüft, ob beides zu einem Konto gehört.
  3. Das System erkennt am Konto die Rolle und bei der Fachstelle, welche es ist. Der Akteur wählt beides nicht selbst.
  4. Das System speichert die Anmeldung und bestätigt sie. Dazu gibt es dem Akteur einen Nachweis (Bearer-Token) für die weiteren Aufrufe.
  5. Der Akteur arbeitet weiter; sein Client schickt den Nachweis bei jedem Aufruf mit. Er kann dabei nachsehen, als wer er angemeldet ist.
  6. Das System erkennt daran bei jedem Aufruf Person, Rolle und Fachstelle.
  7. Der Akteur kann sich abmelden, wenn er fertig ist.
  8. Das System beendet diese eine Anmeldung und bestätigt es.
- **Der Akteur erfährt:** dass er angemeldet ist, unter welchem Namen und welcher E-Mail-Adresse, mit welcher Rolle, bei der Fachstelle für welche, und nach welcher Zeit ohne Nutzung die Anmeldung endet; beim Abmelden, dass die Anmeldung beendet ist.
- **Nachher:** Nach Schritt 4 ist eine neue Anmeldung zu diesem Konto gespeichert, nach Schritt 8 ist sie beendet. Konto, Rolle und Fachstelle bleiben unverändert.
- **Grenze:** Hier steht nur fest, wer jemand ist. Welche Verfahren er sieht, prüft jeder Use Case, der Verfahren zeigt, zuerst UC-02.
- **Wunsch, kein Muss:** Abmelden (Schritte 7 und 8). Product Owner, Entwurfsverfasser, UX Designer, Data Analyst und Entwickler sind dafür. Nachsehen (in Schritt 5) war zuerst auch ein Wunsch; nach Frage 5 ist es nötig. Die anderen wissen es nicht oder brauchen es nicht; niemand ist dagegen.

### Widerspruch, entscheidet die Person

Keiner.

### Offen, klärt die Person

- O1.1 · Gibt es jemanden mit zwei Aufgaben, zum Beispiel Bauaufsicht und Administration, oder eine Person für zwei Fachstellen? Alle sind für genau eine Rolle je Konto; eine solche Person bräuchte dann zwei Konten mit zwei E-Mail-Adressen. Keine Rolle weiß, ob es sie gibt, auch nicht, ob die Leitung ein Konto braucht · betrifft Schritt 3
  **Wahl (Person):** A: Eine Rolle je Konto, die Leitung bekommt ein normales Konto der Bauaufsicht.

## Frage 2 · Was kann bei jedem Schritt schiefgehen oder anders laufen?

Runden: 1

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Am schwersten wiegt, dass jemand unter fremdem Konto arbeitet. Am häufigsten sind wohl Tippfehler und abgelaufene Anmeldungen (Vermutung). Nennt dazu: vergessenes Passwort, Durchprobieren, Ablesen vorhandener Konten, falsche Rolle, zweites Gerät, vergessenes Abmelden, „überall abgemeldet“. |
| Vertreter der Benutzer (Bauaufsicht) | Am wichtigsten: die Unterbrechung mitten in der Arbeit, sie kommt täglich vor. Seltener, aber schwerer: Vertretung mit fremdem Passwort und Kollegen, die gehen oder wechseln. Vermutet dazu: Adresse des Team-Postfachs aus Gewohnheit, Passwort nach dem Urlaub vergessen. Ob eine Vertretung ein fremdes Passwort benutzt, weiß sie nicht; es darf nie passieren. |
| Vertreter der Benutzer (Entwurfsverfasser) | Am wichtigsten: Nach Wochen weiß er das Passwort nicht mehr. Am meisten schadet, wenn die Anmeldung beim Einreichen endet und er glaubt, es sei angekommen. Nimmt die Zugangsdaten vom Online-Assistenten des Landes. Probiert mehrmals und ruft dann an. Vergisst das Abmelden, verliert das Telefon. Das alles ist Vermutung; aus dem Alltag weiß er nur, dass er nach Wochen nicht mehr weiß, wie ein Behördenprogramm ging, und dass er beim Anrufen oft niemanden erreicht. |
| Vertreter der Benutzer (Fachstelle) | Nimmt aus Gewohnheit die Sammel-Adresse. Prüft über mehrere Tage und merkt erst beim Absenden, dass die Anmeldung nicht mehr gilt. Die Kollegin arbeitet unter seiner Anmeldung weiter. Jemand hat die Fachstelle verlassen und kommt noch hinein: darf nie passieren. Wissen ist nur, dass alles über die Sammel-Adresse läuft und dass er über mehrere Tage prüft; der Rest ist Vermutung. |
| Vertreter der Benutzer (Administration) | Aus den Konten am Rechner: Vergessene Passwörter sind der häufigste Anlass unter zwei bis drei Anfragen am Tag. Nach fünf falschen Versuchen ist ein Konto 15 Minuten gesperrt. Sechs Konten waren im letzten Jahr noch offen, obwohl die Person gegangen war. Der Benutzer weiß nicht, woran es liegt, und ruft an. Jedes Passwort, das sie vergibt, kennt auch sie, bis es geändert ist. Passwort vergessen heute: Anruf, sie stellt fest, wer anruft, vergibt ein neues, es muss bei der nächsten Anmeldung geändert werden. Wird ein Konto gesperrt, darf niemand drinbleiben. |
| UX Designer | Am schwersten wiegen das vergessene Passwort und das Ende der Anmeldung mitten in der Arbeit. Für das vergessene Passwort sieht er keinen Use Case. Der Benutzer erfährt nur, dass es nicht ging, und sucht an der falschen Stelle. Fehlender, falscher und beendeter Nachweis sehen für ihn gleich aus. Antworten können verloren gehen. |
| Fachexperte | Verletzt würde die Regel, wer welche Verfahren sieht: bei fremdem Konto, fehlender oder falscher Rolle oder Fachstelle und veraltetem Stand. Wie lange eine Anmeldung gilt und wie ein Passwort sein muss, sagt keine Regel, die ihm vorliegt. Offen ist auch, ob „Im Produkt wird nichts gelöscht“ für Anmeldungen gilt. |
| Data Analyst | Andere Schreibweise der Adresse kommt oft vor (Vermutung). Den Zustand „gesperrt“ hat am Konto noch niemand beschrieben. Rolle oder Fachstelle darf am Konto nie fehlen. Mehrere Anmeldungen zugleich sind kein Fehler. Offen: wie lange eine Anmeldung gilt, ob eine beendete aufbewahrt wird. |
| Entwickler | Eine Begrenzung der Versuche ist nicht eingerichtet, und ein Nachweis läuft heute nie ab (gelesen). Ein neues Passwort beendet laufende Anmeldungen nicht (gelesen). Anfragen können doppelt kommen, Antworten verloren gehen. Nie lesbar in Datenbank, Protokoll oder Fehlermeldung: Passwort und Nachweis. |

### Einig

- **Schritt 1**
  - 1a · E-Mail-Adresse oder Passwort fehlt, ist leer oder hat keine gültige Form.
  - 1b · Die E-Mail-Adresse ist anders groß- oder kleingeschrieben als im Konto oder hat ein Leerzeichen am Rand.
- **Schritt 2**
  - 2a · Zu der E-Mail-Adresse gibt es kein Konto: vertippt, Adresse des gemeinsamen Postfachs, alte Adresse, Zugangsdaten des Online-Assistenten oder noch kein Konto.
  - 2b · Das Konto gibt es, aber das Passwort ist falsch.
  - 2c · Der Akteur hat sein Passwort vergessen und kommt nicht weiter.
  - 2d · E-Mail-Adresse und Passwort stimmen, aber das Konto ist gesperrt: weil die Person gegangen ist, lange fehlt oder aus Versehen.
  - 2e · Jemand probiert viele Passwörter durch.
  - 2f · Ein Fremder liest aus der Antwort ab, welche E-Mail-Adressen ein Konto haben.
  - 2g · Jemand meldet sich mit den richtigen Zugangsdaten einer anderen Person an, zum Beispiel als Vertretung.
  - 2h · Das Anmelden ist nach mehreren falschen Versuchen eine Zeit lang gesperrt, und auch das richtige Passwort hilft nicht. Diesen Fall gibt es nur, wenn eine solche Grenze gewollt ist.
- **Schritt 3**
  - 3a · Am Konto fehlt die Rolle, oder einem Konto der Fachstelle fehlt die Fachstelle.
  - 3b · Am Konto steht die falsche Rolle oder Fachstelle.
- **Schritt 4**
  - 4a · Der Akteur ist schon angemeldet und meldet sich noch einmal an: an einem zweiten Gerät, weil die Anfrage doppelt kam oder weil die Bestätigung nicht ankam.
  - 4b · Der Akteur meldet sich mit einem Passwort an, das die Administration vergeben hat und deshalb auch kennt: dem ersten oder einem neuen nach dem Vergessen.
- **Schritt 5**
  - 5a · Der Nachweis fehlt beim Aufruf.
  - 5b · Ein anderer arbeitet mit der Anmeldung des Akteurs weiter: am offenen Rechner, als Vertretung oder am verlorenen Telefon.
- **Schritt 6**
  - 6a · Der Nachweis ist erfunden oder verstümmelt und gehört zu keiner Anmeldung.
  - 6b · Der Akteur hat sich mit diesem Nachweis schon abgemeldet.
  - 6c · Die Anmeldung ist in einer Pause von selbst abgelaufen. Der Akteur glaubt, er sei noch angemeldet. Merkt er es beim Absenden, kann seine Eingabe weg sein; merkt er es nicht, hält er sie für angekommen. Diesen Fall gibt es nur, wenn eine Anmeldung abläuft.
  - 6d · Das Konto wird gesperrt, während die Anmeldung noch gilt.
  - 6e · Rolle oder Fachstelle wird geändert, während die Anmeldung noch gilt.
  - 6f · Das Passwort wird geändert, während Anmeldungen noch gelten.
- **Schritt 7**
  - 7a · Der Akteur meldet sich nicht ab, und die Anmeldung bleibt bestehen.
  - 7b · Der Akteur meldet sich ab, obwohl die Anmeldung schon beendet ist, oder schickt das Abmelden zweimal.
- **Schritt 8**
  - 8a · Der Akteur glaubt, er sei überall abgemeldet; beendet ist nur diese eine Anmeldung.
- **Für das System nicht erkennbar:** 2g, 3b und 5b. Für das System sieht dort alles richtig aus.
- **Anlass in UC-18:** Sperren (2d, 6d) und Ändern von Rolle oder Fachstelle (3b, 6e) gehören zu UC-18. Zu UC-01 gehört nur, was danach beim Anmelden und bei laufenden Anmeldungen gilt.
- **Spannung:** Je genauer der Akteur den Grund erfährt (2a, 2b, 2d), desto mehr erfährt auch ein Fremder (2f). Das klärt Frage 3.

### Widerspruch, entscheidet die Person

Keiner.

### Offen, klärt die Person

- O2.1 · In welchem Use Case wird ein Passwort geändert oder nach dem Vergessen neu vergeben? In der Liste steht es nirgends ausdrücklich; am nächsten liegt UC-18. So sehen es Product Owner, UX Designer, Data Analyst und Entwickler · betrifft 2c, 4b, 6f
  **Wahl (Person):** A: Aufteilen. Neu vergeben gehört zu UC-18; das eigene Passwort ändern wird ein neuer Use Case „Eigenes Passwort ändern“ (UC-29) für alle vier Gruppen, gebaut nach UC-18 und vor dem echten Betrieb.

## Frage 3 · Wie soll das System auf jedes dieser Probleme antworten?

Runden: 2

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Klar antworten, wo es dem Akteur hilft, und nie mehr sagen, wo es einem Fremden hilft. 2a und 2b wortgleich; 2d mit Grund, nur nach richtigem Passwort. Grenze: fünf Versuche, 15 Minuten, wie heute am Rechner, auch für unbekannte Adressen. Die Anmeldung endet von selbst, nicht mitten am Arbeitstag; Dauer wählt die Person. Passwort gleich ändern: nicht in UC-01, aber vor dem echten Betrieb. 6d, 6e, 6f sofort. Runde 2: Versuche je E-Mail-Adresse zählen; 12 Stunden, „gesperrt“ in UC-01 und Administration für alle: dafür. |
| Vertreter der Benutzer (Bauaufsicht) | 2a und 2b gleich; bei 2d den Grund, wenn das Passwort stimmt. Grenze ja, zwei, drei Tippfehler und einige Minuten Warten gehen, ein halber Tag nicht. Die Anmeldung hält mindestens einen Arbeitstag, auch über Anrufe und Pausen; am nächsten Morgen neu anmelden stört nicht. Will klar erfahren, dass eine Eingabe nicht gespeichert ist. Sperre und Rolle sofort. Runde 2: fünf Versuche, 15 Minuten, 12 Stunden: dafür. Für kurze Zeit ausgesperrt zu werden ist erträglich. Weiß nicht: ob ein vergebenes Passwort gleich zu ändern ist, welche Anlaufstelle für Entwurfsverfasser passt. |
| Vertreter der Benutzer (Entwurfsverfasser) | Am wichtigsten: klar erfahren, dass nichts angekommen ist, weil eine Frist laufen kann. Bei 2d den Grund, zumindest wenn das Passwort stimmt. Grenze ja, Minuten warten geht, ein Tag nicht. Die Anmeldung hält mindestens einen Arbeitstag; nach Wochen meldet er sich gern neu an. Will beim Anmelden erfahren, wie lange sie gilt. Sperre und Passwort sofort. Runde 2: fünf Versuche, 15 Minuten, 12 Stunden: dafür. Die Anlaufstelle muss von außen erreichbar sein, mit Telefonnummer oder E-Mail-Adresse in der Antwort; er kennt nur die Bauaufsicht. Beim Abmelden soll es nicht klingen, als müsse er sich erst wieder anmelden. |
| Vertreter der Benutzer (Fachstelle) | Bei 2d reicht dieselbe Antwort, wenn dabeisteht, an wen er sich wendet. Fünf Versuche und 15 Minuten wären erträglich. Die Anmeldung endet frühestens nach einem ganzen Arbeitstag und nicht mitten im Schreiben (bis zu einer Stunde). Einen Begehungstag muss sie nicht überdauern. Sperre, Rolle und Fachstelle sofort. Will nicht hinausfliegen, wenn er sein Passwort selbst ändert. Runde 2: fünf Versuche, 15 Minuten, 12 Stunden: dafür. Schlimm wäre nur, am letzten Tag einer Frist immer wieder ausgesperrt zu werden. Wünscht bei 2a den Hinweis auf die eigene Adresse. |
| Vertreter der Benutzer (Administration) | 2d mit Grund, nur wenn das Passwort stimmt; heute muss sie bei jedem Anruf nachsehen. Grenze ja, fünf und 15 Minuten kennen die Mitarbeiter; ob es für Entwurfsverfasser passt, weiß sie nicht. Ein vergebenes Passwort gleich ändern: dafür. Sperre unbedingt sofort, Rolle und Fachstelle auch. Runde 2: je E-Mail-Adresse zählen, fünf Versuche, 15 Minuten, 12 Stunden: dafür. Anlaufstelle für Mitarbeiter ja; für Entwurfsverfasser kann sie es nicht zusagen, weil sie nicht prüfen kann, wer anruft. Weiß nicht: ob ein neues Passwort laufende Anmeldungen beendet. |
| UX Designer | 2a, 2b und 2c gleich, mit Hinweis: eigene Adresse, Passwort für Beteiligt, an wen man sich wendet. 2d mit Grund nach richtigem Passwort. Grenze nur auf Zeit, mit Angabe der Wartezeit. Die Anmeldung endet nach einer Zeit ohne Nutzung, dann nie mitten in der Arbeit; wie lange, erfährt er beim Anmelden. Eine gemeinsame Antwort für 5a bis 6d. Passwort ändern gehört nicht in UC-01. Warnen vor dem Ende und Eingaben aufheben kann nur eine Oberfläche. Runde 2: Versuche je E-Mail-Adresse und Netzadresse zusammen zählen, sonst wird jemand ausgesperrt, der nichts falsch gemacht hat. Fünf, 15 Minuten, 12 Stunden, „gesperrt“ in UC-01: dafür. |
| Fachexperte | Aus der Regel, wer welche Verfahren sieht, folgt: kein Zugang bei 2a, 2b, 3a, 5a, 6a, 6b; bei 6e gilt sofort das Neue (Pflicht). 6d sofort schlägt er vor. Zu Grenze, Dauer, Passwort und Wortlaut liegt keine Regel vor. Ob eine Vorschrift zur IT-Sicherheit der Behörde gilt, weiß er nicht. Runde 2: Unter „Einig“ widerspricht nichts einer Regel. Bei 3a ist die abgelehnte Anmeldung strenger, als die Regel verlangt, aber erlaubt. Administration für alle: dafür, weil sie die Konten verwaltet. |
| Data Analyst | Wie Product Owner bei 2a, 2b, 2d. Fehlversuche zählen auch ohne Konto; Runde 1: je E-Mail-Adresse, Runde 2: je E-Mail-Adresse und Netzadresse zusammen, weil Aussperren so seltener wird. Die 15 Minuten beginnen mit dem fünften falschen Versuch. Die Zeit zählt ab dem letzten Aufruf. Rolle und Fachstelle werden bei jedem Aufruf am Konto gelesen. Sperre und neues Passwort beenden alle Anmeldungen. Adresse ohne Rücksicht auf Schreibweise vergleichen, Passwort genau. |
| Entwickler | 2d nach richtigem Passwort: geht, klein. Grenze: klein; Runde 1: nach E-Mail-Adresse und Netzadresse zusammen zählen, Runde 2: nur je E-Mail-Adresse, weil es besser schützt und 15 Minuten erträglich sind. Beim vorhandenen Zähler laufen die 15 Minuten ab dem ersten falschen Versuch (gelesen); ab dem fünften geht auch, mit etwas mehr Aufwand. Ablauf: feste Dauer, Ende nach einer Pause oder beides geht, klein. Passwort gleich ändern: mittel, nicht in UC-01. 6e in UC-01 baubar; 6d auch, wenn das Merkmal „gesperrt“ jetzt schon ans Konto kommt; 6f erst dort, wo das Passwort geändert wird. Statuscodes sind Vorschlag, es gibt noch kein Muster. |

### Einig

- 1a · Er erfährt, welche Angabe fehlt oder keine gültige Form hat, alle auf einmal (422); nichts.
- 1b · Er merkt nichts, die Anmeldung klappt: Groß- und Kleinschreibung und Leerzeichen am Rand zählen bei der E-Mail-Adresse nicht; neue Anmeldung wie in Schritt 4.
- 2a, 2b, 2c · Er erfährt, dass E-Mail-Adresse oder Passwort nicht stimmt, dass die eigene Adresse und das Passwort für Beteiligt gemeint sind und an wen er sich wendet, immer wortgleich (401); keine Anmeldung.
- 2d · Er erfährt, dass sein Konto gesperrt ist und an wen er sich wendet, aber nur, wenn auch das Passwort stimmt (403); sonst wie 2b; keine Anmeldung.
- 2e, 2h · Er erfährt, dass es zu viele falsche Versuche waren, wie lange er warten muss und dass bis dahin auch das richtige Passwort nicht hilft (429); nach fünf falschen Versuchen ist das Anmelden 15 Minuten gesperrt, das Konto bleibt unverändert. Es zählen nur 2a und 2b, auch bei unbekannten Adressen. Versuche während der Wartezeit zählen nicht und verlängern sie nicht. Ein richtiges Passwort setzt den Zähler auf null.
- 2f · Ein Fremder erfährt nichts: Antwort und ungefähre Antwortzeit sind bei 2a und 2b gleich, und die Grenze gilt auch für unbekannte Adressen; nichts.
- 2g, 3b, 5b · Das System merkt nichts. Name, Rolle und Fachstelle in der Bestätigung und beim Nachsehen helfen dem Akteur, es selbst zu merken; nichts.
- 3a · Er erfährt, dass sein Konto nicht vollständig eingerichtet ist und an wen er sich wendet, aber nur, wenn auch das Passwort stimmt (403); keine Anmeldung.
- 4a · Er bekommt dieselbe Bestätigung wie sonst (201); eine weitere Anmeldung entsteht, die früheren gelten weiter.
- 4b · In UC-01 merkt er nichts, die Anmeldung klappt. Das Ändern gehört in den Use Case aus O2.1 und muss vor dem echten Betrieb da sein.
- 5a, 6a, 6b, 6c, 6d · Er erfährt, dass er nicht angemeldet ist, dass der Aufruf nicht ausgeführt und nichts gespeichert wurde und dass er sich neu anmelden muss, immer gleich (401), auch wenn sein Client nicht ausdrücklich JSON verlangt; nichts.
- 6c, 7a · Eine Anmeldung endet von selbst, wenn sie 12 Stunden nicht benutzt wurde; vor dem ersten Aufruf zählt die Zeit ab dem Anmelden. Wie lange, erfährt der Akteur beim Anmelden. Jeder Aufruf mit gültigem Nachweis ändert den Zeitpunkt der letzten Nutzung.
- 6e · Er arbeitet sofort mit der neuen Rolle oder Fachstelle weiter, ohne sich neu anzumelden; nichts.
- 6f · Wird ein Passwort geändert, enden die anderen Anmeldungen dieses Kontos; vergibt es die Administration neu, enden alle. Gebaut wird das dort, wo das Passwort geändert wird (O2.1).
- 7b · Er erfährt, dass er nicht angemeldet ist, wie bei 6b (401); der Text beginnt damit, damit er nicht glaubt, das Abmelden habe nicht geklappt; nichts.
- 8a · Die Bestätigung sagt, dass nur diese eine Anmeldung beendet ist und andere weiter gelten (200); nur diese Anmeldung endet.
- 2d, 6d · Ob ein Konto gesperrt ist, steht schon ab UC-01 am Konto und wird bei jedem Anmelden und jedem Aufruf geprüft. Die vorgegebenen Konten sind nicht gesperrt. Bis UC-18 kann im Produkt niemand sperren.

### Widerspruch, entscheidet die Person

- W3.1 · Woran falsche Versuche gezählt werden: Product Owner, Vertreter der Benutzer (Administration) und Entwickler sagen: je E-Mail-Adresse. Das schützt besser vor Durchprobieren, aber ein Fremder kann jemanden aussperren, auch immer wieder. UX Designer und Data Analyst sagen: je E-Mail-Adresse und Netzadresse zusammen. Dann wird selten jemand ohne eigenen Fehler ausgesperrt, aber wer viele Netzadressen nutzt, kann länger probieren. Für die anderen Vertreter der Benutzer ist kurzes Aussperren erträglich · betrifft 2e, 2h
  **Wahl (Person):** A: Je E-Mail-Adresse.

### Offen, klärt die Person

- O3.1 · An wen wendet sich jemand, der nicht hineinkommt, und wie ist diese Stelle zu erreichen (Telefonnummer oder E-Mail-Adresse)? Für Mitarbeiter passt die Administration. Für Entwurfsverfasser kann sie es nicht zusagen, weil sie nicht prüfen kann, wer anruft. Der Text muss für alle gleich sein, weil das System bei einer unbekannten Adresse die Gruppe nicht kennt · betrifft 2a, 2b, 2c, 2d, 3a
  **Wahl (Person):** A: Beide Stellen nennen, für alle gleich: Mitarbeiter wenden sich an die Administration (administration@landratsamt.example), Entwurfsverfasser an die Bauaufsicht (bauaufsicht@landratsamt.example). Die Adressen sind Beispielwerte und stehen in der Konfiguration, nicht fest im Code.
- O3.2 · Laufen die 15 Minuten ab dem fünften falschen Versuch (Vorschlag des Data Analyst; immer volle 15 Minuten, etwas mehr Aufwand) oder ab dem ersten (so macht es der vorhandene Zähler; die Wartezeit ist dann oft kürzer)? Bei „ab dem fünften“ gehört dazu, in welcher Zeit die fünf Versuche liegen müssen: Der Entwickler schlägt vor, innerhalb von 15 Minuten; der Data Analyst, dass der Zähler nach 15 Minuten ohne falschen Versuch neu beginnt. Die anderen Rollen haben dazu nichts gesagt · betrifft 2e, 2h
  **Wahl (Person):** A: Ab dem fünften falschen Versuch, immer volle 15 Minuten. Der Zähler beginnt nach 15 Minuten ohne falschen Versuch neu.

## Frage 4 · Welche Regeln des Fachs gelten hier?

Runden: 1

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Acht Regeln: eigenes Konto, eine Rolle, Sicht je Gruppe, Sperre wirkt sofort, geänderte Rolle gilt sofort, Grenze für falsche Versuche, Ende ohne Nutzung, kein Hinweis auf vorhandene Konten. Die Zahlen sind Vorschläge. Beendete Anmeldungen nicht aufbewahren: „nichts gelöscht“ meint den Inhalt der Verfahren (seine Deutung; bestätigt die Person sie nicht, gilt der Wortlaut, und er kann mit dem Aufbewahren leben). |
| Vertreter der Benutzer (Bauaufsicht) | Eigenes Konto, auch als Vertretung. Niemand sieht ein Verfahren, ohne angemeldet zu sein. Niemand mit gesperrtem Konto kommt hinein oder bleibt drin. Ende nach 12 Stunden. Frühere Anmeldungen nachsehen braucht sie nicht; wichtig ist, wer was in einem Verfahren getan hat. |
| Vertreter der Benutzer (Entwurfsverfasser) | Sieht nur die Verfahren, die er eingereicht hat. Eigenes Konto. Niemand kann ohne gültige Anmeldung etwas einreichen oder ansehen. Ende nach 12 Stunden. Frühere Anmeldungen braucht er nicht; wichtig ist, was wann unter seinem Namen eingereicht wurde. |
| Vertreter der Benutzer (Fachstelle) | Eigenes Konto. Jedes Konto einer Fachstelle gehört zu genau einer. Niemand mit gesperrtem Konto kommt hinein oder bleibt angemeldet. Ende nach 12 Stunden. Frühere Anmeldungen braucht er nicht; wichtig ist, wer eine Stellungnahme abgegeben hat. |
| Vertreter der Benutzer (Administration) | Heute am Rechner: eigenes Konto; ein gesperrtes Konto kommt nicht mehr hinein, und beim sofortigen Sperren sieht sie selbst nach, ob jemand noch angemeldet ist (hier will sie unbedingt, dass er sofort draußen ist); nach fünf falschen Versuchen 15 Minuten Pause; ein vergebenes Passwort ist bei der nächsten Anmeldung zu ändern; mindestens zwölf Zeichen. Eine Vorschrift dazu hat sie nicht gelesen. Sie sieht nur nach, ob jemand jetzt noch angemeldet ist, nie früher. |
| UX Designer | Ein abgelehnter Aufruf speichert nichts, und der Akteur erfährt das. Jede Ablehnung sagt, was er tun kann. „Nicht angemeldet“ und „nicht berechtigt“ sind zwei verschiedene Antworten. Die Dauer erfährt er beim Anmelden. Eine Liste früherer Anmeldungen braucht niemand. |
| Fachexperte | Keine Regel aus der Idee schreibt das Anmelden im Wortlaut vor. Aus der Regel zur Sicht leitet er ab: nur angemeldet, genau eine Rolle, genau eine Fachstelle, es gilt der jetzige Stand. Eigenes Konto, Sperre, Grenze und Ende sind Vorschläge. „Nichts gelöscht“ umfasst im Wortlaut auch Anmeldungen, der zweite Satz spricht eher für das Verfahren; aufbewahren erfüllt beide Lesarten und ist der sichere Weg, bis die Person die Lesart bestätigt. Zur Administration sagt die Regel zur Sicht nichts. |
| Data Analyst | Macht die Grenzen genau: Bei genau 12 Stunden ist die Anmeldung beendet; der fünfte falsche Versuch bekommt noch die normale Antwort, der sechste wird abgewiesen; bei genau 15 Minuten geht es wieder. Eine E-Mail-Adresse gehört zu höchstens einem Konto. Ein Konto kann mehrere Anmeldungen haben. Aufbewahren: nein, kein Use Case liest beendete Anmeldungen; gilt aber der Wortlaut, dann auf Dauer, mit dem Zeitpunkt des Endes. |
| Entwickler | Ohne gültige Anmeldung kein Aufruf außer dem Anmelden; gilt mit Ende, Sperre und jetzigem Stand für alle Endpunkte. Testen kann er das in UC-01 nur an „Nachsehen“ und „Abmelden“, mindestens „Nachsehen“ braucht er. Einstellbar: Stunden, Zahl der Versuche, Minuten. Aufbewahren und löschen kosten fast gleich wenig; zuerst empfahl er aufbewahren, jetzt ist er mit „nicht aufbewahren“ einverstanden, wenn die Person die Deutung bestätigt. |

### Einig

- Ohne gültige Anmeldung wird kein Aufruf ausgeführt, außer dem Anmelden selbst. · Warum: Sonst steht nicht fest, was jemand sehen und ändern darf. · Von: für Verfahren abgeleitet aus docs/idee.md (wer welche Verfahren sieht), für alle anderen Aufrufe Vorschlag des Fachexperten; Bauaufsicht, Entwurfsverfasser, Entwickler · Kann sich ändern: nein · betrifft 5a, 6a, 6b, 7b
- Jede Person hat ein eigenes Konto und teilt es mit niemandem. · Warum: Nur dann steht fest, wer gearbeitet hat. · Von: alle Vertreter der Benutzer, Product Owner, Fachexperte, Data Analyst · Kann sich ändern: nein · betrifft Vorher, 2g, 5b. Das System kann sie nicht prüfen.
- Jedes Konto hat genau eine Rolle; mit der Rolle Fachstelle gehört es zu genau einer Fachstelle, mit jeder anderen zu keiner. · Warum: Daran hängt, welche Verfahren jemand sieht. · Von: Vorschlag von Fachexperte, Product Owner, Fachstelle, Data Analyst und Entwickler; docs/idee.md verlangt nur, dass Rolle und Fachstelle eindeutig feststehen · Kann sich ändern: nein (hängt an O1.1) · betrifft Schritt 3, 3a
- Eine E-Mail-Adresse gehört zu höchstens einem Konto; Groß- und Kleinschreibung und Leerzeichen am Rand zählen dabei nicht. · Warum: Sonst ist unklar, welches Konto gemeint ist. · Von: Data Analyst, Entwickler · Kann sich ändern: nein · betrifft 1b, Schritt 2
- Es gelten immer die Rolle und die Fachstelle, die gerade am Konto stehen. · Warum: Wer die Stelle wechselt, darf die alten Rechte nicht behalten. · Von: Fachexperte, abgeleitet aus docs/idee.md; Product Owner, Data Analyst, Entwickler · Kann sich ändern: nein · betrifft Schritt 6, 6e
- Mit einem gesperrten Konto kann niemand arbeiten, auch nicht mit einer laufenden Anmeldung. · Warum: Wer gegangen ist, darf nichts mehr sehen. · Von: Bauaufsicht, Fachstelle, Administration, Product Owner, Fachexperte (Vorschlag), Data Analyst, Entwickler · Kann sich ändern: nein · betrifft 2d, 6d
- Nach fünf falschen Versuchen hintereinander ist das Anmelden mit dieser E-Mail-Adresse 15 Minuten gesperrt. Der fünfte bekommt noch die normale Antwort, der sechste wird abgewiesen; bei genau 15 Minuten geht es wieder. · Warum: Niemand soll Passwörter durchprobieren können. · Von: Administration (heutige Praxis am Rechner), Product Owner, Fachexperte (Vorschlag), Data Analyst (Grenzen) · Kann sich ändern: ja, beide Zahlen · betrifft 2e, 2h (hängt an W3.1 und O3.2)
- Eine Anmeldung endet, wenn sie 12 Stunden nicht benutzt wurde; vor dem ersten Aufruf zählt die Zeit ab dem Anmelden; bei genau 12 Stunden ist sie beendet. · Warum: Das Abmelden wird vergessen, ein Arbeitstag mit Pausen muss aber möglich sein. · Von: Analyst (Vorschlag), getragen von Bauaufsicht, Entwurfsverfasser, Fachstelle, Administration, Product Owner, UX Designer, Data Analyst, Entwickler · Kann sich ändern: ja, die Stunden · betrifft 6c, 7a
- Wer kein richtiges Passwort angibt, erfährt nicht, ob es zu der E-Mail-Adresse ein Konto gibt. · Warum: Ein Fremder soll keine Hinweise bekommen. · Von: Product Owner, UX Designer, Entwickler · Kann sich ändern: nein · betrifft 2a, 2b, 2d, 2f, 2h, 3a
- Ein Konto kann mehrere Anmeldungen zugleich haben; Abmelden beendet nur die, mit der gerade gearbeitet wird. · Warum: Wer im Büro und unterwegs arbeitet, soll an beiden Geräten angemeldet bleiben. · Von: Entwurfsverfasser, Data Analyst · Kann sich ändern: nein · betrifft 4a, Schritt 8, 8a

### Widerspruch, entscheidet die Person

- W4.1 · Wird eine beendete Anmeldung aufbewahrt? Das hängt daran, wie „Im Produkt wird nichts gelöscht“ gemeint ist. Product Owner und Data Analyst sagen: nein, der Satz meint den Inhalt der Verfahren, und kein Use Case liest beendete Anmeldungen; der Entwickler ist einverstanden, wenn die Person diese Deutung bestätigt. Der Fachexperte sagt: aufbewahren ist der sichere Weg, weil der Wortlaut „nichts“ auch Anmeldungen umfasst; dann bleibt auf Dauer gespeichert, wer wann angemeldet war. Alle vier Vertreter der Benutzer brauchen es nicht. Wählt die Person „nicht aufbewahren“, gehört dazu: nur beim Abmelden oder auch bei Anmeldungen, die von selbst geendet haben (kleiner zusätzlicher Teil) · betrifft Schritt 8, 6b, 6c, 8a
  **Wahl (Person):** A: Alle löschen. Beim Abmelden sofort; eine von selbst beendete Anmeldung spätestens beim nächsten Anmelden mit demselben Konto. „Im Produkt wird nichts gelöscht“ meint den Inhalt der Verfahren, nicht die Anmeldungen.

### Offen, klärt die Person

- O4.1 · Reicht die Anmeldung mit E-Mail-Adresse und Passwort für das Nachreichen von Bauvorlagen über Beteiligt aus, oder verlangt § 2 Abs. 2 DBauV dort mehr, zum Beispiel ein bestimmtes Nutzerkonto? Die Idee gibt die Stelle nur für das digitale Einreichen wieder. Das betrifft vor allem UC-12 und UC-01 nur für den Entwurfsverfasser, falls das Konto nicht genügt · betrifft Schritte 1 und 2
  **Wahl (Person):** A: Reicht aus. E-Mail-Adresse und Passwort genügen auch für das Nachreichen von Bauvorlagen.
- O4.2 · Gibt es eine Vorschrift der Behörde zur IT-Sicherheit, die andere Werte verlangt als fünf Versuche, 15 Minuten und 12 Stunden? Keine Rolle kennt eine. Product Owner, Fachexperte, Administration und Data Analyst fragen danach · betrifft 2e, 2h, 6c, 7a
  **Wahl (Person):** A: Werte bleiben: fünf Versuche, 15 Minuten, 12 Stunden. Sie stehen in der Konfiguration und sind dort einstellbar.

## Frage 5 · Was gibt es dafür schon, und in welche Endpunkte teilt es sich?

Runden: 1

### Antworten

| Rolle | Antwort in kurzen Worten |
|---|---|
| Product Owner | Reihenfolge: Anmelden, Nachsehen, Abmelden. Es bleibt ein Use Case, nichts wird herausgenommen; müsste etwas weg, dann zuerst das Abmelden. Für den Anfang Testkonten, mindestens sechs: je eines für Bauaufsicht, Entwurfsverfasser und Administration und je eines pro Fachstelle; ein zweiter Entwurfsverfasser hilft ab UC-02. Weiß nicht: ob und wann echte Personen dazukommen. |
| Vertreter der Benutzer (Bauaufsicht) | Kein Aufruf fehlt. Dastehen sollen Name, Rolle und wie lange die Anmeldung gilt. Nicht: Passwort, Konten der Kollegen, eine Fachstelle bei ihr. Die E-Mail-Adresse braucht sie nicht, sie stört aber nicht. |
| Vertreter der Benutzer (Entwurfsverfasser) | Kein Aufruf fehlt; auf Nachsehen könnte er verzichten. Dastehen sollen Name, Rolle und wie lange die Anmeldung gilt, nicht das Büro, nicht seine Verfahren, kein Passwort. |
| Vertreter der Benutzer (Fachstelle) | Kein Aufruf fehlt. Beim Anmelden und beim Nachsehen dasselbe: Name, Rolle, Fachstelle und wie lange die Anmeldung gilt. Nicht: Passwort, frühere Anmeldungen, offene Beteiligungen. |
| Vertreter der Benutzer (Administration) | Kein Aufruf fehlt. Am Konto müssen stehen: Name, E-Mail-Adresse, Rolle, bei der Fachstelle welche, und ob es gesperrt ist. Namen der elf Mitarbeiter könnte sie liefern; wer welche Rolle bekommt, entscheidet die Leitung der Stelle. Entwurfsverfasser kennt sie nicht. Erstes Passwort für Mitarbeiter persönlich, für jeden ein eigenes; für den echten Betrieb reicht das erst, wenn man es ändern kann. |
| UX Designer | Kein Aufruf fehlt. Nachsehen ist aufgebaut wie Anmelden, aber ohne den Nachweis. Rolle und Fachstelle in den Wörtern der Benutzer; hat ein Konto keine Fachstelle, muss das klar zu erkennen sein. Jede Ablehnung ist gleich aufgebaut: deutscher Text, der sagt, was los ist und was man tun kann, eine feste Kennung des Falls, je Feld ein Text, die Wartezeit auch als Zahl. Die Kennung verrät nichts, was ein Fremder nicht wissen soll. |
| Fachexperte | Keine Regel verlangt einen weiteren Aufruf. Vier Rollen und drei Fachstellen sind vollständig (docs/idee.md, Abschnitt 3). |
| Data Analyst | Kein Aufruf fehlt. Zurück kommen Name, E-Mail-Adresse, Rolle, Fachstelle (sonst leer), beim Anmelden dazu Nachweis und Dauer; nie das Passwort. Falsche Versuche sind ein eigenes Ding, weil sie auch ohne Konto zählen. Mindestens sechs Konten und die drei Fachstellen vorgeben. Weiß nicht: höchste Länge von Name und E-Mail-Adresse, wie die Konten zu ihrem Passwort kommen. |
| Entwickler | Drei Endpunkte, passt in einen Use Case. Fast alles am Konto fehlt noch, der Fehler 500 statt 401 ist zu beheben. Die Datenbank wird in den Tests noch nicht geleert. Vorgaben über die Vorgabedaten; echte Passwörter gehören nicht ins Repo. Zum Bauen braucht er W3.1, O3.1, O3.2, O1.1 und W4.1. |

### Einig

**Vorhanden** (vom Entwickler gelesen, vom Analysten nachgesehen; Pfade ab `api/`)

- `routes/api.php`: nur `GET /api/user`; gibt das eigene Konto ohne Rolle und Fachstelle zurück.
- `app/Models/User.php`: Name, E-Mail-Adresse, Passwort. Es fehlen Rolle, Fachstelle, „gesperrt“ und die Anbindung an die Nachweise.
- `database/migrations/`: Konten und Nachweise sind da. Fachstellen fehlen.
- `bootstrap/app.php`: Hier ist der Fehler zu beheben, dass ohne Nachweis 500 statt 401 kommt, wenn der Client nicht ausdrücklich JSON verlangt (vom Entwickler ausprobiert).
- `config/sanctum.php`: Eine Anmeldung läuft heute nie ab.
- `database/seeders/DatabaseSeeder.php`, `database/factories/UserFactory.php`: ein Testkonto ohne Rolle. Es ist zu ergänzen oder zu ersetzen.
- `tests/Pest.php`: Das Leeren der Datenbank je Test ist noch auskommentiert.

**Endpunkte in der Reihenfolge des Bauens**

1. Anmelden · Ablauf 1 bis 4 · 1a, 1b, 2a, 2b, 2c, 2d, 2e, 2f, 2h, 3a, 4a
2. Nachsehen, als wer man angemeldet ist · Ablauf 5 und 6 · 5a, 6a, 6c, 6d, 6e, 7a. Hier entsteht die Prüfung, die danach für alle Endpunkte gilt.
3. Abmelden · Ablauf 7 und 8 · 6b, 7b, 8a, dazu dieselbe Prüfung wie bei 2

- **Für das System gleich:** 2c ist dasselbe wie 2b, 7a dasselbe wie 6c. Sie brauchen keinen eigenen Test.
- **Ohne Endpunkt:** 2g, 3b und 5b kann das System nicht erkennen. Bei 4b geschieht in UC-01 nichts Besonderes. 6f gehört in den Use Case aus O2.1.
- **Nachsehen ist nötig:** Ohne diesen Endpunkt lässt sich nicht zeigen, dass eine Anmeldung gilt, endet oder gesperrt ist.

**Was zurückkommt**

- Anmelden: Nachweis, Name, E-Mail-Adresse, Rolle, Fachstelle und nach welcher Zeit ohne Nutzung die Anmeldung endet. Den Nachweis gibt es nur dieses eine Mal.
- Nachsehen: dasselbe wie beim Anmelden, auch die Dauer, aber ohne den Nachweis. Die E-Mail-Adresse steht bei beiden, weil der Name allein nicht eindeutig ist.
- Abmelden: dass diese eine Anmeldung beendet ist und andere weiter gelten.
- Hat ein Konto keine Fachstelle, ist das klar zu erkennen. Rolle und Fachstelle stehen in den Wörtern aus docs/idee.md da.
- Nie: das Passwort, Angaben zu anderen Konten, andere laufende Anmeldungen.

**Wird im Blatt eine Entscheidung**, weil es noch kein Muster gibt und es danach für alle Use Cases gilt: Pfade und Feldnamen (Vorschlag: deutsch, zum Beispiel `/api/anmeldungen`; sonst englisch), Form der Antwort (Vorschlag: Inhalt unter `data`; sonst ohne Hülle), Form der Ablehnung (Vorschlag: Text, feste Kennung des Falls, bei falschen Eingaben ein Text je Feld, bei einer Wartezeit die Dauer auch als Zahl; sonst ohne Kennung), Sprache der Texte (Vorschlag: deutsch) und die Statuscodes aus Frage 3. Heißt das Feld `passwort` statt `password`, ist eine Ausnahme nötig, damit Leerzeichen am Rand nicht abgeschnitten werden (vom Entwickler gelesen).

### Widerspruch, entscheidet die Person

Keiner.

### Offen, klärt die Person

- O5.1 · Welche Konten sind am Anfang vorgegeben, und mit welchen Passwörtern? Product Owner und Data Analyst schlagen mindestens sechs Testkonten vor: je eines für Bauaufsicht, Entwurfsverfasser und Administration und je eines für Brandschutz, Standsicherheit und Naturschutz; ein zweiter Entwurfsverfasser hilft ab UC-02. Echte Personen erst, wenn man sein Passwort ändern kann (O2.1); deren Passwörter gehören nicht ins Repo. Zur Wahl gehört: ob die Passwörter der Testkonten im Repo stehen dürfen (der Entwickler ist dafür) und dass Testkonten im echten Betrieb nicht angelegt werden. Für die Bauaufsicht reicht in UC-01 ein Konto, später braucht sie mehrere · betrifft Vorher
  **Wahl (Person):** A: Sieben Testkonten: Bauaufsicht 1, Entwurfsverfasser 2, Administration 1, Fachstelle 3 (je eines für Brandschutz, Standsicherheit und Naturschutz), mit Adressen unter „.example“. Ihr Testpasswort darf im Repo stehen. Testkonten werden im echten Betrieb nie angelegt. Konten für echte Personen gibt es erst, wenn UC-18 und UC-29 fertig sind; ihre Passwörter stehen nie im Repo.

## Vorgemerkt

- Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle), Entwickler · UC-02, UC-05, UC-14: Die Bauaufsicht sieht alle Verfahren, die Fachstelle alle ihrer Fachstelle, auch die der Kollegin, der Entwurfsverfasser nur seine.
- Fachexperte, Vertreter der Benutzer (Administration) · UC-14: Keine Regel sagt, was die Administration von den Verfahren sieht. Sie selbst braucht es nicht.
- Vertreter der Benutzer (Administration) · UC-18: Ein Entwurfsverfasser kann sein erstes Passwort nicht persönlich bekommen wie ein Mitarbeiter.
- Vertreter der Benutzer (Administration) · UC-18: Geht jemand, sperrt sie sein Konto am Abend des letzten Arbeitstags. Muss sie sofort sperren (etwa zweimal im Jahr), sieht sie auch nach, ob er noch angemeldet ist. Bei einem Wechsel der Stelle bleiben heute manchmal alte Rechte stehen.
- Vertreter der Benutzer (Entwurfsverfasser) · UC-12: Einreichen will er selbst, nicht der Bauzeichner.
- Alle vier Vertreter der Benutzer, Product Owner, Fachexperte · UC-18: Wer gegangen ist, darf nicht mehr hineinkommen; heute bleiben Konten offen, weil niemand den Weggang meldet (im letzten Jahr sechs). Das System kann es nicht selbst merken.
- Vertreter der Benutzer (Bauaufsicht, Fachstelle, Administration) · UC-18: Für Neue und Vertretungen gibt es manchmal noch kein Konto, weil es zu spät gemeldet wurde.
- Vertreter der Benutzer (Administration) · UC-18: Sind beide aus der Administration nicht da, kann niemand ein Passwort neu vergeben (im letzten Jahr an zwei Tagen). An wen sich ein Entwurfsverfasser wendet, weiß sie nicht.
- Vertreter der Benutzer (Entwurfsverfasser) · UC-12: Endet die Anmeldung beim Einreichen, muss er sicher merken, dass die Fassung nicht angekommen ist, weil eine Frist laufen kann.
- Vertreter der Benutzer (Entwurfsverfasser) · UC-18: Eine lange Pause heißt bei Entwurfsverfassern nicht, dass jemand weg ist; manche Büros kommen nur einmal im Jahr.
- UX Designer · alle Use Cases: Wer richtig angemeldet ist, aber etwas nicht darf, hält das leicht für ein Problem mit der Anmeldung.
- Data Analyst, Entwickler · UC-18: Das Sperren muss auch alle laufenden Anmeldungen des Kontos beenden, sonst gelten sie nach dem Entsperren wieder.
- Vertreter der Benutzer (Administration) · UC-18: Die Sperre nach falschen Versuchen kann sie heute am Telefon sofort aufheben.
- Vertreter der Benutzer (Administration), Product Owner, UX Designer, Data Analyst, Entwickler · Use Case aus O2.1: Ein vergebenes Passwort ist bei der nächsten Anmeldung zu ändern. Das muss vor dem echten Betrieb da sein.
- UX Designer · Use Case aus O2.1: Ändert der Akteur sein Passwort selbst, bleibt die Anmeldung, mit der er gerade arbeitet; die anderen enden.
- Vertreter der Benutzer (Administration) · Use Case aus O2.1: Wer bei einem Entwurfsverfasser bestätigt, dass er es ist, muss vor dem Vergeben eines neuen Passworts geklärt sein.
- Vertreter der Benutzer (Administration) · Use Case aus O2.1: Heute hat jedes Passwort mindestens zwölf Zeichen. Ob das hier gelten muss, weiß sie nicht.
- Vertreter der Benutzer (Administration) · UC-18: Heute fehlt ihr, wer ein Recht wann und auf wessen Wunsch bekommen hat.
- UX Designer · alle Use Cases ab UC-02: Ein abgelehnter Aufruf speichert nichts, und der Akteur erfährt das. Jede Ablehnung sagt ihm, was er jetzt tun kann.
- Product Owner · UC-02: Die Regel, wer welche Verfahren sieht (docs/idee.md), wird ab UC-02 geprüft und dort als Regel aufgenommen.
- UX Designer · alle Use Cases ab UC-02: „Nicht angemeldet“ und „angemeldet, aber nicht berechtigt“ sind zwei verschiedene Antworten. Ob jemand erfahren darf, dass es ein fremdes Verfahren gibt, klärt UC-02.
- Vertreter der Benutzer (Bauaufsicht, Entwurfsverfasser, Fachstelle) · UC-07, UC-12 und andere: Am Verfahren muss später zu sehen sein, wer was wann getan hat.
- Data Analyst · UC-18: Wie lang Name und E-Mail-Adresse höchstens sein dürfen, hat niemand gesagt.
- Fachexperte · UC-12: Gilt § 2 Abs. 2 DBauV nicht für Beteiligt, ist offen, ob nachgereichte Bauvorlagen unterschrieben werden müssen (Art. 64 Abs. 4 Satz 1 BayBO).
