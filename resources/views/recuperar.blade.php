<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FUTPLAY | Recuperar Contraseña</title>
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
      <a href="/login" class="boton-secundario">Volver a Login</a>
    </div>
  </header>

  <main class="contenedor-formulario-login">
    <h2 class="titulo-formulario">RECUPERAR <span>CONTRASEÑA</span></h2>
    <p class="subtitulo-formulario">Escribe tu correo para recuperar el acceso</p>

    <form id="form-recuperar">
      <div class="campo-formulario">
        <label for="correo">Correo Electrónico Registrado:</label>
        <input type="email" id="correo" placeholder="ejemplo@correo.com" required>
      </div>
      <button type="submit" class="boton-ingresar">Enviar Enlace</button>
    </form>

    <div class="enlaces-ayuda">
      <p><a href="/login">Volver al Inicio de Sesión</a></p>
    </div>
  </main>

  <script src="{{ asset('js/validaciones.js') }}"></script>
  @include('partials.sesion') <script src="{{ asset('js/auth.js') }}"></script>
  <script src="{{ asset('js/recuperar.js') }}"></script>
</body>
</html>