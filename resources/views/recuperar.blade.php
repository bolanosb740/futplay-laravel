<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>FUTPLAY | Recuperar Contraseña</title>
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
    <h2 class="titulo-formulario">RECUPERAR <span>CONTRASEÑA</span></h2>
    <p class="subtitulo-formulario">Escribe tu correo para recibir un enlace de recuperación</p>

    <form id="form-recuperar" method="POST" action="/recuperar">
      @csrf

      @if (session('estado'))
        <div class="campo-formulario" style="color:#4ade80; font-size:14px;">{{ session('estado') }}</div>
      @endif

      @if ($errors->any())
        <div class="campo-formulario" style="color:#f87171; font-size:14px;">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <div class="campo-formulario">
        <label for="correo">Correo Electrónico Registrado:</label>
        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" required>
      </div>
      <button type="submit" class="boton-ingresar">Enviar Enlace</button>
    </form>

    <div class="enlaces-ayuda">
      <p><a href="/login">Volver al Inicio de Sesión</a></p>
    </div>
  </main>

  <script src="{{ asset('js/validaciones.js') }}"></script>
  <script src="{{ asset('js/recuperar.js') }}"></script>
</body>
</html>