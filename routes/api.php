<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// ─── RUTAS PÚBLICAS ────────────────────────────────────

Route::post('/auth/login', [AuthController::class, 'login']);

// ─── RUTAS PROTEGIDAS ──────────────────────────────────

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);
});