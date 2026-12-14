@extends('layouts.panel')

@section('titulo', 'Torneos disponibles')

@section('encabezado')
  TORNEOS <span>DISPONIBLES</span>
@endsection

@section('contenido')
@php
  $etiquetas = ['aceptada' => 'Inscrito', 'rechazada' => 'Expulsado', 'pendiente' => 'Pendiente', 'retirada' => 'Retirado'];
@endphp

<div class="bloque-seccion-dashboard">
  <h2>TORNEOS CON INSCRIPCIONES ABIERTAS</h2>
  <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
    Elige el equipo con el que quieres participar. Solo puedes inscribir un equipo tuyo por torneo.
  </p>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>TORNEO</th>
        <th>MODALIDAD</th>
        <th>UBICACIÓN</th>
        <th>FECHAS</th>
        <th>EQUIPOS</th>
        <th>INSCRIPCIÓN</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($torneos as $t)
        @php
          $mia = $inscripcionPorTorneo->get($t->id);
          $inscritos = $aceptadas[$t->id] ?? 0;
          $lleno = $t->max_equipos !== null && $inscritos >= $t->max_equipos;
        @endphp
        <tr>
          <td>
            <strong>{{ $t->nombre }}</strong>
            @if ($t->premio)
              <br><small>Premio: {{ $t->premio }}</small>
            @endif
          </td>
          <td>{{ ucfirst(str_replace('_', ' ', $t->modalidad)) }}</td>
          <td>{{ $t->ubicacion ?? '—' }}</td>
          <td>{{ $t->fecha_inicio?->format('d/m/Y') ?? '—' }} al {{ $t->fecha_fin?->format('d/m/Y') ?? '—' }}</td>
          <td>{{ $inscritos }} / {{ $t->max_equipos ?? '∞' }}</td>
          <td>
            @if ($mia)
              <strong>{{ $etiquetas[$mia->estado] ?? $mia->estado }}</strong>: {{ $mia->equipo->nombre }}
            @elseif ($lleno)
              <span style="color:var(--gris);">Cupo completo</span>
            @elseif ($misEquipos->isEmpty())
              <a href="{{ route('equipos.create') }}">Primero registra un equipo</a>
            @else
              <form method="POST" action="{{ route('torneos.inscribir', $t) }}" class="form-inscribir" data-torneo="{{ $t->nombre }}">
                @csrf
                <select name="equipo_id" required style="background:var(--claro); color:var(--negro); padding:4px;">
                  <option value="">Elige un equipo...</option>
                  @foreach ($misEquipos as $e)
                    <option value="{{ $e->id }}">{{ $e->nombre }} ({{ \App\Models\Equipo::CATEGORIAS[$e->categoria] ?? $e->categoria }})</option>
                  @endforeach
                </select>
                <button type="submit" class="boton_final" style="border:none; cursor:pointer; padding:5px 10px; font-size:11px;">INSCRIBIR</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" style="text-align:center; color:var(--gris);">No hay torneos con inscripciones abiertas por ahora.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="bloque-seccion-dashboard">
  <h2>MIS INSCRIPCIONES</h2>

  <table class="tabla-datos-sena">
    <thead>
      <tr>
        <th>TORNEO</th>
        <th>EQUIPO</th>
        <th>FECHA</th>
        <th>ESTADO</th>
        <th>OBSERVACIONES</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($misInscripciones as $i)
        <tr>
          <td><strong>{{ $i->torneo->nombre }}</strong></td>
          <td>{{ $i->equipo->nombre }}</td>
          <td>{{ $i->fecha_inscripcion?->format('d/m/Y H:i') }}</td>
          <td>
            <span class="badge-status {{ $i->estado === 'aceptada' ? 'badge-activo' : 'badge-inactivo' }}">
              {{ $etiquetas[$i->estado] ?? $i->estado }}
            </span>
          </td>
          <td>{{ $i->observaciones ?? '—' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center; color:var(--gris);">Todavía no has inscrito ningún equipo.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection

@section('scripts')
<script>
  document.querySelectorAll('.form-inscribir').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      const select = f.querySelector('select');

      if (!select.value) {
        return Swal.fire({
          icon: 'info', title: 'Elige un equipo', text: 'Selecciona el equipo que quieres inscribir.',
          confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
        });
      }

      const equipo = select.options[select.selectedIndex].text;
      Swal.fire({
        icon: 'question',
        title: '¿Inscribir equipo?',
        text: `Vas a inscribir a ${equipo} en ${f.dataset.torneo}.`,
        showCancelButton: true,
        confirmButtonText: 'Sí, inscribir',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#0268fb',
        background: '#11151d',
        color: '#fff'
      }).then((r) => { if (r.isConfirmed) f.submit(); });
    });
  });
</script>
@endsection