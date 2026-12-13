document.addEventListener('DOMContentLoaded', () => {
  const usuario = FutPlayAuth.requerirSesion('admin');
  if (!usuario) return;

  document.getElementById('usr-nombre').textContent = usuario.nombre || usuario.correo;
  document.getElementById('btn-logout').addEventListener('click', () => FutPlayAuth.cerrarSesion());

  // Confirmación antes de eliminar un usuario (se elimina en la base de datos)
  document.querySelectorAll('.form-eliminar-usuario').forEach((f) => {
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      Swal.fire({
        icon: 'warning',
        title: '¿Eliminar usuario?',
        text: `Se eliminará a ${f.dataset.nombre}. Esta acción no se puede deshacer.`,
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc2626'
      }).then((r) => { if (r.isConfirmed) f.submit(); });
    });
  });

  // Render Posiciones & Tarjetas
  const renderPosicionesAdmin = () => {
    const lista = FutPlayAuth.obtenerPosiciones();
    const tbody = document.getElementById('tabla-posiciones-admin');
    tbody.innerHTML = lista.map((p, idx) => `
      <tr>
        <td><strong>${p.equipo}</strong></td>
        <td>${p.pj}</td>
        <td><strong style="color:var(--azul);">${p.pts}</strong></td>
        <td><button onclick="eliminarPosicionAdmin(${idx})" style="color:red; background:none; border:none; cursor:pointer; font-weight:bold;">[X]</button></td>
      </tr>
    `).join('');
  };

  window.eliminarPosicionAdmin = (idx) => {
    const lista = FutPlayAuth.obtenerPosiciones();
    lista.splice(idx, 1);
    FutPlayAuth.guardarPosiciones(lista);
    renderPosicionesAdmin();
  };

  const renderTarjetasAdmin = () => {
    const lista = FutPlayAuth.obtenerTarjetas();
    const tbody = document.getElementById('tabla-tarjetas-admin');
    tbody.innerHTML = lista.map((t, idx) => `
      <tr>
        <td><strong>${t.jugador}</strong></td>
        <td>${t.equipo}</td>
        <td><span class="sancion-${t.tipo}">${t.tipo.toUpperCase()}</span></td>
        <td><button onclick="eliminarTarjetaAdmin(${idx})" style="color:red; background:none; border:none; cursor:pointer; font-weight:bold;">[X]</button></td>
      </tr>
    `).join('');
  };

  window.eliminarTarjetaAdmin = (idx) => {
    const lista = FutPlayAuth.obtenerTarjetas();
    lista.splice(idx, 1);
    FutPlayAuth.guardarTarjetas(lista);
    renderTarjetasAdmin();
  };

  // Inventario & Invitaciones
  const cargarInventarioAdmin = () => {
    const inv = FutPlayAuth.obtenerInventario();
    document.getElementById('adm-balones').value = inv.balones || 0;
    document.getElementById('adm-conos').value = inv.conos || 0;
    document.getElementById('adm-platillos').value = inv.platillos || 0;
    document.getElementById('adm-setas').value = inv.setas || 0;
    document.getElementById('adm-escaleras').value = inv.escaleras || 0;
    document.getElementById('adm-vallas').value = inv.vallas || 0;
    document.getElementById('adm-petos').value = inv.petos || 0;
  };

  document.getElementById('form-inv-admin').addEventListener('submit', (e) => {
    e.preventDefault();
    const inv = {
      balones: parseInt(document.getElementById('adm-balones').value) || 0,
      conos: parseInt(document.getElementById('adm-conos').value) || 0,
      platillos: parseInt(document.getElementById('adm-platillos').value) || 0,
      setas: parseInt(document.getElementById('adm-setas').value) || 0,
      escaleras: parseInt(document.getElementById('adm-escaleras').value) || 0,
      vallas: parseInt(document.getElementById('adm-vallas').value) || 0,
      petos: parseInt(document.getElementById('adm-petos').value) || 0
    };
    FutPlayAuth.guardarInventario(inv);
    Swal.fire({ icon: 'success', title: 'Inventario Actualizado', text: 'Inventario global modificado por Administrador.', confirmButtonColor: '#0268fb' });
  });

  const renderInvitacionesAdmin = () => {
    const lista = FutPlayAuth.obtenerInvitaciones();
    const tbody = document.getElementById('tabla-invitaciones-admin');
    tbody.innerHTML = lista.map((i, idx) => `
      <tr>
        <td><strong>${i.nombre}</strong></td>
        <td>${i.correo}</td>
        <td>${i.fecha} @ ${i.lugar}</td>
        <td><button onclick="eliminarInvitacionAdmin(${idx})" style="color:red; background:none; border:none; cursor:pointer; font-weight:bold;">[Cancelar]</button></td>
      </tr>
    `).join('');
  };

  window.eliminarInvitacionAdmin = (idx) => {
    const lista = FutPlayAuth.obtenerInvitaciones();
    lista.splice(idx, 1);
    FutPlayAuth.guardarInvitaciones(lista);
    renderInvitacionesAdmin();
  };

  renderPosicionesAdmin();
  renderTarjetasAdmin();
  cargarInventarioAdmin();
  renderInvitacionesAdmin();
});