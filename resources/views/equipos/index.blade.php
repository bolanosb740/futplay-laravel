@extends('layouts.panel')

@section('titulo', 'Mis equipos')

@section('encabezado')
  PANEL DEL <span>DIRECTOR TÉCNICO</span>
@endsection

@section('contenido')
<div class="bloque-seccion-dashboard">
  <h2>MIS EQUIPOS</h2>
  <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
    Registra un equipo por categoría. Cada equipo puede tener hasta 22 jugadores.
  </p>

  <a href="{{ route('equipos.create') }}" class="boton_final" style="display:inline-block; margin-bottom:15px;">+ REGISTRAR EQUIPO</a>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>EQUIPO</th>
        <th>CATEGORÍA</th>
        <th>JUGADORES</th>
        <th>DATOS DEL ENTRENADOR</th>
        <th>ACCIONES</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($equipos as $e)
        <tr>
          <td><strong>{{ $e->nombre }}</strong></td>
          <td>{{ \App\Models\Equipo::CATEGORIAS[$e->categoria] ?? ucfirst($e->categoria) }}</td>
          <td>{{ $jugadores[$e->id] ?? 0 }} / {{ $e->max_jugadores }}</td>
          <td>
            {{ $e->entrenador_tipo_documento }} {{ $e->entrenador_numero_documento }}<br>
            {{ $e->entrenador_correo }}<br>
            {{ $e->entrenador_telefono }}
          </td>
          <td>
            <a href="{{ route('equipos.edit', $e) }}" class="boton-secundario" style="padding:4px 8px; font-size:11px; color:var(--negro); border-color:var(--negro);">Editar</a>
            <form method="POST" action="{{ route('equipos.destroy', $e) }}" class="form-eliminar" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;">Eliminar</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center; color:var(--gris);">Todavía no has registrado ningún equipo.</td>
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
        title: '¿Eliminar equipo?',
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