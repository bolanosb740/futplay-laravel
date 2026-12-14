@extends('layouts.panel')

@section('titulo', 'Solicitar ingreso')

@section('encabezado')
  SOLICITAR <span>INGRESO</span>
@endsection

@section('contenido')
@php
  $estiloCampo = 'background:var(--claro); color:var(--negro);';
  $anioMax = now()->year - 5;
@endphp

<div class="bloque-seccion-dashboard">
  <h2>{{ strtoupper($equipo->nombre) }} - {{ strtoupper(\App\Models\Equipo::CATEGORIAS[$equipo->categoria] ?? $equipo->categoria) }}</h2>
  <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
    Completa tus datos. El entrenador los verá para decidir si te acepta en el equipo.
  </p>

  @if ($errors->any())
    <div style="color:#dc2626; font-size:14px; margin-bottom:15px;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form id="form-solicitud" method="POST" action="{{ route('jugador.enviar', $equipo) }}">
    @csrf

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:15px;">
      <div class="campo-formulario">
        <label style="color:var(--negro);">Nombres:</label>
        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $datos->nombres) }}" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $datos->apellidos) }}" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Año de Nacimiento:</label>
        <input type="number" id="anio_nacimiento" name="anio_nacimiento" min="1940" max="{{ $anioMax }}" value="{{ old('anio_nacimiento', $datos->anio_nacimiento) }}" placeholder="Ej. 2008" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Tipo de Documento:</label>
        <select id="tipo_documento" name="tipo_documento" style="{{ $estiloCampo }}" required>
          <option value="">Selecciona...</option>
          @foreach (['T.I.', 'C.C.'] as $tipo)
            <option value="{{ $tipo }}" @selected(old('tipo_documento', $datos->tipo_documento) === $tipo)>{{ $tipo }}</option>
          @endforeach
        </select>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Número de Documento:</label>
        <input type="text" id="numero_documento" name="numero_documento" value="{{ old('numero_documento', $datos->numero_documento) }}" placeholder="Solo números" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Correo:</label>
        <input type="email" id="correo" name="correo" value="{{ old('correo', $datos->correo) }}" style="{{ $estiloCampo }}" required>
      </div>

      <div class="campo-formulario">
        <label style="color:var(--negro);">Teléfono:</label>
        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $datos->telefono) }}" placeholder="3001234567" style="{{ $estiloCampo }}" required>
      </div>
    </div>

    <button type="submit" class="boton_final" style="margin-top:20px; border:none; cursor:pointer;">ENVIAR SOLICITUD</button>
    <a href="{{ route('jugador.equipos') }}" class="boton-secundario" style="margin-left:10px; color:var(--negro); border-color:var(--negro);">Cancelar</a>
  </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/validaciones.js') }}"></script>
<script>
  const form = document.getElementById('form-solicitud');
  const anioMax = {{ $anioMax }};

  const aviso = (icon, title, text) => Swal.fire({
    icon, title, text, confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const nombres = document.getElementById('nombres').value.trim();
    const apellidos = document.getElementById('apellidos').value.trim();
    const anio = Number(document.getElementById('anio_nacimiento').value);
    const tipo = document.getElementById('tipo_documento').value;
    const documento = document.getElementById('numero_documento').value.trim();
    const correo = document.getElementById('correo').value.trim();
    const telefono = document.getElementById('telefono').value.trim();

    if (!nombres || !apellidos) return aviso('info', 'Faltan datos', 'Escribe tus nombres y apellidos.');
    if (!Number.isInteger(anio) || anio < 1940 || anio > anioMax) return aviso('warning', 'Año no válido', `Escribe un año de nacimiento entre 1940 y ${anioMax}.`);
    if (!tipo) return aviso('info', 'Falta el tipo de documento', 'Elige T.I. o C.C.');
    if (!/^\d{6,12}$/.test(documento)) return aviso('warning', 'Documento no válido', 'Debe tener entre 6 y 12 dígitos, sin puntos ni letras.');
    if (!FutPlayValidar.regexCorreo.test(correo)) return aviso('warning', 'Correo no válido', 'Revisa el formato del correo.');
    if (!/^\d{10,15}$/.test(telefono)) return aviso('warning', 'Teléfono no válido', 'Debe tener al menos 10 dígitos, solo números.');

    form.submit();
  });
</script>
@endsection