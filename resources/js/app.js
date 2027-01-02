import { initCabecera } from './cabecera.js'
import { initPortada } from './portada.js'
import { initLab } from './labs.js'
import { initCita } from './cita.js'
import { initNotas } from './notas.js'
import { initPreguntas } from './preguntas.js'
import './aula.js'

/**
 * Menú móvil.
 *
 * Abre y cierra el overlay a pantalla completa (#mobile-nav), que es una lista
 * aparte y no el <ul> de escritorio encogido. Se cierra con los gestos que la
 * gente espera (Escape, pulsar un enlace) y bloquea el scroll del fondo
 * mientras está abierto.
 *
 * A partir de 1080 px (mismo corte que claro.css) el nav del header es estático y nada de esto aplica: el
 * media query devuelve el control al CSS.
 */
const initPrimaryMenuToggle = () => {
    const mobileNav = document.getElementById('mobile-nav')
    const toggle = document.getElementById('primary-menu-toggle')

    if (!mobileNav || !toggle || toggle.dataset.menuBound === 'true') {
        return
    }

    toggle.dataset.menuBound = 'true'

    const desktopMediaQuery = window.matchMedia('(min-width: 1080px)')

    const isOpen = () => mobileNav.classList.contains('is-open')

    // Dónde empieza la lista. El hueco no se puede fijar en el CSS: el header
    // mide 72 px, pero con la barra de administración de WordPress encima (32 px,
    // fija) empieza más abajo, y el primer ítem quedaba cortado. Se mide al abrir,
    // que además da el valor bueno si la página está desplazada.
    const topGap = () => {
        const header = document.querySelector('#page > header')
        const adminBar = document.getElementById('wpadminbar')
        const bottom = Math.max(
            header ? header.getBoundingClientRect().bottom : 0,
            adminBar ? adminBar.getBoundingClientRect().bottom : 0
        )

        return `${Math.round(bottom) + 24}px`
    }

    const setState = (open) => {
        mobileNav.style.paddingTop = open ? topGap() : ''
        mobileNav.classList.toggle('is-open', open)
        mobileNav.setAttribute('aria-hidden', open ? 'false' : 'true')
        document.documentElement.classList.toggle('menu-open', open)
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false')
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú')
        // El overlay es fixed: sin esto el fondo sigue haciendo scroll detrás.
        document.body.style.overflow = open ? 'hidden' : ''
    }

    // El foco se queda en la hamburguesa a propósito: el overlay va justo
    // después en el DOM, así que el siguiente tabulador ya entra en el menú.
    const close = ({ restoreFocus = false } = {}) => {
        setState(false)
        if (restoreFocus) {
            toggle.focus()
        }
    }

    toggle.addEventListener('click', (event) => {
        event.preventDefault()
        setState(!isOpen())
    })

    // Escape, para quien navegue con teclado.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            close({ restoreFocus: true })
        }
    })

    // Al pulsar un enlace. Importa sobre todo con los que van a un ancla de la
    // misma página, donde no hay recarga que cierre el menú por su cuenta.
    mobileNav.addEventListener('click', (event) => {
        if (event.target.closest('a') && isOpen()) {
            close()
        }
    })

    // Girar el móvil o ensanchar la ventana hasta escritorio con el menú
    // abierto dejaba el scroll bloqueado y el overlay tapando la página.
    desktopMediaQuery.addEventListener('change', (event) => {
        if (event.matches && isOpen()) {
            close()
        }
    })

    setState(false)
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPrimaryMenuToggle, { once: true })
    document.addEventListener('DOMContentLoaded', initCabecera, { once: true })
} else {
    initPrimaryMenuToggle()
    initCabecera()
}

/**
 * Enrutador "¿Por dónde empiezo?".
 *
 * Vive en /empezar/ y dentro de los Labs, así que puede haber más de uno en la
 * página y cada uno lleva su propio estado. Los paneles ya vienen pintados en el
 * HTML: aquí solo se enseña uno y se esconden los demás. Sin JS la página sigue
 * siendo legible (y rastreable), que es por lo que no se renderiza desde
 * JavaScript.
 *
 * Los vídeos se abren aquí dentro. Mandar a YouTube a quien acaba de decirte qué
 * necesita es regalar la visita, y desde el Lab además es sacarlo de la guía que
 * acaba de desbloquear.
 */
