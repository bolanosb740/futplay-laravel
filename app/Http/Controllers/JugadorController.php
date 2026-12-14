<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Jugador;
use App\Models\SolicitudEquipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JugadorController extends Controller
{
    // Solo entran los jugadores (rol 5)
    private function autorizarRol(): void
    {
        abort_unless((int) Auth::user()->rol_id === 5, 403);
    }

    // Equipo al que ya pertenece el jugador, si tiene uno
    private function equipoActual(): ?Equipo
    {
        $equipoId = Jugador::where('usuario_id', Auth::id())->value('equipo_id');

        return $equipoId ? Equipo::find($equipoId) : null;
    }

    // Devuelve un mensaje si el jugador no puede pedir ingreso a este equipo
    private function motivoBloqueo(Equipo $equipo): ?string
    {
        if ($equipo->estado !== 'activo') {
            return 'Este equipo no está disponible.';
        }

        if ($this->equipoActual()) {
            return 'Ya perteneces a un equipo.';
        }

        if (Jugador::where('equipo_id', $equipo->id)->count() >= $equipo->max_jugadores) {
            return 'Este equipo ya tiene el máximo de jugadores.';
        }

        $existente = SolicitudEquipo::where('equipo_id', $equipo->id)
            ->where('usuario_id', Auth::id())
            ->first();

        if ($existente && $existente->estado === 'pendiente') {
            return 'Ya enviaste una solicitud a este equipo y está pendiente.';
        }

        return null;
    }

    public function equipos(Request $request)
    {
        $this->autorizarRol();

        $categoria = (string) $request->query('categoria', '');
        $buscar = trim((string) $request->query('buscar', ''));

        $equipos = Equipo::with('entrenador')
            ->where('estado', 'activo')
            ->when(array_key_exists($categoria, Equipo::CATEGORIAS), fn ($q) => $q->where('categoria', $categoria))
            ->when($buscar !== '', fn ($q) => $q->where('nombre', 'like', '%' . $buscar . '%'))
            ->orderBy('nombre')
            ->get();

        $cantidad = DB::table('jugadores')
            ->whereIn('equipo_id', $equipos->pluck('id'))
            ->selectRaw('equipo_id, COUNT(*) AS total')
            ->groupBy('equipo_id')
            ->pluck('total', 'equipo_id');

        $solicitudes = SolicitudEquipo::where('usuario_id', Auth::id())->get()->keyBy('equipo_id');

        return view('jugador.equipos', [
            'equipos'      => $equipos,
            'cantidad'     => $cantidad,
            'solicitudes'  => $solicitudes,
            'equipoActual' => $this->equipoActual(),
            'categoria'    => $categoria,
            'buscar'       => $buscar,
        ]);
    }

    public function formulario(Equipo $equipo)
    {
        $this->autorizarRol();

        if ($mensaje = $this->motivoBloqueo($equipo)) {
            return redirect()->route('jugador.equipos')->with('error', $mensaje);
        }

        $user = Auth::user();

        // Si ya había una solicitud rechazada, se muestran sus datos; si no, los de la cuenta
        $datos = SolicitudEquipo::where('equipo_id', $equipo->id)->where('usuario_id', $user->id)->first()
            ?? new SolicitudEquipo([
                'nombres'   => $user->nombres,
                'apellidos' => $user->apellidos,
                'correo'    => $user->correo,
                'telefono'  => $user->telefono,
            ]);

        return view('jugador.solicitar', compact('equipo', 'datos'));
    }

    public function enviar(Request $request, Equipo $equipo)
    {
        $this->autorizarRol();

        if ($mensaje = $this->motivoBloqueo($equipo)) {
            return redirect()->route('jugador.equipos')->with('error', $mensaje);
        }

        $datos = $request->validate([
            'nombres'          => ['required', 'string', 'max:100'],
            'apellidos'        => ['required', 'string', 'max:100'],
            'anio_nacimiento'  => ['required', 'integer', 'min:1940', 'max:' . (now()->year - 5)],
            'tipo_documento'   => ['required', Rule::in(['T.I.', 'C.C.'])],
            'numero_documento' => ['required', 'digits_between:6,12'],
            'correo'           => ['required', 'email', 'max:150'],
            'telefono'         => ['required', 'digits_between:10,15'],
        ]);

        // Si antes lo rechazaron, se reutiliza la solicitud y vuelve a quedar pendiente
        SolicitudEquipo::updateOrCreate(
            ['equipo_id' => $equipo->id, 'usuario_id' => Auth::id()],
            $datos + ['estado' => 'pendiente']
        );

        return redirect()->route('jugador.solicitudes')
            ->with('exito', "Solicitud enviada al equipo {$equipo->nombre}.");
    }

    public function solicitudes()
    {
        $this->autorizarRol();

        $solicitudes = SolicitudEquipo::with('equipo')
            ->where('usuario_id', Auth::id())
            ->orderByDesc('updated_at')
            ->get();

        return view('jugador.solicitudes', [
            'solicitudes'  => $solicitudes,
            'equipoActual' => $this->equipoActual(),
        ]);
    }
}