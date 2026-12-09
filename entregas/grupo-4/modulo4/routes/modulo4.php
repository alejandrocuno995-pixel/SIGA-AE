<?php

// Agregar en routes/web.php:  require __DIR__.'/modulo4.php';
// El middleware 'role' proviene del Módulo 1 (Seguridad / RBAC).

use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\CriterioEvaluacionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:administrador,docente'])
    ->prefix('cargas/{idCarga}')
    ->whereNumber('idCarga')
    ->group(function () {
        Route::resource('criterios', CriterioEvaluacionController::class)
            ->except(['show', 'create'])
            ->parameters(['criterios' => 'criterio']);

        Route::get('calificaciones', [CalificacionController::class, 'index'])->name('calificaciones.index');
        Route::post('calificaciones', [CalificacionController::class, 'store'])
            ->middleware('throttle:60,1')
            ->name('calificaciones.store');
    });
