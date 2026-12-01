<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TorneoController;

Route::view('/', 'index');
Route::view('/recuperar', 'recuperar');

Route::get('/registro', [AuthController::class, 'mostrarRegistro']);
Route::post('/registro', [AuthController::class, 'registrar']);

Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::view('/dashboard/admin', 'dashboard-admin');
    Route::view('/dashboard/arbitro', 'dashboard-arbitro');
    Route::view('/dashboard/entrenador', 'dashboard-entrenador');
    Route::view('/dashboard/organizador', 'dashboard-organizador');
    Route::view('/dashboard/jugador', 'dashboard');

    Route::get('/torneos/reporte', [TorneoController::class, 'reporte'])->name('torneos.reporte');
    Route::resource('torneos', TorneoController::class)->except(['show']);
});