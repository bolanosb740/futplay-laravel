@extends('layouts.panel')

@section('titulo', 'Mis jugadores')

@section('encabezado')
  MIS <span>JUGADORES</span>
@endsection

@section('contenido')
@forelse ($equipos as $e)
  @php
    $lista = $jugadores->get($e->id, collect());
  @endphp

  <div class="bloque-seccion-dashboard">
    <h2>
      {{ strtoupper($e->nombre) }}
      - {{ strtoupper(\App\Models\Equipo::CATEGORIAS[$e->categoria] ?? $e->categoria) }}
      ({{ $lista->count() }} / {{ $e->max_jugadores }})
    </h2>

    <table class="tabla-datos-sena">
      <thead>
        <tr>
          <th>JUGADOR</th>
          <th>NACIMIENTO</th>
          <th>DOCUMENTO</th>
          <th>CORREO</th>
          <th>TELÉFONO</th>
          <th>INGRESO</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($lista as $j)
          <tr>
            <td><strong>{{ $j->nombres }} {{ $j->apellidos }}</strong></td>
            <td>{{ $j->anio_nacimiento ?? '—' }}</td>
            <td>{{ $j->tipo_documento }} {{ $j->numero_documento }}</td>
            <td>{{ $j->correo }}</td>
            <td>{{ $j->telefono }}</td>
            <td>{{ \Illuminate\Support\Carbon::parse($j->fecha_ingreso)->format('d/m/Y') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center; color:var(--gris);">Este equipo todavía no tiene jugadores.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@empty
  <div class="bloque-seccion-dashboard">
    <h2>MIS JUGADORES</h2>
    <p style="color:var(--gris);">Primero registra un equipo en <a href="{{ route('equipos.create') }}">Mis Equipos</a>.</p>
  </div>
@endforelse
@endsection