<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/logins', [AuthController::class, 'login']);

// BR-001: Nur wer gültig angemeldet ist, darf im Produkt etwas sehen oder ändern.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::delete('/logins/current', [AuthController::class, 'logout']);
});
