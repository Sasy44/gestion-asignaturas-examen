<?php

use App\Http\Controllers\AsignaturaController;

Route::get('/asignaturas', [AsignaturaController::class, 'listar'])->name('asignaturas.listar');
Route::post('/asignaturas', [AsignaturaController::class, 'crear'])->name('asignaturas.crear');

// Ruta API (opcional) que devuelve JSON
Route::get('/api/asignaturas', [AsignaturaController::class, 'listar']);
Route::post('/api/asignaturas', [AsignaturaController::class, 'crear']);
