@extends('layouts.panel')

@section('titulo', 'Equipos inscritos')

@section('encabezado')
  EQUIPOS <span>INSCRITOS</span>
@endsection

@section('contenido')
<div class="bloque-seccion-dashboard">
  <h2>{{ strtoupper($torneo->nombre) }}</h2>
  <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
    Estos son los equipos inscritos en el torneo, con los datos de su entrenador. Puedes expulsar a un equipo si es necesario.
  </p>

  <a href="{{ route('torneos.index') }}" class="boton-secundario" style="display:inline-block; margin-bottom:15px; color:var(--negro); border-color:var(--negro);">← Volver a los torneos</a>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>EQUIPO</th>
        <th>CATEGORÍA</th>
        <th>JUGADORES</th>
        <th>ENTRENADOR</th>
        <th>CONTACTO</th>
        <th>INSCRIPCIÓN</th>
        <th>ESTADO</th>
        <th>ACCIONES</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($inscripciones as $i)
        @php $e = $i->equipo; @endphp
        <tr>
          <td><strong>{{ $e->nombre }}</strong></td>
          <td>{{ \App\Models\Equipo::CATEGORIAS[$e->categoria] ?? ucfirst($e->categoria) }}</td>
          <td>{{ $jugadores[$e->id] ?? 0 }} / {{ $e->max_jugadores }}</td>
          <td>
            {{ $e->entrenador?->nombres }} {{ $e->entrenador?->apellidos }}<br>
            {{ $e->entrenador_tipo_documento }} {{ $e->entrenador_numero_documento }}
          </td>
          <td>
            {{ $e->entrenador_correo }}<br>
            {{ $e->entrenador_telefono }}
          </td>
          <td>{{ $i->fecha_inscripcion?->format('d/m/Y H:i') }}</td>
          <td>
            <span class="badge-status {{ $i->estado === 'aceptada' ? 'badge-activo' : 'badge-inactivo' }}">
              {{ $i->estado === 'aceptada' ? 'Inscrito' : ($i->estado === 'rechazada' ? 'Expulsado' : ucfirst($i->estado)) }}
            </span>
          </td>
          <td>
            @if ($i->estado === 'aceptada')
              <form method="POST" action="{{ route('torneos.expulsar', [$torneo, $i]) }}" class="form-expulsar" data-equipo="{{ $e->nombre }}" style="display:inline;">
                @csrf
                <input type="hidden" name="motivo" value="">
                <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;">Expulsar</button>
              </form>
            @else
              <small style="color:var(--gris);">{{ $i->observaciones }}</small>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center; color:var(--gris);">Todavía no hay equipos inscritos en este torneo.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection

@section('scripts')
<script>
  document.querySelectorAll('.form-expulsar').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      Swal.fire({
        icon: 'warning',
        title: '¿Expulsar equipo?',
        text: `Se expulsará a ${f.dataset.equipo} del torneo y no podrá volver a inscribirse.`,
        input: 'text',
        inputPlaceholder: 'Motivo (opcional)',
        inputAttributes: { maxlength: 450 },
        showCancelButton: true,
        confirmButtonText: 'Sí, expulsar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc2626',
        background: '#11151d',
        color: '#fff'
      }).then((r) => {
        if (r.isConfirmed) {
          f.querySelector('input[name="motivo"]').value = r.value || '';
          f.submit();
        }
      });
    });
  });
</script>
@endsection