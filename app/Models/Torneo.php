<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    protected $table = 'torneos';

    protected $fillable = [
        'organizador_id',
        'nombre',
        'descripcion',
        'modalidad',
        'ubicacion',
        'fecha_inicio',
        'fecha_fin',
        'max_equipos',
        'premio',
        'reglamento',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin'    => 'date',
        ];
    }

    public function organizador()
    {
        return $this->belongsTo(User::class, 'organizador_id');
    }

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'torneo_id');
    }
}