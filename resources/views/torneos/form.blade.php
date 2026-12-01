@extends('layouts.panel')

@section('titulo', $torneo->exists ? 'Editar torneo' : 'Nuevo torneo')

@section('encabezado')
  {{ $torneo->exists ? 'EDITAR' : 'NUEVO' }} <span>TORNEO</span>
@endsection

@section('contenido')
@php
  $estiloCampo = 'background:var(--claro); color:var(--negro);';
  $modalidades = ['futbol_11' => 'Fútbol 11', 'microfutbol' => 'Microfútbol', 'futsal' => 'Futsal', 'otra' => 'Otra'];
  $estados = ['borrador' => 'Borrador', 'inscripciones' => 'Inscripciones abiertas', 'en_curso' => 'En curso', 'finalizado' => 'Finalizado', 'cancelado' => 'Cancelado'];
@endphp

<div class="bloque-seccion-dashboard">
  <h2>{{ $torneo->exists ? 'MODIFICAR DATOS DEL TORNEO' : 'REGISTRAR NUEVO TORNEO' }}</h2>

  @if ($errors->any())
    <div style="color:#dc2626; font-size:14px; margin-bottom:15px;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form id="form-torneo" method="POST" action="{{ $torneo->exists ? route('torneos.update', $torneo) : route('torneos.store') }}">
    @csrf
    @if ($torneo->exists)
      @method('PUT')
    @endif

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:15px;">
      <div class="campo-formulario">
        <label style="color:var(--negro);">Nombre del Torneo:</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $torneo->nombre) }}" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Modalidad:</label>
        <select id="modalidad" name="modalidad" style="{{ $estiloCampo }}" required>
          @foreach ($modalidades as $valor => $texto)
            <option value="{{ $valor }}" @selected(old('modalidad', $torneo->modalidad) === $valor)>{{ $texto }}</option>
          @endforeach
        </select>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Ubicación / Sede:</label>
        <input type="text" id="ubicacion" name="ubicacion" value="{{ old('ubicacion', $torneo->ubicacion) }}" style="{{ $estiloCampo }}">
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Fecha de Inicio:</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $torneo->fecha_inicio?->format('Y-m-d')) }}" style="{{ $estiloCampo }}">
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Fecha de Fin:</label>
        <input type="date" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin', $torneo->fecha_fin?->format('Y-m-d')) }}" style="{{ $estiloCampo }}">
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Cupo Máximo de Equipos:</label>
        <input type="number" id="max_equipos" name="max_equipos" min="2" max="128" value="{{ old('max_equipos', $torneo->max_equipos) }}" style="{{ $estiloCampo }}">
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Premio:</label>
        <input type="text" id="premio" name="premio" value="{{ old('premio', $torneo->premio) }}" style="{{ $estiloCampo }}">
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Estado:</label>
        <select id="estado" name="estado" style="{{ $estiloCampo }}" required>
          @foreach ($estados as $valor => $texto)
            <option value="{{ $valor }}" @selected(old('estado', $torneo->estado) === $valor)>{{ $texto }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="campo-formulario">
      <label style="color:var(--negro);">Descripción (mín. 100 - máx. 500 caracteres):</label>
      <textarea id="descripcion" name="descripcion" rows="3" style="{{ $estiloCampo }} width:100%;" required>{{ old('descripcion', $torneo->descripcion) }}</textarea>
      <small id="contador" style="color:var(--gris);">0 / 500 caracteres</small>
    </div>

    <div class="campo-formulario">
      <label style="color:var(--negro);">Reglamento:</label>
      <textarea id="reglamento" name="reglamento" rows="4" style="{{ $estiloCampo }} width:100%;">{{ old('reglamento', $torneo->reglamento) }}</textarea>
    </div>

    <button type="submit" class="boton_final" style="margin-top:10px; border:none; cursor:pointer;">
      {{ $torneo->exists ? 'GUARDAR CAMBIOS' : 'CREAR TORNEO' }}
    </button>
    <a href="{{ route('torneos.index') }}" class="boton-secundario" style="margin-left:10px; color:var(--negro); border-color:var(--negro);">Cancelar</a>
  </form>
</div>
@endsection

@section('scripts')
<script>
  const form = document.getElementById('form-torneo');
  const desc = document.getElementById('descripcion');
  const contador = document.getElementById('contador');

  const aviso = (icon, title, text) => Swal.fire({
    icon, title, text, confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
  });

  const actualizarContador = () => {
    const n = desc.value.length;
    contador.textContent = n + ' / 500 caracteres';
    contador.style.color = (n < 100 || n > 500) ? 'red' : 'green';
  };
  desc.addEventListener('input', actualizarContador);
  actualizarContador();

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const nombre = document.getElementById('nombre').value.trim();
    const largo = desc.value.trim().length;
    const inicio = document.getElementById('fecha_inicio').value;
    const fin = document.getElementById('fecha_fin').value;
    const cupo = document.getElementById('max_equipos').value;

    if (!nombre) return aviso('info', 'Falta el nombre', 'Escribe el nombre del torneo.');
    if (largo < 100 || largo > 500) return aviso('warning', 'Descripción inválida', 'Debe tener entre 100 y 500 caracteres.');
    if (inicio && fin && fin < inicio) return aviso('warning', 'Fechas inválidas', 'La fecha de fin no puede ser anterior a la de inicio.');
    if (cupo && Number(cupo) < 2) return aviso('warning', 'Cupo inválido', 'El cupo mínimo es de 2 equipos.');

    form.submit();
  });
</script>
@endsection