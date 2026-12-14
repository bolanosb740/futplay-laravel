@extends('layouts.panel')

@section('titulo', $equipo->exists ? 'Editar equipo' : 'Registrar equipo')

@section('encabezado')
  {{ $equipo->exists ? 'EDITAR' : 'REGISTRAR' }} <span>EQUIPO</span>
@endsection

@section('contenido')
@php
  $estiloCampo = 'background:var(--claro); color:var(--negro);';
@endphp

<div class="bloque-seccion-dashboard">
  <h2>{{ $equipo->exists ? 'MODIFICAR DATOS DEL EQUIPO' : 'DATOS DEL NUEVO EQUIPO' }}</h2>

  @if ($errors->any())
    <div style="color:#dc2626; font-size:14px; margin-bottom:15px;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form id="form-equipo" method="POST" action="{{ $equipo->exists ? route('equipos.update', $equipo) : route('equipos.store') }}">
    @csrf
    @if ($equipo->exists)
      @method('PUT')
    @endif

    <h3 style="font-size:18px; color:var(--negro); margin-bottom:10px;">Datos del equipo</h3>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:15px;">
      <div class="campo-formulario">
        <label style="color:var(--negro);">Nombre del Equipo:</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $equipo->nombre) }}" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Categoría:</label>
        <select id="categoria" name="categoria" style="{{ $estiloCampo }}" required>
          <option value="">Selecciona...</option>
          @foreach (\App\Models\Equipo::CATEGORIAS as $valor => $texto)
            <option value="{{ $valor }}" @selected(old('categoria', $equipo->exists ? $equipo->categoria : null) === $valor)>{{ $texto }}</option>
          @endforeach
        </select>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Máximo de Jugadores:</label>
        <input type="text" value="22" style="{{ $estiloCampo }}" disabled>
      </div>
    </div>

    <h3 style="font-size:18px; color:var(--negro); margin:20px 0 10px;">Datos del entrenador</h3>
    <p style="color:var(--gris); font-size:13px; margin-bottom:10px;">Estos datos los verá el organizador del torneo en el que inscribas tu equipo.</p>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:15px;">
      <div class="campo-formulario">
        <label style="color:var(--negro);">Tipo de Documento:</label>
        <select id="tipo_documento" name="entrenador_tipo_documento" style="{{ $estiloCampo }}" required>
          <option value="">Selecciona...</option>
          @foreach (['T.I.', 'C.C.'] as $tipo)
            <option value="{{ $tipo }}" @selected(old('entrenador_tipo_documento', $equipo->entrenador_tipo_documento) === $tipo)>{{ $tipo }}</option>
          @endforeach
        </select>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Número de Documento:</label>
        <input type="text" id="numero_documento" name="entrenador_numero_documento" value="{{ old('entrenador_numero_documento', $equipo->entrenador_numero_documento) }}" placeholder="Solo números" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Correo:</label>
        <input type="email" id="correo" name="entrenador_correo" value="{{ old('entrenador_correo', $equipo->entrenador_correo) }}" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Teléfono:</label>
        <input type="tel" id="telefono" name="entrenador_telefono" value="{{ old('entrenador_telefono', $equipo->entrenador_telefono) }}" placeholder="3001234567" style="{{ $estiloCampo }}" required>
      </div>
    </div>

    <button type="submit" class="boton_final" style="margin-top:20px; border:none; cursor:pointer;">
      {{ $equipo->exists ? 'GUARDAR CAMBIOS' : 'REGISTRAR EQUIPO' }}
    </button>
    <a href="{{ route('equipos.index') }}" class="boton-secundario" style="margin-left:10px; color:var(--negro); border-color:var(--negro);">Cancelar</a>
  </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/validaciones.js') }}"></script>
<script>
  const form = document.getElementById('form-equipo');

  const aviso = (icon, title, text) => Swal.fire({
    icon, title, text, confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const nombre = document.getElementById('nombre').value.trim();
    const categoria = document.getElementById('categoria').value;
    const tipo = document.getElementById('tipo_documento').value;
    const documento = document.getElementById('numero_documento').value.trim();
    const correo = document.getElementById('correo').value.trim();
    const telefono = document.getElementById('telefono').value.trim();

    if (!nombre) return aviso('info', 'Falta el nombre', 'Escribe el nombre del equipo.');
    if (!categoria) return aviso('info', 'Falta la categoría', 'Elige la categoría del equipo.');
    if (!tipo) return aviso('info', 'Falta el tipo de documento', 'Elige T.I. o C.C.');
    if (!/^\d{6,12}$/.test(documento)) return aviso('warning', 'Documento no válido', 'Debe tener entre 6 y 12 dígitos, sin puntos ni letras.');
    if (!FutPlayValidar.regexCorreo.test(correo)) return aviso('warning', 'Correo no válido', 'Revisa el formato del correo.');
    if (!/^\d{10,15}$/.test(telefono)) return aviso('warning', 'Teléfono no válido', 'Debe tener al menos 10 dígitos, solo números.');

    form.submit();
  });
</script>
@endsection