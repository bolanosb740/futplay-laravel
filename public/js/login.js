document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-login');
  if (!form) return;

  const aviso = (icon, title, text) => Swal.fire({
    icon, title, text, confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const correo = document.getElementById('correo').value.trim();
    const contrasena = document.getElementById('contrasena').value;

    if (!correo || !contrasena) return aviso('info', 'Faltan datos', 'Escribe tu correo y tu contraseña.');
    if (!FutPlayValidar.regexCorreo.test(correo)) return aviso('warning', 'Correo no válido', 'Revisa el formato del correo.');

    form.submit();
  });
});