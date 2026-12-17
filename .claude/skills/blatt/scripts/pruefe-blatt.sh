#!/usr/bin/env bash
# Prüft ein Blatt auf mechanische Fehler und nennt Zahlen für die Meldung.
# Aufruf: bash .claude/skills/blatt/scripts/pruefe-blatt.sh <docs/use-cases/ucNN-….md> [docs/use-cases/use-cases.md]
# Ausgabe: je Befund „Datei:Zeile: Grund“, danach Zahlen. Exit 0 = keine Befunde, 1 = Befunde, 2 = Aufruf falsch.
set -euo pipefail

blatt="${1:-}"
register="${2:-docs/use-cases/use-cases.md}"
if [ -z "$blatt" ]; then
  echo "Aufruf: pruefe-blatt.sh <Blatt> [docs/use-cases/use-cases.md]" >&2
  exit 2
fi
[ -f "$blatt" ] || { echo "Datei fehlt: $blatt" >&2; exit 2; }
[ -f "$register" ] || { echo "Datei fehlt: $register" >&2; exit 2; }

awk -v datei="$blatt" '
function trim(s) { gsub(/^[ \t]+|[ \t]+$/, "", s); return s }
function befund(z, t) { nbef++; print datei ":" z ": " t }
# Ablauf, andere Wege und Fälle: „mehr, weil“ nennt den Grund, „einstellbar“ den Wert
function zusatz_form() {
  if (T ~ /mehr, weil/ && T !~ / · mehr, weil: [^ |]/) befund(FNR, "„mehr, weil“ ohne Grund, erwartet: „· mehr, weil: <Grund>“")
  if (T ~ /einstellbar/ && T !~ / · einstellbar: [^ |]/) befund(FNR, "„einstellbar“ ohne Wert, erwartet: „· einstellbar: <Wert>“")
}

# ---------- docs/use-cases/use-cases.md: Regel-Register ----------
FNR == NR {
  if ($0 ~ /^\| *ID *\| *Regel *\|/) {
    n = split($0, c, "|")
    for (i = 1; i <= n; i++) spalte[trim(c[i])] = i
    next
  }
  if ($0 ~ /^\| *BR-[0-9][0-9][0-9] *\|/ && ("Regel" in spalte)) {
    split($0, c, "|")
    id = trim(c[spalte["ID"]])
    satz = trim(c[spalte["Regel"]])
    sub(/ *\(Tabelle unten\)$/, "", satz)
    reg[id] = satz
    if ("Kann sich ändern" in spalte) aend[id] = tolower(trim(c[spalte["Kann sich ändern"]]))
    if ("Ersetzt durch" in spalte) ers[id] = trim(c[spalte["Ersetzt durch"]])
  }
  s = $0
  while (match(s, /BR-[0-9][0-9][0-9]/)) {
    k = substr(s, RSTART + 3, 3) + 0
    if (k > maxid) maxid = k
    s = substr(s, RSTART + RLENGTH)
  }
  next
}

