/**
 * Paneles del menú de escritorio. Con ratón se abren al pasar por encima y el clic va a la página.
 * Con el dedo, el primer toque abre y el segundo va a la página. Con teclado, el botón de al lado.
 * Se cierran con Escape, al salir, al pulsar fuera o al abrir otro.
 */
export const initCabecera = () => {
    const secciones = [...document.querySelectorAll('.atk-menu [data-panel]')]
    let espera = 0
    let conRaton = true

    const boton = (s) => s.querySelector('button')
    const abierta = () => secciones.find((s) => s.classList.contains('is-open'))

    const abrir = (seccion) => {
        clearTimeout(espera)
        secciones.forEach((s) => {
            s.classList.toggle('is-open', s === seccion)
            boton(s).setAttribute('aria-expanded', String(s === seccion))
        })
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
            espera = setTimeout(() => abrir(null), 220)
        })
        seccion.addEventListener('focusout', (e) => {
            if (e.relatedTarget && !seccion.contains(e.relatedTarget) && abierta() === seccion) abrir(null)
        })
        boton(seccion).addEventListener('click', () => abrir(abierta() === seccion ? null : seccion))

        const titulo = seccion.querySelector('.atk-menu__boton')
        titulo.addEventListener('pointerdown', (e) => { conRaton = e.pointerType === 'mouse' })
        titulo.addEventListener('click', (e) => {
            // detail 0: lo ha pulsado el teclado.
            if (conRaton || !e.detail || abierta() === seccion) return
            e.preventDefault()
            abrir(seccion)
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
