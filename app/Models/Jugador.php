<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jugador extends Model
{
    protected $table = 'jugadores';

    protected $fillable = [
        'usuario_id',
        'equipo_id',
        'dorsal',
        'posicion',
        'fecha_nacimiento',
    ];
}