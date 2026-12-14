@extends('layouts.panel')

@section('titulo', 'Solicitudes')

@section('encabezado')
  SOLICITUDES DE <span>JUGADORES</span>
@endsection

@section('contenido')
<div class="bloque-seccion-dashboard">
  <h2>SOLICITUDES PENDIENTES</h2>
  <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
    Estos jugadores quieren entrar a tus equipos. Revisa sus datos y acepta o rechaza cada solicitud.
  </p>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>JUGADOR</th>
        <th>NACIMIENTO</th>
        <th>DOCUMENTO</th>
        <th>CONTACTO</th>
        <th>EQUIPO</th>
        <th>FECHA</th>
        <th>ACCIONES</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($solicitudes as $s)
        <tr>
          <td><strong>{{ $s->nombres }} {{ $s->apellidos }}</strong></td>
          <td>{{ $s->anio_nacimiento }}</td>
          <td>{{ $s->tipo_documento }} {{ $s->numero_documento }}</td>
          <td>
            {{ $s->correo }}<br>
            {{ $s->telefono }}
          </td>
          <td>
            {{ $s->equipo->nombre }}<br>
            <small>{{ \App\Models\Equipo::CATEGORIAS[$s->equipo->categoria] ?? ucfirst($s->equipo->categoria) }}</small>
          </td>
          <td>{{ $s->created_at?->format('d/m/Y H:i') }}</td>
          <td>
            <form method="POST" action="{{ route('entrenador.aceptar', $s) }}" class="form-responder" data-accion="aceptar" data-nombre="{{ $s->nombres }} {{ $s->apellidos }}" data-equipo="{{ $s->equipo->nombre }}" style="display:inline;">
              @csrf
              <button type="submit" style="background:#16a34a; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;">Aceptar</button>
            </form>
            <form method="POST" action="{{ route('entrenador.rechazar', $s) }}" class="form-responder" data-accion="rechazar" data-nombre="{{ $s->nombres }} {{ $s->apellidos }}" data-equipo="{{ $s->equipo->nombre }}" style="display:inline;">
              @csrf
              <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;">Rechazar</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center; color:var(--gris);">No tienes solicitudes pendientes.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection

@section('scripts')
<script>
  document.querySelectorAll('.form-responder').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      const aceptar = f.dataset.accion === 'aceptar';

      Swal.fire({
        icon: aceptar ? 'question' : 'warning',
        title: aceptar ? '¿Aceptar jugador?' : '¿Rechazar solicitud?',
        text: aceptar
          ? `${f.dataset.nombre} entrará al equipo ${f.dataset.equipo}.`
          : `Se rechazará la solicitud de ${f.dataset.nombre}.`,
        showCancelButton: true,
        confirmButtonText: aceptar ? 'Sí, aceptar' : 'Sí, rechazar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: aceptar ? '#16a34a' : '#dc2626',
        background: '#11151d',
        color: '#fff'
      }).then((r) => { if (r.isConfirmed) f.submit(); });
    });
  });
</script>
@endsection