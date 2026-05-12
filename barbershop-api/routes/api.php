<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Barbershop
|--------------------------------------------------------------------------
|
| Estructura:
|   /api/auth/*      → públicas (login, registro)
|   /api/client/*    → requiere auth + rol client
|   /api/barber/*    → requiere auth + rol barber
|   /api/admin/*     → requiere auth + rol admin
|
*/

// ─── Rutas públicas de autenticación ─────────────────────────────────────────
Route::prefix('auth')->middleware('throttle:api-auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// ─── Rutas protegidas (requieren token válido) ────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth — comunes a todos los roles autenticados
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });

    // ── Rutas del Cliente ─────────────────────────────────────────────────────
    Route::prefix('client')->middleware('role:client')->group(function () {
        // Perfil
        Route::get('/profile',        [\App\Http\Controllers\Api\Client\ProfileController::class, 'show']);
        Route::put('/profile',        [\App\Http\Controllers\Api\Client\ProfileController::class, 'update']);

        // Citas
        Route::get('/appointments',           [\App\Http\Controllers\Api\Client\AppointmentController::class, 'index']);
        Route::post('/appointments',          [\App\Http\Controllers\Api\Client\AppointmentController::class, 'store']);
        Route::get('/appointments/{id}',      [\App\Http\Controllers\Api\Client\AppointmentController::class, 'show']);
        Route::post('/appointments/{id}/cancel', [\App\Http\Controllers\Api\Client\AppointmentController::class, 'cancel']);

        // Fidelización
        Route::get('/loyalty',        [\App\Http\Controllers\Api\Client\LoyaltyController::class, 'show']);

        // Reseñas
        Route::post('/appointments/{id}/review', [\App\Http\Controllers\Api\Client\ReviewController::class, 'store']);
    });

    // ── Rutas del Barbero ─────────────────────────────────────────────────────
    Route::prefix('barber')->middleware('role:barber')->group(function () {
        // Agenda
        Route::get('/appointments',          [\App\Http\Controllers\Api\Barber\AppointmentController::class, 'index']);
        Route::post('/appointments/{id}/complete', [\App\Http\Controllers\Api\Barber\AppointmentController::class, 'complete']);
        Route::post('/appointments/{id}/cancel',   [\App\Http\Controllers\Api\Barber\AppointmentController::class, 'cancel']);

        // Horarios
        Route::get('/schedules',    [\App\Http\Controllers\Api\Barber\ScheduleController::class, 'index']);
        Route::put('/schedules',    [\App\Http\Controllers\Api\Barber\ScheduleController::class, 'upsert']);

        // Bloqueos de días
        Route::get('/blocks',       [\App\Http\Controllers\Api\Barber\ScheduleBlockController::class, 'index']);
        Route::post('/blocks',      [\App\Http\Controllers\Api\Barber\ScheduleBlockController::class, 'store']);
        Route::delete('/blocks/{id}',[\App\Http\Controllers\Api\Barber\ScheduleBlockController::class, 'destroy']);
    });

    // ── Rutas del Administrador ───────────────────────────────────────────────
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        // Usuarios
        Route::apiResource('users', \App\Http\Controllers\Api\Admin\UserController::class);

        // Barberos
        Route::apiResource('barbers', \App\Http\Controllers\Api\Admin\BarberController::class);

        // Servicios
        Route::apiResource('services', \App\Http\Controllers\Api\Admin\ServiceController::class);

        // Reglas de precios dinámicos
        Route::apiResource('price-rules', \App\Http\Controllers\Api\Admin\DynamicPriceRuleController::class);

        // Festivos
        Route::apiResource('holidays', \App\Http\Controllers\Api\Admin\HolidayController::class);

        // Citas (vista completa)
        Route::get('appointments',        [\App\Http\Controllers\Api\Admin\AppointmentController::class, 'index']);
        Route::get('appointments/{id}',   [\App\Http\Controllers\Api\Admin\AppointmentController::class, 'show']);

        // Estadísticas
        Route::get('dashboard',           [\App\Http\Controllers\Api\Admin\DashboardController::class, 'index']);
    });

    // ── Rutas públicas autenticadas (todos los roles) ─────────────────────────
    Route::get('/services', [\App\Http\Controllers\Api\ServiceController::class, 'index']);
    Route::get('/barbers',  [\App\Http\Controllers\Api\BarberController::class, 'index']);
    Route::get('/availability', [\App\Http\Controllers\Api\AvailabilityController::class, 'index']);
});
