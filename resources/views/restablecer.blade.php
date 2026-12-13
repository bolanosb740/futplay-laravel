<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>FUTPLAY | Nueva Contraseña</title>
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos-dashboard.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="pagina-autenticacion">
  <header class="barra-navegacion">
    <div class="logo">
      <a href="/"><img src="{{ asset('imagenes/logo-futplay.jpg') }}" alt="FUTPLAY"></a>
    </div>
    <div>
      <a href="/login" class="boton-secundario">Volver a Login</a>
    </div>
  </header>

  <main class="contenedor-formulario-login">
    <h2 class="titulo-formulario">NUEVA <span>CONTRASEÑA</span></h2>
    <p class="subtitulo-formulario">Escribe tu nueva contraseña</p>

    <form id="form-restablecer" method="POST" action="/restablecer">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <input type="hidden" name="correo" value="{{ old('correo', $correo) }}">

      @if ($errors->any())
        <div class="campo-formulario" style="color:#f87171; font-size:14px;">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <div class="campo-formulario">
        <label for="password">Nueva Contraseña:</label>
        <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres, Mayús y Núm" required>
      </div>
      <div class="campo-formulario">
        <label for="confirmar">Confirmar Contraseña:</label>
        <input type="password" id="confirmar" name="password_confirmation" placeholder="Repite la contraseña" required>
      </div>
      <button type="submit" class="boton-ingresar">Guardar Contraseña</button>
    </form>
  </main>

  <script src="{{ asset('js/validaciones.js') }}"></script>
  <script src="{{ asset('js/restablecer.js') }}"></script>
</body>
</html>