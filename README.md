# Beteiligt

REST-API für die Bauaufsicht: Ein Bauantrag geht an mehrere Fachstellen gleichzeitig zur Prüfung, und
alle Beteiligten sollen sehen, welche Stellungnahme noch fehlt.

Gebaut wird das Projekt mit KI-Agenten in kleinen Schritten: Ein Agent baut genau einen Endpunkt, ein
anderer prüft ihn gegen die Anforderung, und dazwischen entscheide ich.

**Zum Einstieg: [docs/ENGINEERING.md](docs/ENGINEERING.md)** zeigt in zehn Minuten, wie der Ablauf
funktioniert, was die Prüfung gefunden hat, was nicht gut war und wo man jede Behauptung nachlesen
kann.

## Stand

In Arbeit. Der erste Use Case, „Am Produkt anmelden“, war mit drei Endpunkten gebaut und geprüft. Der
Code war mir aber zu aufwendig. Deshalb habe ich den Ablauf verbessert und den Use Case zurückgesetzt;
als Nächstes entsteht er neu. Der erste Durchlauf steht im
[Commit 9bcf785](https://github.com/mustafaalrahmawee/beteiligt/tree/9bcf785).

29 Use Cases stehen in der [Liste](docs/use-cases/use-cases.md). Behörde, Zahlen und Benutzer sind
ausgedacht.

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

Zurzeit läuft damit nur das Grundgerüst, ein Endpunkt des Produkts ist noch nicht wieder gebaut. Das
Anmelden aus dem ersten Durchlauf lässt sich im Commit 9bcf785 ausprobieren; der Befehl steht dort in
der README.

Tests:

```bash
docker compose exec api php artisan test
```
