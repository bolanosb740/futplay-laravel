<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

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
}