<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

// BR-003: Nur ein Konto mit der Rolle Administration darf Konten verwalten.
Route::post('/users', [UserController::class, 'store'])->middleware('auth:sanctum');
