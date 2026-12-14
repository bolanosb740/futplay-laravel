<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\TorneoController;

Route::view('/', 'index');

Route::get('/registro', [AuthController::class, 'mostrarRegistro']);
Route::post('/registro', [AuthController::class, 'registrar']);

Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/recuperar', [PasswordController::class, 'formularioCorreo'])->name('password.request');
Route::post('/recuperar', [PasswordController::class, 'enviarEnlace'])->name('password.email');
Route::get('/restablecer/{token}', [PasswordController::class, 'formularioRestablecer'])->name('password.reset');
Route::post('/restablecer', [PasswordController::class, 'restablecer'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', [AdminController::class, 'panel']);
    Route::delete('/admin/usuarios/{usuario}', [AdminController::class, 'eliminarUsuario']);
    Route::view('/dashboard/arbitro', 'dashboard-arbitro');
    Route::view('/dashboard/organizador', 'dashboard-organizador');
    Route::view('/dashboard/jugador', 'dashboard');
    Route::redirect('/dashboard/entrenador', '/equipos');

    // Torneos (organizador y administrador)
    Route::get('/torneos/reporte', [TorneoController::class, 'reporte'])->name('torneos.reporte');
    Route::get('/torneos/{torneo}/equipos', [TorneoController::class, 'equipos'])->name('torneos.equipos');
    Route::post('/torneos/{torneo}/equipos/{inscripcion}/expulsar', [TorneoController::class, 'expulsar'])->name('torneos.expulsar');
    Route::resource('torneos', TorneoController::class)->except(['show']);

    // Equipos e inscripciones (entrenador)
    Route::resource('equipos', EquipoController::class)->except(['show']);
    Route::get('/entrenador/torneos', [InscripcionController::class, 'disponibles'])->name('entrenador.torneos');
    Route::post('/torneos/{torneo}/inscribir', [InscripcionController::class, 'inscribir'])->name('torneos.inscribir');
});