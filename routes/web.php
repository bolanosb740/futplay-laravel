<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntrenadorController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\JugadorController;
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
    Route::redirect('/dashboard/entrenador', '/equipos');
    Route::redirect('/dashboard/jugador', '/jugador/equipos');

    // Torneos (organizador y administrador)
    Route::get('/torneos/reporte', [TorneoController::class, 'reporte'])->name('torneos.reporte');
    Route::get('/torneos/{torneo}/equipos', [TorneoController::class, 'equipos'])->name('torneos.equipos');
    Route::post('/torneos/{torneo}/equipos/{inscripcion}/expulsar', [TorneoController::class, 'expulsar'])->name('torneos.expulsar');
    Route::resource('torneos', TorneoController::class)->except(['show']);

    // Entrenador
    Route::resource('equipos', EquipoController::class)->except(['show']);
    Route::get('/entrenador/torneos', [InscripcionController::class, 'disponibles'])->name('entrenador.torneos');
    Route::post('/torneos/{torneo}/inscribir', [InscripcionController::class, 'inscribir'])->name('torneos.inscribir');
    Route::get('/entrenador/solicitudes', [EntrenadorController::class, 'solicitudes'])->name('entrenador.solicitudes');
    Route::post('/entrenador/solicitudes/{solicitud}/aceptar', [EntrenadorController::class, 'aceptar'])->name('entrenador.aceptar');
    Route::post('/entrenador/solicitudes/{solicitud}/rechazar', [EntrenadorController::class, 'rechazar'])->name('entrenador.rechazar');
    Route::get('/entrenador/jugadores', [EntrenadorController::class, 'jugadores'])->name('entrenador.jugadores');

    // Jugador
    Route::get('/jugador/equipos', [JugadorController::class, 'equipos'])->name('jugador.equipos');
    Route::get('/jugador/equipos/{equipo}/solicitar', [JugadorController::class, 'formulario'])->name('jugador.solicitar');
    Route::post('/jugador/equipos/{equipo}/solicitar', [JugadorController::class, 'enviar'])->name('jugador.enviar');
    Route::get('/jugador/solicitudes', [JugadorController::class, 'solicitudes'])->name('jugador.solicitudes');
});