<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\SolicitudEquipo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EntrenadorController extends Controller
{
    // Solo entran los entrenadores (rol 4)
    private function autorizarRol(): void
    {
        abort_unless((int) Auth::user()->rol_id === 4, 403);
    }

    // El entrenador solo responde solicitudes de sus propios equipos
    private function autorizarSolicitud(SolicitudEquipo $solicitud): void
    {
        $this->autorizarRol();

        $esMia = Equipo::where('id', $solicitud->equipo_id)
            ->where('entrenador_id', Auth::id())
            ->exists();

        abort_unless($esMia, 403);
    }

    public function solicitudes()
    {
        $this->autorizarRol();

        $idsEquipos = Equipo::where('entrenador_id', Auth::id())->pluck('id');

        $solicitudes = SolicitudEquipo::with('equipo')
            ->whereIn('equipo_id', $idsEquipos)
            ->where('estado', 'pendiente')
            ->orderBy('created_at')
            ->get();

        return view('entrenador.solicitudes', compact('solicitudes'));
    }

    public function aceptar(SolicitudEquipo $solicitud)
    {
        $this->autorizarSolicitud($solicitud);

        if ($solicitud->estado !== 'pendiente') {
            return back()->with('error', 'Esta solicitud ya fue respondida.');
        }

        $equipo = Equipo::findOrFail($solicitud->equipo_id);

        // El jugador no puede estar ya en otro equipo
        $yaEnEquipo = Jugador::where('usuario_id', $solicitud->usuario_id)
            ->whereNotNull('equipo_id')
            ->exists();

        if ($yaEnEquipo) {
            $solicitud->update(['estado' => 'cancelada']);

            return back()->with('error', 'El jugador ya pertenece a otro equipo. La solicitud se canceló.');
        }

        // Máximo de jugadores del equipo
        if (Jugador::where('equipo_id', $equipo->id)->count() >= $equipo->max_jugadores) {
            return back()->with('error', "El equipo {$equipo->nombre} ya tiene el máximo de {$equipo->max_jugadores} jugadores.");
        }

        DB::transaction(function () use ($solicitud, $equipo) {
            Jugador::updateOrCreate(
                ['usuario_id' => $solicitud->usuario_id],
                ['equipo_id' => $equipo->id]
            );

            $solicitud->update(['estado' => 'aceptada']);

            // Sus otras solicitudes pendientes quedan canceladas
            SolicitudEquipo::where('usuario_id', $solicitud->usuario_id)
                ->where('id', '!=', $solicitud->id)
                ->where('estado', 'pendiente')
                ->update(['estado' => 'cancelada']);
        });

        return back()->with('exito', "{$solicitud->nombres} {$solicitud->apellidos} ingresó al equipo {$equipo->nombre}.");
    }

    public function rechazar(SolicitudEquipo $solicitud)
    {
        $this->autorizarSolicitud($solicitud);

        if ($solicitud->estado !== 'pendiente') {
            return back()->with('error', 'Esta solicitud ya fue respondida.');
        }

        $solicitud->update(['estado' => 'rechazada']);

        return back()->with('exito', 'Solicitud rechazada.');
    }

    public function jugadores()
    {
        $this->autorizarRol();

        $equipos = Equipo::where('entrenador_id', Auth::id())->orderBy('nombre')->get();

        // Jugadores de cada equipo, con los datos de su solicitud aceptada
        $jugadores = DB::table('jugadores as j')
            ->join('usuarios as u', 'u.id', '=', 'j.usuario_id')
            ->leftJoin('solicitudes_equipo as s', function ($join) {
                $join->on('s.usuario_id', '=', 'j.usuario_id')
                    ->on('s.equipo_id', '=', 'j.equipo_id')
                    ->where('s.estado', '=', 'aceptada');
            })
            ->whereIn('j.equipo_id', $equipos->pluck('id'))
            ->select(
                'j.equipo_id',
                DB::raw('COALESCE(s.nombres, u.nombres) AS nombres'),
                DB::raw('COALESCE(s.apellidos, u.apellidos) AS apellidos'),
                's.anio_nacimiento',
                DB::raw('COALESCE(s.tipo_documento, u.tipo_documento) AS tipo_documento'),
                DB::raw('COALESCE(s.numero_documento, u.numero_documento) AS numero_documento'),
                DB::raw('COALESCE(s.correo, u.correo) AS correo'),
                DB::raw('COALESCE(s.telefono, u.telefono) AS telefono'),
                DB::raw('COALESCE(s.updated_at, j.created_at) AS fecha_ingreso')
            )
            ->get()
            ->sortBy('nombres')
            ->groupBy('equipo_id');

        return view('entrenador.jugadores', compact('equipos', 'jugadores'));
    }
}