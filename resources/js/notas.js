/** Notas de la clase (inc/animatek-notas.php). El reproductor lo deja Tutor en window.TutorLessonPlayer. */
const reloj = s => [s >= 3600 ? Math.floor(s / 3600) : null, s >= 3600 ? String(Math.floor(s / 60) % 60).padStart(2, '0') : Math.floor(s / 60), String(Math.floor(s) % 60).padStart(2, '0')].filter(x => x !== null).join(':');

// Tutor avisa de que hay reproductor antes de que sepa la duración, y hasta entonces ignora los saltos.
const irA = (segundos, intentos = 50) => {
  const video = window.TutorLessonPlayer;
  if (!video?.duration) return intentos && setTimeout(irA, 200, segundos, intentos - 1);
  video.currentTime = segundos;
  document.querySelector('.tutor-lesson-video-wrapper')?.scrollIntoView({ block: 'center' });
  Promise.resolve(video.play()).catch(() => {});
};

export const initNotas = () => {
  const caja = document.querySelector('[data-notas]');
  if (!caja) return;
  const form = caja.querySelector('form'), texto = form.querySelector('textarea'), lista = caja.querySelector('ul');
  const error = caja.querySelector('.atk-notas__error'), marca = caja.querySelector('.atk-notas__minuto');
  let minuto = null;

  const pide = async (ruta, metodo, datos) => {
    const r = await fetch(caja.dataset.url + ruta, { method: metodo, headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': caja.dataset.nonce }, body: datos && JSON.stringify(datos) });
    const respuesta = await r.json().catch(() => ({}));
    if (!r.ok) throw new Error(r.status === 403 && respuesta.code !== 'sin_acceso' ? 'La sesión ha caducado. Copia la nota, recarga la página y prueba otra vez.' : respuesta.message || 'No se ha podido guardar. Prueba otra vez.');
    return respuesta;
  };
  const hacer = async (boton, tarea) => {
    error.textContent = '';
    boton.disabled = true;
    try { await tarea(); } catch (e) { error.textContent = e instanceof TypeError ? 'No hay conexión. Prueba otra vez.' : e.message; }
    boton.disabled = false;
  };

  // El minuto es el del momento en que se empieza a escribir, no el de guardar.
  texto.addEventListener('focus', () => {
    const video = window.TutorLessonPlayer;
    if (texto.value || !video) return;
    minuto = Math.floor(video.currentTime || 0);
    marca.querySelector('strong').textContent = reloj(minuto);
    marca.hidden = false;
  });

  form.addEventListener('submit', e => {
    e.preventDefault();
    hacer(form.querySelector('[type=submit]'), async () => {
      const conMinuto = !marca.hidden && marca.querySelector('input').checked;
      lista.innerHTML = (await pide('', 'POST', { clase: caja.dataset.notas, texto: texto.value, minuto: conMinuto ? minuto : null })).lista;
      texto.value = '';
      marca.hidden = true;
    });
  });

  lista.addEventListener('click', e => {
    const boton = e.target.closest('button'), nota = e.target.closest('[data-nota]');
    if (!boton || !nota) return;
    if (boton.dataset.minuto) return irA(Number(boton.dataset.minuto));
    if ('notaBorrar' in boton.dataset && confirm('¿Borrar esta nota?')) hacer(boton, async () => { await pide('/' + nota.dataset.nota, 'DELETE'); nota.remove(); });
    if ('notaEditar' in boton.dataset) {
      const campo = nota.querySelector('.atk-apunte__texto'), abierta = campo.querySelector('textarea');
      if (abierta) return hacer(boton, async () => { lista.innerHTML = (await pide('/' + nota.dataset.nota, 'POST', { texto: abierta.value })).lista; });
      const area = Object.assign(document.createElement('textarea'), { value: campo.innerText, rows: 4, maxLength: texto.maxLength });
      area.setAttribute('aria-label', 'Texto de la nota');
      campo.replaceChildren(area);
      boton.textContent = 'Guardar';
      area.focus();
    }
  });

  // Desde «Mis notas» se llega con ?minuto=.
  const pedido = Number(new URLSearchParams(location.search).get('minuto'));
  if (pedido > 0) irA(pedido);
};
