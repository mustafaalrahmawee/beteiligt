<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Jeder Endpunkt hier verlangt eine gültige Anmeldung (bootstrap/app.php). Eine Ausnahme steht ausdrücklich an der Route.
Route::post('/login', [AuthController::class, 'login'])->withoutMiddleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user']);
Route::post('/logout', [AuthController::class, 'logout']);

// Der neue Benutzer hat noch kein Passwort und kann sich deshalb nicht anmelden; er weist sich mit seiner Einladung aus.
Route::post('/password', [UserController::class, 'setPassword'])->withoutMiddleware('auth:sanctum');

// Nur für die Administration. Die Rolle wird vor den Angaben geprüft.
Route::post('/users', [UserController::class, 'store'])->can('administrate');
Route::post('/invitations', [UserController::class, 'invite'])->can('administrate');
