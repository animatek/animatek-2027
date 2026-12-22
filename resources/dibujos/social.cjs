// Imágenes al compartir (1200x630) hechas con los dibujos del tema. Uso: node social.cjs [ruta de playwright-core]
const { chromium } = require(process.argv[2] || 'playwright-core'), fs = require('fs'), T = __dirname + '/../../images/';
const C = {
  inicio: ['Aprende síntesis con Bitwig y VCV Rack', 'empezar/hibrido.svg'], labs: ['Labs gratis para empezar de cero', 'empezar/senal.svg'],
  'lab-vcv': ['VCV Rack Lab. Guía gratis', 'labs/vcv-rack.svg'], 'lab-bitwig': ['Bitwig Lab. Guía gratis', 'labs/bitwig.svg'], 'lab-fm1': ['FM-1 Lab. Guía gratis', 'labs/fm-1.svg'],
  empezar: ['¿Por dónde empiezo?', 'empezar/cero.svg'], cursos: ['Cursos de VCV Rack y Bitwig', 'cursos/vcv-rack.svg'], 'curso-bitwig': ['Curso de Bitwig Studio', 'cursos/bitwig.svg'],
  'patch-lab': ['Patch Lab 01. Cinco patches de VCV Rack', 'cursos/patch-lab.svg'], clases: ['Clases 1 a 1 de Bitwig y VCV Rack', 'empezar/clases.svg'], consulta: ['Consulta gratis de 15 minutos', 'empezar/atascado.svg'],
  tienda: ['Cursos, patches y software', 'software/vcv-rack.svg'], blog: ['Blog de producción musical', 'empezar/produzco.svg'], glosario: ['Glosario de síntesis y audio', 'empezar/concreto.svg'],
  gear: ['Con qué hago música', 'equipo/elektron.svg'], samples: ['Samples y patches gratis', 'packs/positronicos.webp'], contacto: ['Hablemos', 'empezar/hoy.svg'], software: ['Software musical', 'software/nord-modular.svg'],
};
const dato = f => `data:image/${f.endsWith('svg') ? 'svg+xml' : 'webp'};base64,` + fs.readFileSync(T + f).toString('base64');
(async () => {
  const b = await chromium.launch({ executablePath: '/usr/bin/chromium' }), p = await b.newPage({ viewport: { width: 1200, height: 630 } });
  for (const [n, [t, d]] of Object.entries(C)) {
    await p.setContent(`<style>*{box-sizing:border-box;margin:0}body{width:1200px;height:630px;display:grid;grid-template-columns:500px 1fr;background:#fbfaf6;font-family:Inter,sans-serif;color:#141416}
      div{display:flex;flex-direction:column;justify-content:space-between;padding:56px 36px 52px 56px}h1{font-size:${t.length > 30 ? 62 : 72}px;font-weight:850;line-height:1.02;letter-spacing:-.045em;text-wrap:balance}
      span{display:flex;align-items:center;gap:14px;font-size:34px;font-weight:800;letter-spacing:-.04em}span img{width:46px}section{background:#dfe8fd;display:grid;place-items:center;overflow:hidden}section img{width:100%;max-height:630px;object-fit:${d.endsWith('svg') ? 'contain' : 'cover'};${d.endsWith('svg') ? '' : 'height:630px'}}</style>
      <div><h1>${t}</h1><span><img src="${dato('portada/Logotek2025azulwebp.webp')}">Animatek</span></div><section><img src="${dato(d)}"></section>`);
    await p.waitForTimeout(60); await p.screenshot({ path: T + `social/${n}.jpg`, type: 'jpeg', quality: 86 });
  }
  await b.close();
})();
