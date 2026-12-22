/** Formulario de cita: envía sin salir de la página. Sin JavaScript funciona igual, con recarga. */
export const initCita = () => {
  const caja = document.getElementById('cita');
  const form = caja?.querySelector('form');
  if (!form) return;
  const error = form.querySelector('.atk-cita__error'), boton = form.querySelector('button');
  if (form.elements.zona) form.elements.zona.value = Intl.DateTimeFormat().resolvedOptions().timeZone || '';

  form.addEventListener('submit', async e => {
    e.preventDefault();
    error.textContent = '';
    const datos = new FormData(form), texto = boton.textContent;
    boton.disabled = true;
    boton.textContent = 'Enviando…';
    try {
      const r = await fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      const { ok, mensaje } = await r.json();
      if (!ok) throw new Error(mensaje || '');
      form.hidden = true;
      caja.querySelector('.atk-cita__hecho').hidden = false;
      caja.focus();
    } catch (fallo) {
      error.textContent = fallo.name === 'Error' && fallo.message ? fallo.message : 'No se ha podido enviar. Prueba otra vez o escríbeme por correo.';
    }
    boton.disabled = false;
    boton.textContent = texto;
  });
};
