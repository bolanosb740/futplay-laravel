<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FUTPLAY | Iniciar Sesión</title>
  <meta name="csrf-token" content="{{ csrf_token() }}"> <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos-dashboard.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="pagina-autenticacion">
  <header class="barra-navegacion">
    <div class="logo">
      <a href="/"><img src="{{ asset('imagenes/logo-futplay.jpg') }}" alt="FUTPLAY"></a>
    </div>
    <div>
      <a href="/" class="boton-secundario">Volver al Inicio</a>
    </div>
  </header>

  <main class="contenedor-formulario-login">
    <h2 class="titulo-formulario">INGRESO A <span>FUTPLAY</span></h2>
    <p class="subtitulo-formulario">Ingresa tu correo y contraseña para acceder</p>
    
    <form id="form-login" method="POST" action="/login">
  @csrf

  @if (session('exito'))
    <div class="campo-formulario" style="color:#4ade80; font-size:14px;">{{ session('exito') }}</div>
  @endif

  @if ($errors->any())
    <div class="campo-formulario" style="color:#f87171; font-size:14px;">
      @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
  @endif

  <div class="campo-formulario">
    <label for="correo">Correo Electrónico:</label>
    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" required>
  </div>
  <div class="campo-formulario">
    <label for="contrasena">Contraseña:</label>
    <input type="password" id="contrasena" name="password" placeholder="••••••••" required>
  </div>
  <button type="submit" class="boton-ingresar">Iniciar Sesión</button>
</form>

    <div class="enlaces-ayuda">
      <p><a href="/recuperar">¿Olvidaste tu contraseña?</a></p>
      <p style="margin-top:8px;">¿No tienes cuenta? <a href="/registro">Regístrate aquí</a></p>
    </div>
  </main>

  <script src="{{ asset('js/validaciones.js') }}"></script>
  @include('partials.sesion') <script src="{{ asset('js/auth.js') }}"></script>
  <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>