@extends('layouts.panel')

@section('titulo', 'Torneos')

@section('encabezado')
  GESTIÓN DE <span>TORNEOS</span>
@endsection

@section('contenido')
<div class="bloque-seccion-dashboard">
  <h2>{{ auth()->user()->rol_id == 1 ? 'TODOS LOS TORNEOS' : 'MIS TORNEOS' }}</h2>

  <a href="{{ route('torneos.create') }}" class="boton_final" style="display:inline-block; margin-bottom:15px;">+ NUEVO TORNEO</a>
  <a href="{{ route('torneos.reporte') }}" target="_blank" class="boton-secundario" style="display:inline-block; margin:0 0 15px 10px; color:var(--negro); border-color:var(--negro);">Reporte PDF</a>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>NOMBRE</th>
        <th>MODALIDAD</th>
        <th>UBICACIÓN</th>
        <th>FECHAS</th>
        <th>EQUIPOS</th>
        <th>ESTADO</th>
        @if (auth()->user()->rol_id == 1)
          <th>ORGANIZADOR</th>
        @endif
        <th>ACCIONES</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($torneos as $t)
        <tr>
          <td><strong>{{ $t->nombre }}</strong></td>
          <td>{{ ucfirst(str_replace('_', ' ', $t->modalidad)) }}</td>
          <td>{{ $t->ubicacion ?? '—' }}</td>
          <td>{{ $t->fecha_inicio?->format('d/m/Y') ?? '—' }} al {{ $t->fecha_fin?->format('d/m/Y') ?? '—' }}</td>
          <td>{{ $t->equipos_inscritos }} / {{ $t->max_equipos ?? '∞' }}</td>
          <td>
            <span class="badge-status {{ in_array($t->estado, ['inscripciones', 'en_curso']) ? 'badge-activo' : 'badge-inactivo' }}">
              {{ ucfirst(str_replace('_', ' ', $t->estado)) }}
            </span>
          </td>
          @if (auth()->user()->rol_id == 1)
            <td>{{ $t->organizador?->nombres }} {{ $t->organizador?->apellidos }}</td>
          @endif
          <td>
            <a href="{{ route('torneos.equipos', $t) }}" class="boton-secundario" style="padding:4px 8px; font-size:11px; color:var(--negro); border-color:var(--negro);">Equipos</a>
            <a href="{{ route('torneos.edit', $t) }}" class="boton-secundario" style="padding:4px 8px; font-size:11px; color:var(--negro); border-color:var(--negro);">Editar</a>
            <form method="POST" action="{{ route('torneos.destroy', $t) }}" class="form-eliminar" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;">Eliminar</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center; color:var(--gris);">Todavía no hay torneos registrados.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection

@section('scripts')
<script>
  document.querySelectorAll('.form-eliminar').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      Swal.fire({
        icon: 'warning',
        title: '¿Eliminar torneo?',
        text: 'Esta acción no se puede deshacer.',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc2626',
        background: '#11151d',
        color: '#fff'
      }).then((r) => { if (r.isConfirmed) f.submit(); });
    });
  });
</script>
@endsection