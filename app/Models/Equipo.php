<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    public const CATEGORIAS = [
        'infantil'  => 'Infantil',
        'juvenil'   => 'Juvenil',
        'libre'     => 'Libre',
        'veteranos' => 'Veteranos',
    ];

    protected $table = 'equipos';

    protected $fillable = [
        'entrenador_id',
        'nombre',
        'categoria',
        'entrenador_tipo_documento',
        'entrenador_numero_documento',
        'entrenador_correo',
        'entrenador_telefono',
    ];

    public function entrenador()
    {
        return $this->belongsTo(User::class, 'entrenador_id');
    }
}