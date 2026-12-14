<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Torneo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TorneoController extends Controller
{
    private const MODALIDADES = ['futbol_11', 'microfutbol', 'futsal', 'otra'];
    private const ESTADOS = ['borrador', 'inscripciones', 'en_curso', 'finalizado', 'cancelado'];

    // Solo entran administradores (rol 1) y organizadores (rol 2)
    private function autorizarRol(): void
    {
        abort_unless(in_array((int) Auth::user()->rol_id, [1, 2]), 403);
    }

    // El organizador solo toca sus torneos; el administrador, todos
    private function autorizarTorneo(Torneo $torneo): void
    {
        $this->autorizarRol();
        $user = Auth::user();
        abort_unless(
            (int) $user->rol_id === 1 || (int) $torneo->organizador_id === (int) $user->id,
            403
        );
    }

    private function reglas(): array
    {
        return [
            'nombre'       => ['required', 'string', 'max:150'],
            'descripcion'  => ['required', 'string', 'min:100', 'max:500'],
            'modalidad'    => ['required', Rule::in(self::MODALIDADES)],
            'ubicacion'    => ['nullable', 'string', 'max:200'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin'    => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'max_equipos'  => ['nullable', 'integer', 'min:2', 'max:128'],
            'premio'       => ['nullable', 'string', 'max:255'],
            'reglamento'   => ['nullable', 'string', 'max:5000'],
            'estado'       => ['required', Rule::in(self::ESTADOS)],
        ];
    }

    public function index()
    {
        $this->autorizarRol();
        $user = Auth::user();

        $torneos = Torneo::with('organizador')
            ->withCount(['inscripciones as equipos_inscritos' => fn ($q) => $q->where('estado', 'aceptada')])
            ->when((int) $user->rol_id !== 1, fn ($q) => $q->where('organizador_id', $user->id))
            ->latest()
            ->get();

        return view('torneos.index', compact('torneos'));
    }

    public function reporte()
    {
        $this->autorizarRol();
        $user = Auth::user();

        $torneos = Torneo::with('organizador')
            ->when((int) $user->rol_id !== 1, fn ($q) => $q->where('organizador_id', $user->id))
            ->orderBy('fecha_inicio')
            ->get();

        $resumen = $torneos->groupBy('estado')->map->count();

        $pdf = Pdf::loadView('torneos.reporte', [
            'torneos'     => $torneos,
            'resumen'     => $resumen,
            'generadoPor' => $user->nombres . ' ' . $user->apellidos,
            'esAdmin'     => (int) $user->rol_id === 1,
            'fecha'       => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('reporte-torneos.pdf');
    }

    public function create()
    {
        $this->autorizarRol();

        return view('torneos.form', [
            'torneo' => new Torneo(['modalidad' => 'microfutbol', 'estado' => 'borrador']),
        ]);
    }

    public function store(Request $request)
    {
        $this->autorizarRol();

        $datos = $request->validate($this->reglas());
        $datos['organizador_id'] = Auth::id();

        Torneo::create($datos);

        return redirect()->route('torneos.index')->with('exito', 'Torneo creado correctamente.');
    }

    public function edit(Torneo $torneo)
    {
        $this->autorizarTorneo($torneo);

        return view('torneos.form', compact('torneo'));
    }

    public function update(Request $request, Torneo $torneo)
    {
        $this->autorizarTorneo($torneo);

        $torneo->update($request->validate($this->reglas()));

        return redirect()->route('torneos.index')->with('exito', 'Torneo actualizado correctamente.');
    }

    public function destroy(Torneo $torneo)
    {
        $this->autorizarTorneo($torneo);

        try {
            $torneo->delete();
        } catch (QueryException $e) {
            return redirect()->route('torneos.index')
                ->with('error', 'No se puede eliminar: el torneo tiene equipos, partidos u otros datos asociados.');
        }

        return redirect()->route('torneos.index')->with('exito', 'Torneo eliminado.');
    }

    // Equipos inscritos en un torneo, con los datos del entrenador
    public function equipos(Torneo $torneo)
    {
        $this->autorizarTorneo($torneo);

        $inscripciones = Inscripcion::with('equipo.entrenador')
            ->where('torneo_id', $torneo->id)
            ->orderBy('fecha_inscripcion')
            ->get();

        $jugadores = DB::table('jugadores')
            ->whereIn('equipo_id', $inscripciones->pluck('equipo_id'))
            ->selectRaw('equipo_id, COUNT(*) AS total')
            ->groupBy('equipo_id')
            ->pluck('total', 'equipo_id');

        return view('torneos.equipos', compact('torneo', 'inscripciones', 'jugadores'));
    }

    // El organizador expulsa a un equipo de su torneo
    public function expulsar(Request $request, Torneo $torneo, Inscripcion $inscripcion)
    {
        $this->autorizarTorneo($torneo);
        abort_unless((int) $inscripcion->torneo_id === (int) $torneo->id, 404);

        $request->validate([
            'motivo' => ['nullable', 'string', 'max:450'],
        ]);

        $motivo = trim((string) $request->motivo);

        $inscripcion->update([
            'estado'        => 'rechazada',
            'observaciones' => 'Expulsado por el organizador' . ($motivo !== '' ? ': ' . $motivo : '.'),
        ]);

        return back()->with('exito', 'El equipo fue expulsado del torneo.');
    }
}