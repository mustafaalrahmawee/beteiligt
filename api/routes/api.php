<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Jeder Endpunkt hier verlangt eine gültige Anmeldung (bootstrap/app.php). Eine Ausnahme steht ausdrücklich an der Route.
Route::post('/login', [AuthController::class, 'login'])->withoutMiddleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user']);
Route::post('/logout', [AuthController::class, 'logout']);
