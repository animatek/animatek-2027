import { initRack } from './rack';

/** Portada: el rack que suena (rack.js) y el selector de software. */
export const initPortada = () => {
  const $ = selector => document.querySelector(selector);
  const all = selector => document.querySelectorAll(selector);
  if (!$('#play')) return;

  const products = all('[data-product]');
  products.forEach(button => {
    button.onclick = () => {
      products.forEach(item => {
        item.setAttribute('aria-pressed', String(item === button));
        $('#' + item.dataset.product).hidden = item !== button;
      });
      all('[data-art]').forEach(art => { art.hidden = art.dataset.art !== button.dataset.product; });
    };
  });

  initRack();
};
