<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Jeder Endpunkt hier verlangt eine gültige Anmeldung (bootstrap/app.php). Eine Ausnahme steht ausdrücklich an der Route.
Route::post('/login', [AuthController::class, 'login'])->withoutMiddleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user']);
Route::post('/logout', [AuthController::class, 'logout']);

// Nur für die Administration. Die Rolle wird vor den Angaben geprüft.
Route::post('/users', [UserController::class, 'store'])->can('administrate');
