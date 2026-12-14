<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Inscripcion;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscripcionController extends Controller
{
    // Solo entran los entrenadores (rol 4)
    private function autorizarRol(): void
    {
        abort_unless((int) Auth::user()->rol_id === 4, 403);
    }

    public function disponibles()
    {
        $this->autorizarRol();

        $misEquipos = Equipo::where('entrenador_id', Auth::id())->orderBy('nombre')->get();

        $torneos = Torneo::where('estado', 'inscripciones')->orderBy('fecha_inicio')->get();

        // Cuántos equipos aceptados tiene cada torneo (para el cupo)
        $aceptadas = Inscripcion::where('estado', 'aceptada')
            ->selectRaw('torneo_id, COUNT(*) AS total')
            ->groupBy('torneo_id')
            ->pluck('total', 'torneo_id');

        // Inscripciones de los equipos de este entrenador
        $misInscripciones = Inscripcion::with(['torneo', 'equipo'])
            ->whereIn('equipo_id', $misEquipos->pluck('id'))
            ->orderByDesc('fecha_inscripcion')
            ->get();

        $inscripcionPorTorneo = $misInscripciones->keyBy('torneo_id');

        return view('entrenador.torneos', compact(
            'misEquipos',
            'torneos',
            'aceptadas',
            'misInscripciones',
            'inscripcionPorTorneo'
        ));
    }

    public function inscribir(Request $request, Torneo $torneo)
    {
        $this->autorizarRol();

        $datos = $request->validate([
            'equipo_id' => ['required', 'integer'],
        ]);

        // El equipo tiene que ser de este entrenador
        $equipo = Equipo::where('id', $datos['equipo_id'])
            ->where('entrenador_id', Auth::id())
            ->firstOrFail();

        if ($torneo->estado !== 'inscripciones') {
            return back()->with('error', 'Este torneo no tiene las inscripciones abiertas.');
        }

        // Un entrenador no puede tener dos equipos en el mismo torneo
        $idsMisEquipos = Equipo::where('entrenador_id', Auth::id())->pluck('id');
        $yaTiene = Inscripcion::where('torneo_id', $torneo->id)
            ->whereIn('equipo_id', $idsMisEquipos)
            ->exists();

        if ($yaTiene) {
            return back()->with('error', 'Ya tienes un equipo en este torneo. No puedes inscribir dos equipos en el mismo torneo.');
        }

        // Cupo máximo de equipos
        if ($torneo->max_equipos !== null) {
            $inscritos = Inscripcion::where('torneo_id', $torneo->id)->where('estado', 'aceptada')->count();

            if ($inscritos >= $torneo->max_equipos) {
                return back()->with('error', 'El torneo ya alcanzó su cupo máximo de equipos.');
            }
        }

        Inscripcion::create([
            'torneo_id' => $torneo->id,
            'equipo_id' => $equipo->id,
            'estado'    => 'aceptada',
        ]);

        return back()->with('exito', "Tu equipo {$equipo->nombre} quedó inscrito en {$torneo->nombre}.");
    }
}