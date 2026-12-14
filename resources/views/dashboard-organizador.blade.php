<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>FUTPLAY | Dashboard Organizador</title>
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos-dashboard.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="estructura-dashboard">
    <aside class="menu-lateral-panel">
      <div class="encabezado-menu-lateral">
        <img src="{{ asset('imagenes/logo-futplay.jpg') }}" alt="FUTPLAY">
        <h2>FUTPLAY</h2>
      </div>
      <ul class="lista-opciones-menu">
        <li class="opcion-activa"><a href="/dashboard/organizador">🏆 Mi Panel</a></li>
        <li><a href="/torneos">📋 Gestionar Torneos</a></li>
        <li><a href="/torneos/reporte" target="_blank">📄 Reporte PDF</a></li>
        <li><a href="/">🏠 Volver al Inicio</a></li>
      </ul>
    </aside>

    <main class="contenido-panel-principal">
      <div class="barra-superior-usuario">
        <h1>PANEL DE <span>ORGANIZADOR DE TORNEOS</span></h1>
        <div class="tarjeta-usuario-sesion">
          <span class="etiqueta-rol-usuario">Organizador Oficial</span>
          <strong id="usr-nombre">Cargando...</strong>
          <button id="btn-logout" class="boton-secundario" style="padding: 4px 10px; font-size: 10px; cursor:pointer;">Cerrar Sesión</button>
        </div>
      </div>

      <div class="bloque-seccion-dashboard">
        <h2>BIENVENIDO A TU PANEL</h2>
        <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
          Desde aquí puedes crear y administrar tus torneos de microfútbol. Los datos se guardan en la base de datos.
        </p>
        <a href="/torneos/create" class="boton_final" style="display:inline-block;">+ CREAR TORNEO</a>
        <a href="/torneos" class="boton-secundario" style="display:inline-block; margin-left:10px; color:var(--negro); border-color:var(--negro);">VER MIS TORNEOS</a>
        <a href="/torneos/reporte" target="_blank" class="boton-secundario" style="display:inline-block; margin-left:10px; color:var(--negro); border-color:var(--negro);">REPORTE PDF</a>
      </div>
    </main>
  </div>

  @include('partials.sesion')
  <script src="{{ asset('js/auth.js') }}"></script>
  <script src="{{ asset('js/dashboard-organizador.js') }}"></script>
</body>
</html>