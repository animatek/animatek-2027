/**
 * El rack del dibujo de la portada, que suena de verdad: audio/rack.wasm lleva el motor del ATEK303 y el
 * filtro FILTERTEK (resources/wasm/). El audio no se descarga hasta pulsar play.
 */
const SVG = 'http://www.w3.org/2000/svg';
// Medidas sobre rack.webp (840 x 594). El orden es el de los mandos en rack.cpp. x, y, r: el aro. tx, ty, tr: la cara
// de la tapa, que por la perspectiva no está centrada en él; la raya gira sobre ella y la sombra se queda quieta.
const MANDOS = [
  { id: 'cutoff', nombre: 'Corte', x: 127.7, y: 162.9, r: 23.8, tx: 124.7, ty: 158.5, tr: 18, color: '#333', v: .3 },
  { id: 'reso', nombre: 'Resonancia', x: 250, y: 162.9, r: 24.2, tx: 247.4, ty: 158.7, tr: 18, color: '#383838', v: .82 },
  { id: 'envmod', nombre: 'Envolvente', x: 125.9, y: 275.5, r: 23.8, tx: 124.1, ty: 272.9, tr: 17.9, color: '#2f2f2f', v: .8 },
  { id: 'decay', nombre: 'Caída', x: 245.6, y: 275.9, r: 23.8, tx: 243.8, ty: 273.1, tr: 17.9, color: '#333', v: .4 },
  { id: 'acento', nombre: 'Acento', x: 121.4, y: 381.2, r: 23.3, tx: 120, ty: 378.8, tr: 17.8, color: '#2b292a', v: .7 },
  { id: 'afina', nombre: 'Afinación', x: 242.6, y: 382.7, r: 23.6, tx: 240.8, ty: 380.6, tr: 17.9, color: '#30302f', v: .5 },
  { id: 'ft-cutoff', nombre: 'Corte de FILTERTEK', x: 637.8, y: 97.2, r: 34.9, tx: 634.2, ty: 92.6, tr: 27, color: '#2a2a2a', v: .85 },
  { id: 'ft-res', nombre: 'Resonancia de FILTERTEK', x: 590.1, y: 201.4, r: 24.2, tx: 587.6, ty: 198, tr: 18, color: '#302f30', v: .2 },
];
// [nota MIDI, 1 = acento + 2 = slide]. Los acentos caen en los golpes del anillo azul de ECLIPSE (5/16).
const LINEAS = [
  [[33,1],[33,0],[45,2],[33,0],[36,1],[0,0],[33,0],[45,3],[43,0],[33,0],[31,3],[33,0],[33,0],[48,3],[45,0],[33,0]],
  [[29,1],[41,2],[29,0],[29,0],[32,3],[41,0],[0,0],[39,1],[29,0],[29,2],[53,1],[41,0],[0,0],[36,3],[39,0],[29,0]],
  [[36,3],[48,0],[36,0],[0,0],[36,1],[39,2],[43,0],[48,1],[36,0],[0,0],[60,3],[48,0],[34,0],[36,1],[0,0],[46,2]],
];
const VUELTA = 286;
const grados = v => (v - .5) * VUELTA;

function crear(tipo, atributos, padre) {
  const nodo = document.createElementNS(SVG, tipo);
  Object.entries(atributos).forEach(([k, v]) => nodo.setAttribute(k, v));
  return padre.appendChild(nodo);
}

function arco(x, y, r, a, b) {
  const p = g => { const t = (g - 90) * Math.PI / 180; return `${(x + r * Math.cos(t)).toFixed(2)} ${(y + r * Math.sin(t)).toFixed(2)}`; };
  return `M${p(a)}A${r} ${r} 0 ${b - a > 180 ? 1 : 0} 1 ${p(b)}`;
}