const initEnrutador = (raiz) => {
    if (raiz.dataset.enrutadorBound === 'true') {
        return
    }

    raiz.dataset.enrutadorBound = 'true'

    const paneles = new Map()
    raiz.querySelectorAll('[data-panel]').forEach((panel) => paneles.set(panel.dataset.panel, panel))

    const escribeHash = raiz.dataset.hash === '1'
    const historia = []

    // La elección se recuerda entre páginas: quien contesta en /empezar/, deja el
    // correo y entra al Lab, se encontraba las mismas dos preguntas otra vez. Es
    // el mismo truco de localStorage que ya usa el locker del Lab.
    const MEMORIA = 'animatek_camino'

    const recuerda = (nombre) => {
        try {
            if (nombre) {
                localStorage.setItem(MEMORIA, nombre)
            } else {
                localStorage.removeItem(MEMORIA)
            }
        } catch (e) {
            // Ventana privada o almacenamiento bloqueado: se sigue sin memoria.
        }
    }

    const recordado = () => {
        try {
            return localStorage.getItem(MEMORIA)
        } catch (e) {
            return null
        }
    }

    const mostrar = (nombre, { apilar = true } = {}) => {
        const destino = paneles.get(nombre)

        if (!destino) {
            return
        }

        parar()

        const actual = [...paneles.values()].find((panel) => !panel.hidden)

        if (actual && apilar && actual !== destino) {
            historia.push(actual.dataset.panel)
        }

        paneles.forEach((panel) => {
            panel.hidden = panel !== destino
        })

        if (nombre.startsWith('res-')) {
            recuerda(nombre)
        }

        if (escribeHash) {
            // replaceState y no hash directo: el hash llenaría el historial de
            // pasos intermedios y el botón de atrás dejaría de salir de la página.
            history.replaceState(null, '', nombre.startsWith('res-') ? `#${nombre}` : location.pathname)
        }

        const arriba = raiz.getBoundingClientRect().top + window.scrollY - 24
        window.scrollTo({ top: arriba, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })
        // El botón pulsado acaba de esconderse: el foco sigue en el titular nuevo.
        destino.querySelector('[data-titulo]')?.focus({ preventScroll: true })
    }

    // Cada resultado tiene una sola pantalla: el vídeo que se elige en la lista
    // sustituye al anterior, así nada se mueve y nunca suenan dos a la vez.
    const marcar = (bloque, id) => {
        bloque.querySelectorAll('.empezar-video').forEach((boton) => {
            if (boton.dataset.video === id) {
                boton.setAttribute('aria-current', 'true')
            } else {
                boton.removeAttribute('aria-current')
            }
        })
    }

    const parar = () => {
        raiz.querySelectorAll('.empezar-pantalla iframe').forEach((marco) => {
            const portada = marco.parentElement.querySelector('[data-video]')
            marco.remove()
            portada.hidden = false
            marcar(portada.closest('.empezar-videos'), portada.dataset.video)
        })
    }

    const reproducir = (boton) => {
        const id = boton.dataset.video

        if (!/^[\w-]{6,20}$/.test(id || '')) {
            return
        }

        const bloque = boton.closest('.empezar-videos')
        const pantalla = bloque.querySelector('.empezar-pantalla')
        const marco = document.createElement('iframe')

        // nocookie: el vídeo no deja rastro hasta que se pulsa play de verdad.
        marco.src = `https://www.youtube-nocookie.com/embed/${id}?autoplay=1&rel=0`
        marco.title = bloque.querySelector(`.empezar-video[data-video="${id}"] b`).textContent
        marco.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture'
        marco.allowFullscreen = true
        pantalla.querySelector('iframe')?.remove()
        pantalla.querySelector('[data-video]').hidden = true
        pantalla.append(marco)
        marcar(bloque, id)
        // En el móvil la lista va debajo: se sube lo justo para que se vea la pantalla.
        pantalla.scrollIntoView({ block: 'nearest', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })
    }

    raiz.addEventListener('click', (event) => {
        const video = event.target.closest('[data-video]')

        if (video) {
            reproducir(video)
            return
        }

        const opcion = event.target.closest('[data-ir]')

        if (opcion) {
            mostrar(opcion.dataset.ir)
            return
        }

        if (event.target.closest('[data-reiniciar]')) {
            historia.length = 0
            recuerda(null)
            raiz.querySelectorAll('.empezar-memoria').forEach((aviso) => { aviso.hidden = true })
            mostrar('paso-inicio', { apilar: false })
            return
        }

        if (event.target.closest('[data-volver]')) {
            mostrar(historia.pop() || 'paso-inicio', { apilar: false })
        }
    })

    // Entrar directamente a un resultado enlazado desde fuera. También con el
    // hash ya en la página: cambiar de #res-a a #res-b no recarga nada, así que
    // sin esto un segundo enlace en la misma descripción de YouTube no hacía
    // nada al pulsarlo.
    const abrir = (nombre, { avisar = false } = {}) => {
        if (!nombre || !paneles.has(nombre)) {
            return false
        }

        paneles.forEach((panel) => {
            panel.hidden = panel.dataset.panel !== nombre
        })

        parar()

        const aviso = paneles.get(nombre).querySelector('.empezar-memoria')

        if (aviso) {
            aviso.hidden = !avisar
        }

        return true
    }

    const abrirDesdeHash = () => abrir(location.hash.slice(1))

    window.addEventListener('hashchange', abrirDesdeHash)

    // El hash manda sobre lo recordado: si te pasan un enlace a un resultado
    // concreto, es ese y no el que elegiste la semana pasada.
    if (!abrirDesdeHash()) {
        abrir(recordado(), { avisar: true })
    }
}

