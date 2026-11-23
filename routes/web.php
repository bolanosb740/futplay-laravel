<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'index');
Route::view('/login', 'login');
Route::view('/registro', 'registro');
Route::view('/recuperar', 'recuperar');

Route::view('/dashboard/admin', 'dashboard-admin');
Route::view('/dashboard/arbitro', 'dashboard-arbitro');
Route::view('/dashboard/entrenador', 'dashboard-entrenador');
Route::view('/dashboard/organizador', 'dashboard-organizador');
Route::view('/dashboard/jugador', 'dashboard');