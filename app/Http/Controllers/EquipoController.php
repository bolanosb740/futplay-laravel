<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    // Solo entran los entrenadores (rol 4)
    private function autorizarRol(): void
    {
        abort_unless((int) Auth::user()->rol_id === 4, 403);
    }

    // Cada entrenador solo toca sus propios equipos
    private function autorizarEquipo(Equipo $equipo): void
    {
        $this->autorizarRol();
        abort_unless((int) $equipo->entrenador_id === (int) Auth::id(), 403);
    }

    private function validar(Request $request, ?Equipo $equipo = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'categoria' => [
                'required',
                Rule::in(array_keys(Equipo::CATEGORIAS)),
                Rule::unique('equipos', 'categoria')
                    ->where(fn ($q) => $q->where('entrenador_id', Auth::id()))
                    ->ignore($equipo?->id),
            ],
            'entrenador_tipo_documento'   => ['required', Rule::in(['T.I.', 'C.C.'])],
            'entrenador_numero_documento' => ['required', 'digits_between:6,12'],
            'entrenador_correo'           => ['required', 'email', 'max:150'],
            'entrenador_telefono'         => ['required', 'digits_between:10,15'],
        ], [
            'categoria.unique' => 'Ya tienes un equipo en esa categoría.',
        ]);
    }

    public function index()
    {
        $this->autorizarRol();

        $equipos = Equipo::where('entrenador_id', Auth::id())->orderBy('nombre')->get();

        $jugadores = DB::table('jugadores')
            ->whereIn('equipo_id', $equipos->pluck('id'))
            ->selectRaw('equipo_id, COUNT(*) AS total')
            ->groupBy('equipo_id')
            ->pluck('total', 'equipo_id');

        return view('equipos.index', compact('equipos', 'jugadores'));
    }

    public function create()
    {
        $this->autorizarRol();
        $user = Auth::user();

        // El correo y el teléfono salen ya llenos con los de la cuenta
        return view('equipos.form', [
            'equipo' => new Equipo([
                'entrenador_correo'   => $user->correo,
                'entrenador_telefono' => $user->telefono,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $this->autorizarRol();

        $datos = $this->validar($request);
        $datos['entrenador_id'] = Auth::id();

        Equipo::create($datos);

        return redirect()->route('equipos.index')->with('exito', 'Equipo registrado correctamente.');
    }

    public function edit(Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        return view('equipos.form', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        $equipo->update($this->validar($request, $equipo));

        return redirect()->route('equipos.index')->with('exito', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $this->autorizarEquipo($equipo);

        try {
            $equipo->delete();
        } catch (QueryException $e) {
            return redirect()->route('equipos.index')
                ->with('error', 'No se puede eliminar: el equipo está inscrito en un torneo.');
        }

        return redirect()->route('equipos.index')->with('exito', 'Equipo eliminado.');
    }
}