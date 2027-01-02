/**
 * El índice de una guía de Labs llega hecho del servidor (inc/animatek-labs.php). Con la guía
 * cerrada, cada enlace lleva al formulario que la abre.
 */
export const initLab = () => {
    const guia = document.getElementById('locked-content')

    document.getElementById('lab-indice')?.addEventListener('click', (e) => {
        if (e.target.closest('a') && guia?.classList.contains('pointer-events-none')) {
            e.preventDefault()
            document.getElementById('locker-gate')?.scrollIntoView({ block: 'center' })
            document.getElementById('EMAIL')?.focus({ preventScroll: true })
        }
    })
}
