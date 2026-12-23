<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Lang;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Reine API ohne Login-Seite: ohne gültige Anmeldung 401 statt Umleitung.
        $middleware->redirectGuestsTo(fn () => null);

        // Jeder Endpunkt unter /api verlangt eine gültige Anmeldung, auch wenn an seiner Route nichts davon steht.
        $middleware->api(append: 'auth:sanctum');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Reine API ohne Oberfläche: Fehler kommen immer als JSON, auch bei einem Pfad außerhalb von /api.
        $exceptions->shouldRenderJsonWhen(fn () => true);

        // Alle Meldungen an den Benutzer sind auf Deutsch: Für jeden Statuscode in lang/de/http.php ersetzt
        // dieser Text den des Frameworks. Eigene Texte gibt ein Endpunkt deshalb als Antwort zurück, nicht über abort().
        $exceptions->respond(function (Response $response) {
            $text = "http.{$response->getStatusCode()}";

            // Lokal bleibt der Fehler des Servers technisch, solange die Fehlersuche eingeschaltet ist.
            $isTechnical = $response->getStatusCode() === 500 && app()->isLocal() && config('app.debug');

            if (! $response instanceof JsonResponse || ! Lang::has($text) || $isTechnical) {
                return $response;
            }

            return $response->setData(['message' => __($text)]);
        });
    })->create();
