/**
 * Paneles del menú de escritorio. Se abren al pasar el ratón, con clic o con el teclado;
 * se cierran con Escape, al salir, al pulsar fuera o al abrir otro.
 */
export const initCabecera = () => {
    const secciones = [...document.querySelectorAll('.atk-menu [data-panel]')]
    let espera = 0
    let fijado = null // el que se abrió con un clic: no se cierra al apartar el ratón

    const boton = (s) => s.querySelector('button')
    const abierta = () => secciones.find((s) => s.classList.contains('is-open'))

    const abrir = (seccion) => {
        clearTimeout(espera)
        secciones.forEach((s) => {
            s.classList.toggle('is-open', s === seccion)
            boton(s).setAttribute('aria-expanded', String(s === seccion))
        })
        if (fijado !== seccion) fijado = null
    }

    secciones.forEach((seccion) => {
        seccion.addEventListener('pointerenter', (e) => {
            if (e.pointerType !== 'mouse') return
            clearTimeout(espera)
            // Un respiro: cruzar la cabecera de paso no abre nada.
            if (abierta() !== seccion) espera = setTimeout(() => abrir(seccion), abierta() ? 60 : 120)
        })
        seccion.addEventListener('pointerleave', (e) => {
            if (e.pointerType !== 'mouse') return
            clearTimeout(espera)
            if (fijado !== seccion) espera = setTimeout(() => abrir(null), 220)
        })
        seccion.addEventListener('focusout', (e) => {
            if (e.relatedTarget && !seccion.contains(e.relatedTarget) && abierta() === seccion) abrir(null)
        })
        boton(seccion).addEventListener('click', () => {
            if (fijado === seccion) return abrir(null)
            abrir(seccion)
            fijado = seccion
        })
    })

    document.addEventListener('keydown', (e) => {
        const seccion = abierta()
        if (e.key !== 'Escape' || !seccion) return
        const dentro = seccion.contains(document.activeElement)
        abrir(null)
        if (dentro) boton(seccion).focus()
    })
    document.addEventListener('pointerdown', (e) => {
        if (abierta() && !e.target.closest('.atk-menu [data-panel]')) abrir(null)
    })
}
