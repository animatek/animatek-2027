// Ficha de curso: «Ver temario», junto al título. La compra va solo en la caja de Tutor.
const cab = document.querySelector('.atk-curso .tutor-course-details-header');
if (cab) {
    const fila = document.createElement('div');
    fila.className = 'atk-curso__acciones';

    const temario = document.querySelector('.tutor-course-content-title');
    if (temario) {
        const enlace = document.createElement('button');
        enlace.type = 'button';
        enlace.className = 'atk-enlace';
        enlace.textContent = 'Ver temario';
        enlace.addEventListener('click', () => {
            const panel = temario.closest('.tutor-tab-item');
            if (panel && !panel.classList.contains('is-active')) {
                document.querySelector(`[data-tutor-nav-target="${panel.id}"]`)?.click();
            }
            requestAnimationFrame(() => {
                temario.tabIndex = -1;
                temario.focus({ preventScroll: true });
                temario.scrollIntoView({ block: 'start' });
            });
        });
        fila.append(enlace);
    }
    cab.append(fila);
}