const initEnrutadores = () => {
    document.querySelectorAll('[data-enrutador]').forEach(initEnrutador)
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEnrutadores, { once: true })
} else {
    initEnrutadores()
}


if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => { initPortada(); initLab(); initCita(); initNotas(); initPreguntas() }, { once: true })
} else {
    initPortada()
    initLab()
    initCita()
    initNotas()
    initPreguntas()
}

// Escuchas de /sample-packs/: suena una cada vez y el audio se baja al pulsar.
{
    const audio = new Audio()
    let actual = null
    const pinta = (suena) => actual?.setAttribute('aria-pressed', suena)

    audio.addEventListener('timeupdate', () => {
        actual.querySelector('i').style.transform = `scaleX(${audio.currentTime / audio.duration || 0})`
    })
    audio.addEventListener('ended', () => pinta(false))

    document.addEventListener('click', (event) => {
        const boton = event.target.closest('[data-escucha]')

        if (!boton) {
            return
        }

        if (boton !== actual) {
            pinta(false)
            actual?.querySelector('i').style.removeProperty('transform')
            actual = boton
            audio.src = boton.dataset.escucha
        } else if (!audio.paused) {
            audio.pause()
            pinta(false)
            return
        }

        pinta(true)
        audio.play().catch(() => pinta(false))
    })
}

// /pago/ sin nada que pagar: en vez del formulario vacío de SureCart, un camino a la tienda.
document.addEventListener('DOMContentLoaded', () => {
    const caja = document.querySelector('[data-pago]');
    const vacio = document.querySelector('[data-pago-vacio]');
    if (!caja || !vacio) return;
    const pintar = (hayAlgo) => { caja.hidden = !hayAlgo; vacio.hidden = hayAlgo; };
    document.addEventListener('scCheckoutUpdated', (e) => {
        const pedido = e.detail?.checkout ?? e.detail?.currentCheckout;
        if (pedido?.line_items && !['paid', 'processing'].includes(pedido.status)) pintar(pedido.line_items.data?.length > 0);
    });
    const busca = new URLSearchParams(location.search);
    const trae = [...busca.keys()].some((k) => /^(line_items|checkout_id|order|redirect_status|sc_checkout|is_surecart)/.test(k));
    let guardado = false;
    try { guardado = Object.keys(localStorage).some((k) => /surecart|sc-checkout/i.test(k)); } catch { guardado = true; }
    if (!trae && !guardado) pintar(false);
});

// Portada de vídeo suelta: YouTube no se carga hasta que se pulsa.
document.addEventListener('click', (e) => {
    const boton = e.target.closest?.('[data-yt]')
    if (!boton || !/^[\w-]{6,20}$/.test(boton.dataset.yt)) return
    const marco = document.createElement('iframe')
    marco.src = `https://www.youtube-nocookie.com/embed/${boton.dataset.yt}?autoplay=1&rel=0`
    marco.title = 'Vídeo del curso'
    marco.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture'
    marco.allowFullscreen = true
    boton.replaceWith(marco)
    marco.focus()
})
