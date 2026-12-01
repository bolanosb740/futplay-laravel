<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de torneos</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
    h1 { font-size: 18px; margin: 0 0 4px 0; color: #0268fb; }
    h3 { margin: 14px 0 6px 0; }
    .sub { color: #555; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    th { background: #0268fb; color: #fff; text-align: left; padding: 6px; font-size: 10px; }
    td { border-bottom: 1px solid #ddd; padding: 6px; vertical-align: top; }
    .resumen td { width: 20%; text-align: center; border: 1px solid #ddd; }
  </style>
</head>
<body>
  <h1>FUTPLAY - Reporte de torneos</h1>
  <div class="sub">
    {{ $esAdmin ? 'Todos los torneos de la plataforma' : 'Mis torneos' }}
    | Generado por {{ $generadoPor }} el {{ $fecha }}
  </div>

  <h3>Resumen por estado</h3>
  <table class="resumen">
    <tr>
      @foreach (['borrador', 'inscripciones', 'en_curso', 'finalizado', 'cancelado'] as $estado)
        <td>
          <strong>{{ $resumen[$estado] ?? 0 }}</strong><br>
          {{ ucfirst(str_replace('_', ' ', $estado)) }}
        </td>
      @endforeach
    </tr>
  </table>

  <h3>Detalle ({{ $torneos->count() }} torneos)</h3>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nombre</th>
        <th>Modalidad</th>
        <th>Ubicación</th>
        <th>Inicio</th>
        <th>Fin</th>
        <th>Cupo</th>
        <th>Estado</th>
        @if ($esAdmin)
          <th>Organizador</th>
        @endif
      </tr>
    </thead>
    <tbody>
      @forelse ($torneos as $i => $t)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $t->nombre }}</td>
          <td>{{ ucfirst(str_replace('_', ' ', $t->modalidad)) }}</td>
          <td>{{ $t->ubicacion ?? '—' }}</td>
          <td>{{ $t->fecha_inicio?->format('d/m/Y') ?? '—' }}</td>
          <td>{{ $t->fecha_fin?->format('d/m/Y') ?? '—' }}</td>
          <td>{{ $t->max_equipos ?? '—' }}</td>
          <td>{{ ucfirst(str_replace('_', ' ', $t->estado)) }}</td>
          @if ($esAdmin)
            <td>{{ $t->organizador?->nombres }} {{ $t->organizador?->apellidos }}</td>
          @endif
        </tr>
      @empty
        <tr>
          <td colspan="9" style="text-align:center;">No hay torneos para mostrar.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>