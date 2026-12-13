<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>FUTPLAY | Dashboard Administrador General</title>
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
        <li class="opcion-activa"><a href="#usuarios">👥 Gestión de Usuarios</a></li>
        <li><a href="/torneos">🏆 Control Total de Torneos</a></li>
        <li><a href="#posiciones">📊 Posiciones y Tarjetas</a></li>
        <li><a href="#entrenadores">🎒 Inventario y Convocatorias</a></li>
        <li><a href="/">🏠 Volver al Inicio</a></li>
      </ul>
    </aside>

    <main class="contenido-panel-principal">
      <div class="barra-superior-usuario">
        <h1>PANEL DE <span>ADMINISTRACIÓN GENERAL</span></h1>
        <div class="tarjeta-usuario-sesion">
          <span class="etiqueta-rol-usuario" style="background:#dc2626;">Super Admin</span>
          <strong id="usr-nombre">Cargando...</strong>
          <button id="btn-logout" class="boton-secundario" style="padding: 4px 10px; font-size: 10px; cursor:pointer;">Cerrar Sesión</button>
        </div>
      </div>

      @if (session('exito'))
        <div class="bloque-seccion-dashboard" style="color:#16a34a;">{{ session('exito') }}</div>
      @endif
      @if (session('error'))
        <div class="bloque-seccion-dashboard" style="color:#dc2626;">{{ session('error') }}</div>
      @endif

      <!-- SECCIÓN 1: USUARIOS (desde la base de datos) -->
      <div class="bloque-seccion-dashboard" id="usuarios">
        <h2>GESTIÓN Y CONTROL TOTAL DE USUARIOS REGISTRADOS</h2>
        <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">Administra todos los usuarios del sistema (Jugadores, Organizadores, Árbitros, Entrenadores):</p>

        <table class="tabla-datos-sena">
          <thead>
            <tr>
              <th>NOMBRE</th>
              <th>CORREO</th>
              <th>TELÉFONO</th>
              <th>ROL / PERFIL</th>
              <th>ACCIONES</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($usuarios as $u)
              <tr>
                <td><strong>{{ $u->nombres }} {{ $u->apellidos }}</strong></td>
                <td>{{ $u->correo }}</td>
                <td>{{ $u->telefono ?? 'N/A' }}</td>
                <td><span class="estado-placa estado-aceptado">{{ ucfirst($roles[$u->rol_id] ?? 'sin rol') }}</span></td>
                <td>
                  @if ((int) $u->rol_id !== 1)
                    <form method="POST" action="/admin/usuarios/{{ $u->id }}" class="form-eliminar-usuario" data-nombre="{{ $u->nombres }} {{ $u->apellidos }}" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer; font-size:11px;">Eliminar</button>
                    </form>
                  @else
                    <span style="color:var(--gris); font-size:11px;">Admin Protegido</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align:center; color:var(--gris);">No hay usuarios registrados.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- SECCIÓN 2: TORNEOS (CRUD con base de datos) -->
      <div class="bloque-seccion-dashboard" id="torneos">
        <h2>CONTROL TOTAL DE TORNEOS</h2>
        <p style="color:var(--gris); margin-bottom:15px; font-size:14px;">
          Como administrador puedes ver, crear, editar y eliminar los torneos de todos los organizadores. Los datos se guardan en la base de datos.
        </p>
        <a href="/torneos" class="boton_final" style="display:inline-block;">GESTIONAR TORNEOS</a>
        <a href="/torneos/create" class="boton-secundario" style="display:inline-block; margin-left:10px; color:var(--negro); border-color:var(--negro);">+ NUEVO TORNEO</a>
        <a href="/torneos/reporte" target="_blank" class="boton-secundario" style="display:inline-block; margin-left:10px; color:var(--negro); border-color:var(--negro);">REPORTE PDF</a>
      </div>

      <!-- SECCIÓN 3: POSICIONES Y TARJETAS -->
      <div class="bloque-seccion-dashboard" id="posiciones">
        <h2>TABLAS DE POSICIONES Y SANCIÓN DE TARJETAS</h2>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
          <div>
            <h3 style="font-size:18px; color:var(--negro); margin-bottom:10px;">Tabla de Posiciones Global</h3>
            <table class="tabla-datos-sena">
              <thead>
                <tr>
                  <th>EQUIPO</th>
                  <th>PJ</th>
                  <th>PTS</th>
                  <th>ELIMINAR</th>
                </tr>
              </thead>
              <tbody id="tabla-posiciones-admin"></tbody>
            </table>
          </div>

          <div>
            <h3 style="font-size:18px; color:var(--negro); margin-bottom:10px;">Planilla Disciplinaria General</h3>
            <table class="tabla-datos-sena">
              <thead>
                <tr>
                  <th>JUGADOR</th>
                  <th>EQUIPO</th>
                  <th>SANCIÓN</th>
                  <th>BORRAR</th>
                </tr>
              </thead>
              <tbody id="tabla-tarjetas-admin"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- SECCIÓN 4: INVENTARIO E INVITACIONES -->
      <div class="bloque-seccion-dashboard" id="entrenadores">
        <h2>INVENTARIO DE IMPLEMENTOS Y CONVOCATORIAS DE ENTRENAMIENTO</h2>

        <form id="form-inv-admin" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap:12px; margin-bottom:20px;">
          @foreach (['balones' => 'Balones', 'conos' => 'Conos', 'platillos' => 'Platillos', 'setas' => 'Setas', 'escaleras' => 'Escaleras', 'vallas' => 'Vallas', 'petos' => 'Petos'] as $clave => $texto)
            <div class="campo-formulario">
              <label style="color:var(--negro);">{{ $texto }}:</label>
              <input type="number" id="adm-{{ $clave }}" style="background:var(--claro); color:var(--negro);">
            </div>
          @endforeach
        </form>
        <button form="form-inv-admin" type="submit" class="boton_final" style="border:none; cursor:pointer;">ACTUALIZAR INVENTARIO GENERAL</button>

        <h3 style="font-size:18px; color:var(--negro); margin-top:25px; margin-bottom:10px;">Historial de Invitaciones a Entrenamientos</h3>
        <table class="tabla-datos-sena">
          <thead>
            <tr>
              <th>JUGADOR</th>
              <th>CORREO</th>
              <th>FECHA Y LUGAR</th>
              <th>ACCIONES</th>
            </tr>
          </thead>
          <tbody id="tabla-invitaciones-admin"></tbody>
        </table>
      </div>
    </main>
  </div>

  @include('partials.sesion')
  <script src="{{ asset('js/auth.js') }}"></script>
  <script src="{{ asset('js/dashboard-admin.js') }}"></script>
</body>
</html>