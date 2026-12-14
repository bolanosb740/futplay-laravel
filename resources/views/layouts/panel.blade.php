<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>FUTPLAY | @yield('titulo')</title>
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  <link rel="stylesheet" href="{{ asset('css/estilos-dashboard.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  @php
    $rol = (int) auth()->user()->rol_id;
  @endphp
  <div class="estructura-dashboard">
    <aside class="menu-lateral-panel">
      <div class="encabezado-menu-lateral">
        <img src="{{ asset('imagenes/logo-futplay.jpg') }}" alt="FUTPLAY">
        <h2>FUTPLAY</h2>
      </div>
      <ul class="lista-opciones-menu">
        @if ($rol === 4)
          <li class="{{ request()->is('equipos*') ? 'opcion-activa' : '' }}"><a href="/equipos">⚽ Mis Equipos</a></li>
          <li class="{{ request()->is('entrenador/torneos*') ? 'opcion-activa' : '' }}"><a href="/entrenador/torneos">🏆 Torneos Disponibles</a></li>
          <li class="{{ request()->is('entrenador/solicitudes*') ? 'opcion-activa' : '' }}"><a href="/entrenador/solicitudes">📩 Solicitudes</a></li>
          <li class="{{ request()->is('entrenador/jugadores*') ? 'opcion-activa' : '' }}"><a href="/entrenador/jugadores">👥 Mis Jugadores</a></li>
        @elseif ($rol === 5)
          <li class="{{ request()->is('jugador/equipos*') ? 'opcion-activa' : '' }}"><a href="/jugador/equipos">🔎 Buscar Equipos</a></li>
          <li class="{{ request()->is('jugador/solicitudes*') ? 'opcion-activa' : '' }}"><a href="/jugador/solicitudes">📩 Mis Solicitudes</a></li>
        @else
          <li class="{{ request()->is('torneos*') ? 'opcion-activa' : '' }}"><a href="/torneos">🏆 Torneos</a></li>
          <li><a href="{{ $rol === 1 ? '/dashboard/admin' : '/dashboard/organizador' }}">⬅️ Volver al Panel</a></li>
        @endif
        <li><a href="/">🏠 Volver al Inicio</a></li>
      </ul>
    </aside>

    <main class="contenido-panel-principal">
      <div class="barra-superior-usuario">
        <h1>@yield('encabezado')</h1>
        <div class="tarjeta-usuario-sesion">
          @if ($rol === 4)
            <span class="etiqueta-rol-usuario">Director Técnico</span>
          @elseif ($rol === 5)
            <span class="etiqueta-rol-usuario">Jugador</span>
          @endif
          <strong>{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</strong>
          <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="boton-secundario" style="padding:4px 10px; font-size:10px; cursor:pointer;">Cerrar Sesión</button>
          </form>
        </div>
      </div>

      @if (session('exito'))
        <div class="bloque-seccion-dashboard" style="color:#16a34a;">{{ session('exito') }}</div>
      @endif
      @if (session('error'))
        <div class="bloque-seccion-dashboard" style="color:#dc2626;">{{ session('error') }}</div>
      @endif

      @yield('contenido')
    </main>
  </div>

  @yield('scripts')
</body>
</html>