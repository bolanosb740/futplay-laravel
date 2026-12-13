document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-recuperar');
  if (!form) return;

  const aviso = (icon, title, text) => Swal.fire({
    icon, title, text, confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const correo = document.getElementById('correo').value.trim();

    if (!correo) return aviso('info', 'Falta el correo', 'Escribe tu correo electrónico.');
    if (!FutPlayValidar.regexCorreo.test(correo)) return aviso('warning', 'Correo no válido', 'Revisa el formato del correo.');

    form.submit();
  });
});