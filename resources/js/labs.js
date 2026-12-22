/**
 * El índice de una guía de Labs. Sale de los títulos de las secciones, así que no hay que
 * mantenerlo a mano. Con la guía cerrada, cada enlace lleva al formulario que la abre.
 */
export const initLab = () => {
    const indice = document.getElementById('lab-indice')
    const guia = document.getElementById('locked-content')

    if (!indice || !guia) {
        return
    }

    const lista = indice.querySelector('ol')

    guia.querySelectorAll('section[id^="seccion-"] h2, section#descargas h2, article:not([data-sin-indice]) h2').forEach((titulo, n) => {
        const destino = titulo.closest('section[id], article')
        destino.id ||= `parte-${n + 1}`

        // El número va en un <span> dentro del título; el índice ya numera.
        const texto = [...titulo.childNodes].filter((x) => x.nodeType === 3).map((x) => x.textContent).join(' ').trim()
        const enlace = document.createElement('a')
        enlace.href = `#${destino.id}`
        enlace.textContent = texto || titulo.textContent.trim()
        enlace.addEventListener('click', (e) => {
            if (guia.classList.contains('pointer-events-none')) {
                e.preventDefault()
                document.getElementById('locker-gate')?.scrollIntoView({ behavior: 'smooth', block: 'center' })
                document.getElementById('EMAIL')?.focus({ preventScroll: true })
            }
        })
        const li = document.createElement('li')
        li.append(enlace)
        lista.append(li)
    })

    indice.hidden = !lista.children.length
}
