<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FUTPLAY | Registro de Usuario</title>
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
    <h2 class="titulo-formulario">CREAR <span>CUENTA</span></h2>
    <p class="subtitulo-formulario">Regístrate en la plataforma oficial de microfútbol</p>
    
    <form id="form-registro" method="POST" action="/registro">
  @csrf

  @if ($errors->any())
    <div class="campo-formulario" style="color:#f87171; font-size:14px;">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="campo-formulario">
    <label for="nombres">Nombres:</label>
    <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" placeholder="Tus nombres" required>
  </div>
  <div class="campo-formulario">
    <label for="apellidos">Apellidos:</label>
    <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" placeholder="Tus apellidos" required>
  </div>
  <div class="campo-formulario">
    <label for="correo">Correo Electrónico:</label>
    <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com" required>
  </div>
  <div class="campo-formulario">
    <label for="telefono">Teléfono / Celular:</label>
    <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="3001234567" required>
  </div>
  <div class="campo-formulario">
    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres, Mayús y Núm" required>
    <button type="button" class="boton-ojo" onclick="alternarVerContrasena('password', this)">👁️</button>
  </div>
  <div class="campo-formulario">
    <label for="confirmar">Confirmar Contraseña:</label>
    <input type="password" id="confirmar" name="password_confirmation" placeholder="Repite la contraseña" required>
    <button type="button" class="boton-ojo" onclick="alternarVerContrasena('confirmar', this)">👁️</button>
  </div>
  <div class="campo-formulario">
    <label for="rol">Tipo de Usuario / Rol:</label>
    <select id="rol" name="rol" required>
      <option value="">Selecciona un rol...</option>
      <option value="jugador" @selected(old('rol') == 'jugador')>Jugador / Cliente</option>
      <option value="organizador" @selected(old('rol') == 'organizador')>Organizador de Torneos</option>
      <option value="arbitro" @selected(old('rol') == 'arbitro')>Árbitro</option>
      <option value="entrenador" @selected(old('rol') == 'entrenador')>Entrenador / Director Técnico</option>
    </select>
  </div>
  <button type="submit" class="boton-ingresar">Crear Cuenta</button>
</form>

    <div class="enlaces-ayuda">
      <p>¿Ya tienes cuenta? <a href="/login">Inicia sesión aquí</a></p>
    </div>
  </main>

  <script src="{{ asset('js/validaciones.js') }}"></script>
  @include('partials.sesion') <script src="{{ asset('js/auth.js') }}"></script>
  <script src="{{ asset('js/registro.js') }}"></script>
</body>
</html>