export function initRack() {
  const caja = document.querySelector('.atk-rack');
  if (!caja) return;
  const $ = selector => document.querySelector(selector);
  const play = $('#play'), ajustes = $('#settings'), controles = $('#controls'), volumen = $('#vol'), estado = $('#status');
  const lienzo = $('#wave'), otra = $('#otra');
  const svg = crear('svg', { viewBox: '0 0 840 594' }, caja);
  let contexto, motor, salida, analizador, cargando, sonando = false, linea = 0, cuadro, inicio = 0;

  // ---- Dibujo: se tapan el arco y la raya de la foto y se pintan encima los que se mueven
  MANDOS.forEach((m, i) => {
    const g = m.g = crear('g', { class: 'atk-mando', role: 'slider', tabindex: 0, 'aria-label': m.nombre, 'aria-valuemin': 0, 'aria-valuemax': 100 }, svg);
    const grueso = m.tr / 4.3;
    const raya = (desde, hasta, atributos, padre) => crear('line', { x1: m.tx, x2: m.tx, y1: m.ty - m.tr * desde, y2: m.ty - m.tr * hasta, 'stroke-linecap': 'round', ...atributos }, padre);
    raya(.1, .87, { stroke: m.color, 'stroke-width': m.tr * .3, transform: `rotate(3 ${m.tx} ${m.ty})` }, g);
    crear('circle', { cx: m.tx, cy: m.ty, r: m.tr * .8, fill: m.color }, g);
    crear('path', { d: arco(m.x, m.y, m.r, -VUELTA / 2 - 1, 4), fill: 'none', stroke: '#77787a', 'stroke-width': grueso + .6 }, g);
    m.arco = crear('path', { fill: 'none', stroke: '#2670f5', 'stroke-width': grueso + .6 }, g);
    m.tapa = crear('g', {}, g);
    raya(.2, .88, { stroke: '#f1f1f1', 'stroke-width': m.tr * .13 }, m.tapa);
    crear('circle', { class: 'atk-mando__foco', cx: m.x, cy: m.y, r: m.r + 5 }, g);
    m.defecto = m.v;
    m.deslizador = document.getElementById('m-' + m.id);

    const tocar = v => { m.tocado = true; poner(i, v); };
    let desde;
    g.addEventListener('pointerdown', e => { e.preventDefault(); g.focus({ preventScroll: true }); g.setPointerCapture(e.pointerId); desde = { x: e.clientX, y: e.clientY, v: m.v }; m.tocado = true; });
    g.addEventListener('pointermove', e => { if (desde) tocar(desde.v + (desde.y - e.clientY + e.clientX - desde.x) / 180); });
    ['pointerup', 'pointercancel'].forEach(t => g.addEventListener(t, () => { desde = null; }));
    g.addEventListener('dblclick', () => tocar(m.defecto));
    g.addEventListener('keydown', e => {
      const salto = { ArrowUp: .03, ArrowRight: .03, ArrowDown: -.03, ArrowLeft: -.03, PageUp: .15, PageDown: -.15, Home: -1, End: 1 }[e.key];
      if (salto) { e.preventDefault(); tocar(m.v + salto); }
    });
    m.deslizador?.addEventListener('input', () => tocar(m.deslizador.value / 100));
  });

  // La pantalla de FILTERTEK, con su curva real
  crear('rect', { x: 551.5, y: 236.5, width: 164, height: 55.5, rx: 2, fill: '#0b0d12' }, svg);
  const curva = crear('path', { fill: 'none', stroke: '#1f6bff', 'stroke-width': 2 }, svg);
  function dibujarCurva() {
    const fc = 330 * 2 ** ((MANDOS[6].v * 127 - 60) / 12), q = 1.8 * (1 - MANDOS[7].v) ** 1.6 + .06;
    let d = '';
    for (let x = 0; x <= 160; x += 2) {
      const w = 20 * 1000 ** (x / 160) / fc;
      const db = -20 * Math.log10(Math.max((1 - w * w) ** 2 + (q * w) ** 2, 1e-6));
      d += (x ? 'L' : 'M') + (553.5 + x) + ' ' + Math.min(288, Math.max(239, 262 - db * .75)).toFixed(1);
    }
    curva.setAttribute('d', d);
  }

  // Los anillos de ECLIPSE y los tres LED del ATEK303
  const luz = (x, y, r, fill) => crear('circle', { cx: x, cy: y, r, fill, class: 'atk-luz' }, svg);
  const anilloA = luz(0, 0, 7.5, '#fff'), anilloB = luz(0, 0, 7.5, '#ffb52e');
  const led = [luz(163.3, 102.3, 6.5, '#7fe9ff'), luz(216, 102, 6.5, '#ff5a5a'), luz(267.4, 101.7, 6.5, '#7fe9ff')];
  function marcar(paso) {
    const girar = (nodo, n, rx, ry) => {
      const a = paso / n * 2 * Math.PI;
      nodo.setAttribute('cx', 418 + rx * Math.sin(a));
      nodo.setAttribute('cy', 176.8 - ry * Math.cos(a));
      nodo.style.opacity = paso < 0 ? 0 : .95;
    };
    girar(anilloA, 16, 71, 68);
    girar(anilloB, 8, 49.3, 47);
    const [nota, marca] = paso < 0 ? [0, 0] : LINEAS[linea][paso];
    [nota, nota && marca & 1, nota && marca & 2].forEach((si, i) => { led[i].style.opacity = si ? 1 : 0; });
  }

  function poner(i, valor) {
    const m = MANDOS[i], v = m.v = Math.min(1, Math.max(0, valor));
    m.tapa.setAttribute('transform', `rotate(${grados(v) + 2} ${m.tx} ${m.ty})`);
    m.arco.setAttribute('d', v > .004 ? arco(m.x, m.y, m.r, -VUELTA / 2, grados(v)) : '');
    m.g.setAttribute('aria-valuenow', Math.round(v * 100));
    if (m.deslizador) m.deslizador.value = v * 100;
    motor?.port.postMessage({ mando: [i, v] });
    if (i > 5) dibujarCurva();
  }

  // ---- Onda: la salida real del rack
  const pincel = lienzo.getContext('2d');
  const datos = new Float32Array(2048);
  function onda() {
    const ancho = lienzo.width = lienzo.clientWidth * devicePixelRatio, alto = lienzo.height = lienzo.clientHeight * devicePixelRatio;
    let corte = 0;
    if (sonando) {
      analizador.getFloatTimeDomainData(datos);
      while (corte < 1023 && !(datos[corte] <= 0 && datos[corte + 1] > 0)) corte++;
      if (corte === 1023) corte = 0;
    }
    pincel.strokeStyle = getComputedStyle(play).backgroundColor;
    pincel.lineWidth = 2.5 * devicePixelRatio;
    pincel.lineJoin = 'round';
    pincel.beginPath();
    for (let x = 0; x <= 300; x++) {
      const t = x % 75 / 75;
      const y = sonando ? datos[corte + Math.round(x * 3.4)] * 2.6 : (.55 - t) * .7 + Math.exp(-t * 5) * Math.sin(t * 38) * .75;
      pincel.lineTo(x / 300 * ancho, alto / 2 * (1 - Math.max(-.94, Math.min(.94, y))));
    }
    pincel.stroke();
  }

  const quieto = matchMedia('(prefers-reduced-motion: reduce)').matches;
  function animar() {
    // El corte se abre y se cierra solo, en 8 compases, hasta que alguien lo toca.
    if (!MANDOS[0].tocado && !quieto) poner(0, .4 - .28 * Math.cos((contexto.currentTime - inicio) / 14.77 * 2 * Math.PI));
    onda();
    cuadro = requestAnimationFrame(animar);
  }

  // ---- Transporte
  const nivel = () => (volumen.value / 100) ** 1.5 * 4.5;
  async function cargar() {
    const ruta = caja.dataset.audio;
    contexto = new (window.AudioContext || window.webkitAudioContext)();
    const [wasm] = await Promise.all([
      fetch(ruta + 'rack.wasm?v=' + caja.dataset.v).then(r => { if (!r.ok) throw new Error(r.status); return r.arrayBuffer(); }),
      contexto.audioWorklet.addModule(ruta + 'rack-worklet.js?v=' + caja.dataset.v),
    ]);
    motor = new AudioWorkletNode(contexto, 'animatek-rack', { numberOfInputs: 0, outputChannelCount: [2], processorOptions: { wasm, mandos: MANDOS.map(m => m.v) } });
    motor.port.onmessage = ({ data }) => { if (sonando) marcar(data); };
    motor.port.postMessage({ linea: LINEAS[linea] });
    salida = contexto.createGain();
    salida.gain.value = 0;
    analizador = contexto.createAnalyser();
    const tope = contexto.createDynamicsCompressor();
    tope.threshold.value = -6;
    tope.ratio.value = 12;
    motor.connect(analizador);
    motor.connect(salida).connect(tope).connect(contexto.destination);
  }

  function parar() {
    if (!sonando) return;
    sonando = false;
    cancelAnimationFrame(cuadro);
    salida.gain.setTargetAtTime(0, contexto.currentTime, .01);
    motor.port.postMessage({ rodar: 0 });
    setTimeout(() => { if (!sonando) contexto.suspend(); }, 120);
    play.setAttribute('aria-pressed', 'false');
    play.setAttribute('aria-label', 'Tocar el rack');
    marcar(-1);
    onda();
  }

  play.onclick = async () => {
    if (sonando) return parar();
    if (cargando) return;
    cargando = true;
    estado.textContent = '';
    try {
      if (!motor) await cargar();
      await contexto.resume();
      sonando = true;
      inicio = contexto.currentTime;
      motor.port.postMessage({ rodar: 1 });
      salida.gain.setTargetAtTime(nivel(), contexto.currentTime, .01);
      play.setAttribute('aria-pressed', 'true');
      play.setAttribute('aria-label', 'Parar el rack');
      animar();
    } catch {
      contexto?.close();
      contexto = motor = null;
      estado.textContent = 'No se ha podido abrir el audio en este navegador.';
    }
    cargando = false;
  };
  otra.onclick = () => {
    linea = (linea + 1) % LINEAS.length;
    motor?.port.postMessage({ linea: LINEAS[linea] });
    if (!sonando) play.click();
  };
  volumen.addEventListener('input', () => { if (sonando) salida.gain.setTargetAtTime(nivel(), contexto.currentTime, .02); });
  ajustes.onclick = () => {
    controles.hidden = !controles.hidden;
    ajustes.setAttribute('aria-expanded', String(!controles.hidden));
  };
  document.addEventListener('visibilitychange', () => { if (document.hidden) parar(); });
  window.addEventListener('pagehide', parar);
  window.addEventListener('resize', () => { if (!sonando) onda(); });

  MANDOS.forEach((m, i) => poner(i, m.v));
  marcar(-1);
  onda();
}
