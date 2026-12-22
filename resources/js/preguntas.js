// Pestaña «Preguntas» de la clase: envía por el AJAX de Tutor y vuelve a la misma pestaña con la pregunta puesta.
export function initPreguntas() {
    const form = document.querySelector('[data-preguntas]');
    if (!form) return;
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const boton = form.querySelector('[type=submit]');
        const error = form.querySelector('[role=alert]');
        boton.disabled = true;
        error.textContent = '';
        try {
            const r = await fetch(form.dataset.preguntas, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
            const datos = await r.json();
            if (!r.ok || !datos.success) throw new Error();
            const url = new URL(location.href);
            url.searchParams.set('page_tab', 'preguntas');
            location.replace(url);
        } catch {
            error.textContent = 'No se ha podido enviar. Tu texto sigue aquí: prueba otra vez.';
            boton.disabled = false;
        }
    });
}
