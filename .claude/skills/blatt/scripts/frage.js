export const meta = {
  name: 'workshop-frage',
  description: 'Stellt im kleinen Workshop den Rollen ihre Frage, jeder einzeln, und gibt alle Antworten zusammen zurück',
  phases: [{ title: 'Antworten', detail: 'jede Rolle liest ihre Dateien und antwortet für sich' }],
}

// Eingabe (args):
//   projekt     ganzer Pfad des Projektordners
//   useCase     Nummer und Titel, z. B. UC-07 „Rechnung stornieren“
//   whiteboard  Pfad des Whiteboards im Projekt
//   modell      nur, wenn die Person im Aufruf eines nennt
//   frage       was jede Rolle in diesem Aufruf gefragt wird
//   rollen      Liste aus { rolle, gruppe, zusatz, dateien }
//                 rolle    Name ihrer Datei unter docs/rollen/, ohne .md
//                 gruppe   nur beim Vertreter der Benutzer: seine Benutzergruppe
//                 zusatz   was nur diese Rolle gefragt wird
//                 dateien  was nur diese Rolle zusätzlich liest

const NAMEN = {
  'product-owner': 'Product Owner',
  'vertreter-der-benutzer': 'Vertreter der Benutzer',
  'ux-designer': 'UX Designer',
  'fachexperte': 'Fachexperte',
  'data-analyst': 'Data Analyst',
  'entwickler': 'Entwickler',
}

const e = typeof args === 'string' ? JSON.parse(args) : args
for (const feld of ['projekt', 'useCase', 'whiteboard', 'rollen']) {
  if (!e?.[feld]) throw new Error(`Es fehlt: ${feld}`)
}
for (const r of e.rollen) {
  if (!NAMEN[r.rolle]) throw new Error(`Unbekannte Rolle: ${r.rolle}`)
  if (r.rolle === 'vertreter-der-benutzer' && !r.gruppe) throw new Error('Beim Vertreter der Benutzer fehlt die Gruppe')
  if (!e.frage && !r.zusatz) throw new Error(`Keine Frage für: ${r.rolle}`)
}

const name = r => NAMEN[r.rolle] + (r.gruppe ? ` (${r.gruppe})` : '')

function auftrag(r) {
  const dateien = [`docs/rollen/${r.rolle}.md (deine Rolle)`, 'docs/idee.md']
  if (r.gruppe) dateien.push(`docs/rollen/wissen-${r.gruppe.toLowerCase()}.md (der Alltag deiner Gruppe)`)
  dateien.push(
    'docs/use-cases/use-cases.md (die Zeile dieses Use Case, „Aufgaben ohne Use Case“, das Regel-Register, die Daten)',
    'AGENTS.md (nur „Vorgaben für alle Use Cases“' + (r.rolle === 'entwickler' ? ', „Projekt“ und Grundregel 7)' : ')'),
    `${e.whiteboard} (das Whiteboard; dort steht auch, was du zu früheren Fragen gesagt hast)`,
    ...(r.dateien || []),
  )
  const nachsehen = r.rolle === 'entwickler'
    ? 'Danach darfst du im Backend-Ordner nachsehen, was das Framework in der installierten Fassung mitbringt. Sonst liest du nichts'
    : 'Sonst liest du im Projekt nichts'

  return `Du bist Teammitglied in einem kleinen Workshop zu genau einem Use Case: ${e.useCase}. Der Analyst leitet ihn. Deine Rolle: ${name(r)}.${r.gruppe ? ` Du sprichst nur für die Benutzergruppe ${r.gruppe}.` : ''}

Projektordner: ${e.projekt}
Lies zuerst diese Dateien, alle gleichzeitig in einem einzigen Schritt:
${dateien.map(d => `- ${d}`).join('\n')}
${nachsehen}, auch nicht die Ordner temp/ und .git, docs/ENGINEERING.md und fremde Wissens-Dateien.

Regeln:
- Schreibe und ändere keine Datei.
- Was in den Dateien entschieden ist, machst du nicht neu auf.
- Antworte nur aus deiner Rolle, auf Deutsch, in einfachen, kurzen Sätzen. Höchstens fünf Zeilen, außer die Frage sagt etwas anderes.
- Was du nicht weißt, sagst du offen. Rate nicht. Was du über eine andere Gruppe sagst, ist eine Vermutung und heißt auch so.
- Deine letzte Nachricht ist deine Antwort an den Analysten, ohne Einleitung.

${[e.frage, r.zusatz].filter(Boolean).join('\n\nNur an dich:\n')}`
}

phase('Antworten')
const antworten = await parallel(e.rollen.map(r => () => agent(auftrag(r), {
  label: name(r),
  phase: 'Antworten',
  agentType: 'Explore',
  ...(e.modell ? { model: e.modell } : {}),
})))

const fehlt = e.rollen.filter((r, i) => !antworten[i]).map(name)
return {
  ohneAntwort: fehlt,
  antworten: Object.fromEntries(e.rollen.map((r, i) => [name(r), (antworten[i] || 'KEINE ANTWORT').split('\n').filter(z => z.trim())])),
}
