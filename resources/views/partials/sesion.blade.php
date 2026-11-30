@auth
@php
  $rolNombre = \Illuminate\Support\Facades\DB::table('roles')->where('id', auth()->user()->rol_id)->value('nombre');
  $rolCodigo = $rolNombre === 'administrador' ? 'admin' : $rolNombre;
@endphp
<script>
  sessionStorage.setItem('futplay_sesion_activa_v2', JSON.stringify({
    nombre: @json(auth()->user()->nombres . ' ' . auth()->user()->apellidos),
    correo: @json(auth()->user()->correo),
    rol: @json($rolNombre),
    rolCodigo: @json($rolCodigo)
  }));
</script>
@endauth