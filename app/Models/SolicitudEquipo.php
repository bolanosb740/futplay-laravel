<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudEquipo extends Model
{
    protected $table = 'solicitudes_equipo';

    protected $fillable = [
        'equipo_id',
        'usuario_id',
        'nombres',
        'apellidos',
        'anio_nacimiento',
        'tipo_documento',
        'numero_documento',
        'correo',
        'telefono',
        'estado',
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}