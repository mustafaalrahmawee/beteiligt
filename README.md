# Beteiligt

REST-API für die Bauaufsicht: Ein Bauantrag geht an mehrere Fachstellen gleichzeitig zur Prüfung, und
alle Beteiligten sollen sehen, welche Stellungnahme noch fehlt.

Gebaut wird das Projekt mit KI-Agenten in kleinen Schritten: Ein Agent baut genau einen Endpunkt, ein
anderer prüft ihn gegen die Anforderung, und dazwischen entscheide ich.

**Zum Einstieg: [docs/ENGINEERING.md](docs/ENGINEERING.md)** zeigt in zehn Minuten, wie der Ablauf
funktioniert, was die Prüfung gefunden hat und wo man jede Behauptung nachlesen kann.

## Stand

In Arbeit. Gebaut und geprüft ist der erste Endpunkt, `POST /api/logins` (Anmelden). 29 Use Cases
stehen in der [Liste](docs/use-cases/use-cases.md). Behörde, Zahlen und Benutzer sind ausgedacht.

## Technik

PHP 8.4, Laravel 13, Sanctum, MySQL 8.4, Pest, Docker Compose. Nur Backend, keine Oberfläche.

## Starten

Nötig ist nur Docker. Im Projektordner:

```bash
cp api/.env.example api/.env
docker compose run --rm api composer install
docker compose run --rm api php artisan key:generate
docker compose up -d
docker compose exec api php artisan migrate --seed
```

Anmelden mit einem Testkonto:

```bash
curl -X POST http://localhost:8000/api/logins \
  -H 'Content-Type: application/json' -H 'Accept: application/json' \
  -d '{"email":"bauaufsicht@test.example","password":"beteiligt-test"}'
```

Tests:

```bash
docker compose exec api php artisan test
```
