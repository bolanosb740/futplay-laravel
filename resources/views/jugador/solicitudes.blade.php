@extends('layouts.panel')

@section('titulo', 'Mis solicitudes')

@section('encabezado')
  MIS <span>SOLICITUDES</span>
@endsection

@section('contenido')
@php
  $etiquetas = ['pendiente' => 'Pendiente', 'aceptada' => 'Aceptada', 'rechazada' => 'Rechazada', 'cancelada' => 'Cancelada'];
@endphp

<div class="bloque-seccion-dashboard">
  <h2>SOLICITUDES DE INGRESO A EQUIPOS</h2>

  @if ($equipoActual)
    <p style="color:#16a34a; font-weight:bold; margin-bottom:15px;">
      Ya perteneces al equipo {{ $equipoActual->nombre }}
      ({{ \App\Models\Equipo::CATEGORIAS[$equipoActual->categoria] ?? $equipoActual->categoria }}).
    </p>
  @endif

  <a href="{{ route('jugador.equipos') }}" class="boton_final" style="display:inline-block; margin-bottom:15px;">BUSCAR EQUIPOS</a>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>EQUIPO</th>
        <th>CATEGORÍA</th>
        <th>ÚLTIMO CAMBIO</th>
        <th>ESTADO</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($solicitudes as $s)
        <tr>
          <td><strong>{{ $s->equipo->nombre }}</strong></td>
          <td>{{ \App\Models\Equipo::CATEGORIAS[$s->equipo->categoria] ?? ucfirst($s->equipo->categoria) }}</td>
          <td>{{ $s->updated_at?->format('d/m/Y H:i') }}</td>
          <td>
            <span class="badge-status {{ $s->estado === 'aceptada' ? 'badge-activo' : 'badge-inactivo' }}">
              {{ $etiquetas[$s->estado] ?? $s->estado }}
            </span>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" style="text-align:center; color:var(--gris);">Todavía no has enviado ninguna solicitud.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection