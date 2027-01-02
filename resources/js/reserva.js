/**
 * El calendario de «Mis clases»: pide los huecos libres, se elige día, luego hora, y se confirma.
 * Las horas salen en la zona del alumno; el servidor solo maneja marcas de tiempo.
 */
export const initReserva = () => {
    const raiz = document.querySelector('[data-reserva]')
    const llamar = async (ruta, datos) => {
        const r = await fetch(raiz.dataset.api + ruta, {
            method: datos ? 'POST' : 'GET',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': raiz.dataset.nonce },
            body: datos && JSON.stringify(datos),
        })
        const json = await r.json().catch(() => ({}))
        if (!r.ok) throw new Error(json.message || 'No ha salido bien. Recarga la página y prueba otra vez.')
        return json
    }

    if (!raiz) return

    document.querySelectorAll('[data-anular]').forEach((boton) => boton.addEventListener('click', async () => {
        if (!window.confirm('¿Anulo esta clase? Las horas vuelven a tu bono.')) return
        boton.disabled = true
        try {
            await llamar('clase/anular', { inicio: Number(boton.dataset.anular) })
            location.assign(location.pathname)
        } catch (e) {
            window.alert(e.message)
            boton.disabled = false
        }
    }))

    const caja = raiz.querySelector('[data-calendario]')
    const abrir = document.querySelector('[data-pedir-dia]')
    if (!caja || !abrir) return

    const fecha = (d, o) => new Intl.DateTimeFormat('es-ES', o).format(d)
    const clave = (d) => `${d.getFullYear()}-${d.getMonth()}-${d.getDate()}`
    const crear = (tipo, clase, texto, padre) => {
        const e = document.createElement(tipo)
        if (clase) e.className = clase
        if (texto !== undefined) e.textContent = texto
        padre?.append(e)
        return e
    }
    const mayuscula = (t) => t.charAt(0).toUpperCase() + t.slice(1)
    let porDia = new Map()
    let mes
    let dia = null
    let hora = null

    const pintar = (foco) => {
        caja.replaceChildren()
        const todos = [...porDia.values()].flat()
        const izquierda = crear('div', 'atk-cal__mes', undefined, caja)
        const cab = crear('div', 'atk-cal__cab', undefined, izquierda)
        const mover = (n, nombre, flecha) => {
            const b = crear('button', '', flecha, cab)
            const otro = new Date(mes.getFullYear(), mes.getMonth() + n, 1)
            b.type = 'button'
            b.setAttribute('aria-label', nombre)
            b.disabled = !todos.some((d) => (n < 0 ? d < mes : d >= otro))
            b.addEventListener('click', () => { mes = otro; dia = hora = null; pintar() })
        }
        mover(-1, 'Mes anterior', '‹')
        crear('strong', '', mayuscula(fecha(mes, { month: 'long', year: 'numeric' })), cab).setAttribute('aria-live', 'polite')
        mover(1, 'Mes siguiente', '›')

        const rejilla = crear('div', 'atk-cal__rejilla', undefined, izquierda)
        ;['L', 'M', 'X', 'J', 'V', 'S', 'D'].forEach((l) => crear('span', 'atk-cal__letra', l, rejilla).setAttribute('aria-hidden', 'true'))
        const ultimo = new Date(mes.getFullYear(), mes.getMonth() + 1, 0).getDate()
        for (let n = 1; n <= ultimo; n++) {
            const d = new Date(mes.getFullYear(), mes.getMonth(), n)
            const libres = porDia.get(clave(d))
            const e = crear(libres ? 'button' : 'span', 'atk-cal__dia', String(n), rejilla)
            if (n === 1) e.style.gridColumnStart = ((d.getDay() + 6) % 7) + 1
            if (!libres) continue
            e.type = 'button'
            e.setAttribute('aria-label', `${fecha(d, { weekday: 'long', day: 'numeric', month: 'long' })}, ${libres.length} ${libres.length === 1 ? 'hora libre' : 'horas libres'}`)
            e.setAttribute('aria-pressed', String(dia === clave(d)))
            e.addEventListener('click', () => { dia = clave(d); hora = null; pintar('horas') })
        }

        const derecha = crear('div', 'atk-cal__horas', undefined, caja)
        const elegidas = dia && porDia.get(dia)
        const titulo = crear('p', 'atk-cal__titulo', elegidas ? mayuscula(fecha(elegidas[0], { weekday: 'long', day: 'numeric', month: 'long' })) : 'Elige un día', derecha)
        titulo.tabIndex = -1
        const zona = Intl.DateTimeFormat().resolvedOptions().timeZone
        if (!elegidas) {
            crear('p', 'atk-cal__nota', 'Los días en azul tienen horas libres.', derecha)
            return
        }
        crear('p', 'atk-cal__nota', zona === 'Europe/Madrid' ? 'Hora de España' : `En tu hora (${zona.replace(/_/g, ' ')})`, derecha)
        const lista = crear('div', 'atk-cal__lista', undefined, derecha)
        elegidas.forEach((d) => {
            const b = crear('button', '', fecha(d, { hour: '2-digit', minute: '2-digit' }), lista)
            b.type = 'button'
            b.setAttribute('aria-pressed', String(hora === d))
            b.addEventListener('click', () => { hora = d; pintar('confirmar') })
        })
        const aviso = crear('p', 'atk-cal__aviso', '', derecha)
        aviso.setAttribute('role', 'alert')
        if (hora) {
            const ok = crear('button', 'atk-boton', `Reservar a las ${fecha(hora, { hour: '2-digit', minute: '2-digit' })}`, derecha)
            ok.type = 'button'
            ok.addEventListener('click', async () => {
                ok.disabled = true
                ok.textContent = 'Reservando…'
                try {
                    await llamar('clase/reservar', { inicio: hora.getTime() / 1000 })
                    location.assign(`${location.pathname}?reservada=1`)
                } catch (e) {
                    await cargar().catch(() => {})
                    hora = null
                    if (!porDia.has(dia)) dia = null
                    pintar()
                    const sitio = caja.querySelector('.atk-cal__aviso') || crear('p', 'atk-cal__aviso', '', caja.querySelector('.atk-cal__horas'))
                    sitio.setAttribute('role', 'alert')
                    sitio.textContent = e.message
                }
            })
            if (foco === 'confirmar') ok.focus()
        } else if (foco === 'horas') {
            titulo.focus({ preventScroll: true })
            titulo.scrollIntoView({ block: 'nearest' })
        }
    }

    const cargar = async () => {
        porDia = new Map()
        ;(await llamar('huecos')).forEach((t) => {
            const d = new Date(t * 1000)
            porDia.set(clave(d), [...(porDia.get(clave(d)) || []), d])
        })
    }

    abrir.addEventListener('click', async (e) => {
        e.preventDefault()
        raiz.hidden = false
        raiz.scrollIntoView({ block: 'nearest' })
        caja.textContent = 'Buscando huecos…'
        try {
            await cargar()
            const primero = [...porDia.values()][0]?.[0]
            if (!primero) {
                caja.textContent = 'Ahora mismo no quedan huecos libres. Escríbeme y buscamos uno.'
                return
            }
            mes = new Date(primero.getFullYear(), primero.getMonth(), 1)
            pintar()
            raiz.scrollIntoView({ block: 'nearest' })
        } catch (error) {
            caja.textContent = error.message
        }
    })
}
