document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('form-restablecer');
  if (!form) return;

  const aviso = (icon, title, text) => Swal.fire({
    icon, title, text, confirmButtonColor: '#0268fb', background: '#11151d', color: '#fff'
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const pass = document.getElementById('password').value;
    const confirma = document.getElementById('confirmar').value;

    const faltas = FutPlayValidar.erroresContrasena(pass);
    if (faltas.length) return aviso('warning', 'Contraseña débil', `Te falta: ${faltas.join(', ')}.`);
    if (pass !== confirma) return aviso('error', 'Las contraseñas no coinciden', 'Escríbela de nuevo igual en ambos campos.');

    form.submit();
  });
});