<?php

use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\CriterioEvaluacionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'password.change', 'role:Administrador,Docente', 'permission:notas.registrar'])
    ->prefix('cursos/{offering}')
    ->group(function () {
        Route::get('criterios', [CriterioEvaluacionController::class, 'index'])->name('criterios.index');
        Route::post('criterios', [CriterioEvaluacionController::class, 'store'])->name('criterios.store');
        Route::put('criterios/{evaluation}', [CriterioEvaluacionController::class, 'update'])->name('criterios.update');
        Route::delete('criterios/{evaluation}', [CriterioEvaluacionController::class, 'destroy'])->name('criterios.destroy');
        Route::get('calificaciones', [CalificacionController::class, 'index'])->name('calificaciones.index');
        Route::post('calificaciones', [CalificacionController::class, 'store'])->middleware('throttle:60,1')->name('calificaciones.store');
    });