# ---------- Blatt ----------
{
  # HTML-Kommentare entfernen, Zeilennummern bleiben
  rest = $0; L = ""
  while (1) {
    if (imkomm) {
      p = index(rest, "-->")
      if (!p) { rest = ""; break }
      rest = substr(rest, p + 3); imkomm = 0
    }
    p = index(rest, "<!--")
    if (!p) { L = L rest; break }
    L = L substr(rest, 1, p - 1); rest = substr(rest, p + 4); imkomm = 1
  }
  T = trim(L)

  # Wahl-/Durchlauf-Feld: nächste nicht leere Zeile darf kein Inhalt sein
  if (offenesfeld && T != "") {
    if (T !~ /^(#|- |\||\*\*)/) befund(FNR, offenesfeld " ist ausgefüllt")
    offenesfeld = ""
  }

  if (T ~ /^## /) { abschnitt = trim(substr(T, 4)); aktE = "" }

  # Platzhalter und Mustertext aus der Vorlage
  s = L
  while (match(s, /<[^>]+>/)) {
    befund(FNR, "Platzhalter " substr(s, RSTART, RLENGTH))
    s = substr(s, RSTART + RLENGTH)
  }
  if (L ~ /BR-NNN|UC-NN|ucNN|S<n>/) befund(FNR, "Platzhalter-Nummer (BR-NNN, UC-NN, ucNN)")

  # Werkzeug- oder Modellnamen
  if (tolower(L) ~ /codex|claude|openai|anthropic|chatgpt|gpt-[0-9]/) befund(FNR, "nennt ein Werkzeug oder Modell")

  # Kopf-Status
  if (T ~ /^- \*\*Status:\*\*/) {
    kopf = 1
    st = trim(substr(T, length("- **Status:**") + 1))
    if (st != "Blatt") befund(FNR, "Kopf-Status ist \"" st "\", erwartet: Blatt")
  }

  # Wahl (Person) und Durchlauf (Person) leer
  if (T ~ /\*\*(Wahl|Durchlauf) \(Person\):\*\*/) {
    feld = (T ~ /Wahl/) ? "Wahl (Person)" : "Durchlauf (Person)"
    nach = T; sub(/.*\(Person\):\*\*/, "", nach)
    if (trim(nach) != "") befund(FNR, feld " ist ausgefüllt")
    else offenesfeld = feld
  }

  # Ablauf
  if (abschnitt == "Ablauf" && T ~ /^[0-9]+\. /) {
    k = T; sub(/\..*/, "", k); ablauf[++nablauf] = k + 0
    zusatz_form()
  }

  # Andere Wege und Fälle (Liste oder Tabelle); beide teilen sich die Nummern
  if ((abschnitt == "Andere Wege" || abschnitt == "Fälle") && (T ~ /^- [0-9]+[a-z]+ ·/ || T ~ /^\| *[0-9]+[a-z]+ *\|/)) {
    k = T; sub(/^[-| ]+/, "", k); match(k, /^[0-9]+[a-z]+/); nr = substr(k, 1, RLENGTH)
    if (nr in fallnr) befund(FNR, "Nummer " nr " kommt zweimal vor")
    fallnr[nr] = 1
    if (abschnitt == "Andere Wege") {
      nweg++
      if (T ~ /antwortet das System mit [45][0-9][0-9]/) befund(FNR, nr " antwortet mit einem Fehler, gehört unter „Fälle“")
    } else {
      nfall++
      sub(/[a-z].*/, "", k); mitfall[k + 0] = 1
    }
    zusatz_form()
  }

  # Bewusst nicht behandelt
  if (abschnitt == "Bewusst nicht behandelt" && T ~ /^- /) {
    nnicht++
    if (T !~ / · (später|gar nicht) · [^ ]/) befund(FNR, "erwartet: „<Nr> · <Problem> · später | gar nicht · <warum>“")
    k = substr(T, 3)
    if (match(k, /^[0-9]+[a-z]+/) && (substr(k, 1, RLENGTH) in fallnr)) befund(FNR, substr(k, 1, RLENGTH) " steht auch unter „Andere Wege“ oder „Fälle“")
  }

  # Regeln
  if (abschnitt == "Regeln" && T ~ /^- BR-/) {
    nregel++
    n = split(substr(T, 3), f, " · ")
    id = trim(f[1]); satz = trim(f[2])
    einst = (T ~ / · einstellbar · /)
    if (id !~ /^BR-[0-9][0-9][0-9]$/) {
      befund(FNR, "Regel-ID \"" id "\" hat nicht die Form BR-NNN")
    } else if (!(id in reg)) {
      befund(FNR, id " steht nicht im Register")
    } else {
      if (reg[id] != satz) befund(FNR, id " Satz weicht vom Register ab (Register: \"" reg[id] "\")")
      if ((id in ers) && ers[id] != "" && ers[id] != "–" && ers[id] != "-") befund(FNR, id " ist ersetzt durch " ers[id])
      if ((id in aend) && aend[id] == "ja" && !einst) befund(FNR, id " ist im Register „kann sich ändern: ja“, Zeile ohne „einstellbar“")
      if ((id in aend) && aend[id] == "nein" && einst) befund(FNR, id " ist im Register „kann sich ändern: nein“, Zeile mit „einstellbar“")
    }
  }

  # Schritte
  if (abschnitt == "Schritte" && T ~ /^\| *S[0-9]+ *\|/) {
    nschritt++
    n = split(T, c, "|")
    letzte = ""
    for (i = n; i >= 1; i--) if (trim(c[i]) != "") { letzte = trim(c[i]); break }
    if (letzte != "offen") befund(FNR, "Schritt-Status ist \"" letzte "\", erwartet: offen")
  }

  # Entscheidungen und Markierungen
  if (abschnitt == "Entscheidungen" && T ~ /^### E[0-9]+/) {
    aktE = T; sub(/^### /, "", aktE); sub(/[^E0-9].*/, "", aktE)
    edef[aktE] = 1; nentsch++; zeilen[aktE] = 0
  }
  istvorschlag = (abschnitt == "Entscheidungen" && aktE != "" && T ~ /^\| *[0-9]+ *\|/)
  if (istvorschlag) { zeilen[aktE]++; zahl[aktE, zeilen[aktE]] = 0; zz[aktE, zeilen[aktE]] = FNR }
  s = L
  while (match(s, /\[E[0-9]+\]/)) {
    m = substr(s, RSTART + 1, RLENGTH - 2)
    if (istvorschlag && m == aktE) zahl[aktE, zeilen[aktE]]++
    else if (istvorschlag) befund(FNR, "Vorschlag in " aktE " nennt [" m "], gehört zu einer anderen Entscheidung")
    else if (abschnitt != "Entscheidungen") { aussen[m]++; aussenz[m] = FNR }
    s = substr(s, RSTART + RLENGTH)
  }
}

END {
  if (!kopf) befund(0, "Kopf-Status fehlt")
  for (m in aussen) if (!(m in edef)) befund(aussenz[m], "Markierung [" m "] ohne Entscheidung " m)
  for (e in edef) {
    for (r = 1; r <= zeilen[e]; r++) {
      if (zahl[e, r] != aussen[e] + 0)
        befund(zz[e, r], "Vorschlag in " e " nennt " zahl[e, r] " Wert(e) [" e "], im Blatt stehen " aussen[e] + 0 " Markierung(en) [" e "]")
    }
  }

  ohne = ""
  for (i = 1; i <= nablauf; i++) if (!(ablauf[i] in mitfall)) ohne = ohne (ohne == "" ? "" : ", ") ablauf[i]
  printf "Nächste freie ID: BR-%03d\n", maxid + 1
  printf "Anzahl: andere Wege %d, Fälle %d, bewusst nicht behandelt %d, Regeln %d, Schritte %d, Entscheidungen %d\n", nweg, nfall, nnicht, nregel, nschritt, nentsch
  print "Ohne Fall: " (ohne == "" ? "–" : ohne)
  print "Befunde: " nbef + 0
  exit (nbef > 0 ? 1 : 0)
}
' "$register" "$blatt"
