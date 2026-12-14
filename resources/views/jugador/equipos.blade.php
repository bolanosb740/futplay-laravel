@extends('layouts.panel')

@section('titulo', 'Buscar equipos')

@section('encabezado')
  BUSCAR <span>EQUIPOS</span>
@endsection

@section('contenido')
@php
  $estiloCampo = 'background:var(--claro); color:var(--negro);';
@endphp

<div class="bloque-seccion-dashboard">
  <h2>EQUIPOS DISPONIBLES</h2>

  @if ($equipoActual)
    <p style="color:#16a34a; font-weight:bold; margin-bottom:15px;">
      Ya perteneces al equipo {{ $equipoActual->nombre }}
      ({{ \App\Models\Equipo::CATEGORIAS[$equipoActual->categoria] ?? $equipoActual->categoria }}).
    </p>
  @else
    <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
      Filtra por categoría y envía una solicitud al equipo en el que quieres jugar. El entrenador la revisará.
    </p>
  @endif

  <form method="GET" action="/jugador/equipos" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:15px; align-items:end; margin-bottom:20px;">
    <div class="campo-formulario">
      <label style="color:var(--negro);">Categoría:</label>
      <select name="categoria" style="{{ $estiloCampo }}">
        <option value="">Todas las categorías</option>
        @foreach (\App\Models\Equipo::CATEGORIAS as $valor => $texto)
          <option value="{{ $valor }}" @selected($categoria === $valor)>{{ $texto }}</option>
        @endforeach
      </select>
    </div>

    <div class="campo-formulario">
      <label style="color:var(--negro);">Nombre del equipo:</label>
      <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre..." style="{{ $estiloCampo }}">
    </div>

    <div class="campo-formulario">
      <button type="submit" class="boton_final" style="border:none; cursor:pointer;">BUSCAR</button>
      <a href="/jugador/equipos" class="boton-secundario" style="margin-left:8px; color:var(--negro); border-color:var(--negro);">Limpiar</a>
    </div>
  </form>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>EQUIPO</th>
        <th>CATEGORÍA</th>
        <th>ENTRENADOR</th>
        <th>JUGADORES</th>
        <th>ACCIÓN</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($equipos as $e)
        @php
          $total = $cantidad[$e->id] ?? 0;
          $sol = $solicitudes->get($e->id);
          $lleno = $total >= $e->max_jugadores;
        @endphp
        <tr>
          <td><strong>{{ $e->nombre }}</strong></td>
          <td>{{ \App\Models\Equipo::CATEGORIAS[$e->categoria] ?? ucfirst($e->categoria) }}</td>
          <td>{{ $e->entrenador?->nombres }} {{ $e->entrenador?->apellidos }}</td>
          <td>{{ $total }} / {{ $e->max_jugadores }}</td>
          <td>
            @if ($equipoActual && (int) $equipoActual->id === (int) $e->id)
              <strong style="color:#16a34a;">Tu equipo</strong>
            @elseif ($equipoActual)
              <span style="color:var(--gris);">—</span>
            @elseif ($sol && $sol->estado === 'pendiente')
              <strong>Solicitud enviada</strong>
            @elseif ($lleno)
              <span style="color:var(--gris);">Equipo completo</span>
            @else
              <a href="{{ route('jugador.solicitar', $e) }}" class="boton_final" style="padding:5px 10px; font-size:11px;">
                {{ $sol && $sol->estado !== 'pendiente' ? 'VOLVER A SOLICITAR' : 'SOLICITAR INGRESO' }}
              </a>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center; color:var(--gris);">No se encontraron equipos con ese filtro.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection