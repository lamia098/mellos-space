/* Pixel Arabic text: draws the element's text small on a canvas with hard (non-smoothed) pixels,
   then scales it up with image-rendering:pixelated. The original text stays for screen readers. */
(() => {
  'use strict';
  if (document.documentElement.lang === 'en') return;
  const SEL = '.headline,.crew-title,.crew-card b,.crew-card span:last-child,.trip-badge,.nc-label,.nc-btn span,.hello-panel span,.mode-btn>span:last-child,.lello .mbtn-title>span,.lello .chip-btn,.mode-back,.gen-msg,.share-title';
  const AR = /[؀-ۿ]/;
  const done = new WeakMap();

  function wrap(ctx, text, maxW) {
    const words = text.split(' '); const lines = []; let line = '';
    for (const w of words) {
      const t = line ? line + ' ' + w : w;
      if (line && ctx.measureText(t).width > maxW) { lines.push(line); line = w; } else line = t;
    }
    if (line) lines.push(line);
    return lines;
  }

  function draw(el) {
    if (!el.getClientRects().length) return;                 // hidden → later
    let src = el.querySelector(':scope>.px-src');
    const text = (src ? src.textContent : el.textContent).replace(/\s+/g, ' ').trim();
    if (!text || !AR.test(text)) return;
    const key = text + '|' + el.clientWidth;
    if (el.dataset.pxKey === key) return;
    el.dataset.pxKey = key;
    if (!src) {
      src = document.createElement('span'); src.className = 'px-src';
      [...el.childNodes].filter(n => !(n.nodeType === 1 && (n.matches('img,i,canvas,svg,.peek,.cry')))).forEach(n => src.appendChild(n));
      el.appendChild(src);
    }
    const cs = getComputedStyle(el);
    const fs = parseFloat(cs.fontSize) || 16;
    const scale = Math.max(1.5, fs / 12);            // size of one "pixel" in CSS px
    const small = Math.max(11, Math.round(fs / scale)); // font size drawn on the canvas (≥11 so Arabic stays readable)
    const pad = (e, c) => e.clientWidth - parseFloat(c.paddingLeft) - parseFloat(c.paddingRight);
    const par = el.parentElement;
    const avail = Math.max(40, Math.max(pad(el, cs), pad(par, getComputedStyle(par))) - 4);
    const c = document.createElement('canvas'); const x = c.getContext('2d');
    const font = `700 ${small}px "Tajawal","Kufam",sans-serif`;
    x.font = font; x.direction = 'rtl';
    const lines = wrap(x, text, avail / scale);
    const lh = Math.ceil(small * 1.45);
    const w = Math.ceil(Math.max(...lines.map(l => x.measureText(l).width))) + 3;
    c.width = w; c.height = lh * lines.length + 2;
    x.font = font; x.direction = 'rtl'; x.textBaseline = 'middle'; x.textAlign = 'right';
    let color = cs.color;
    if (el.classList.contains('headline')) {
      const g = x.createLinearGradient(w, 0, 0, 0);
      g.addColorStop(0, '#3fe0d0'); g.addColorStop(.4, '#7fa8ff'); g.addColorStop(.7, '#b9a6ff'); g.addColorStop(1, '#f08ac8');
      color = g;
    }
    lines.forEach((l, i) => {
      x.fillStyle = 'rgba(20,14,40,.9)'; x.fillText(l, w - 1, lh * i + lh / 2 + 2);   // pixel drop shadow
      x.fillStyle = color; x.fillText(l, w - 2, lh * i + lh / 2 + 1);
    });
    // hard pixels: threshold the alpha so no smoothing remains
    const im = x.getImageData(0, 0, c.width, c.height); const d = im.data;
    for (let i = 3; i < d.length; i += 4) d[i] = d[i] > 110 ? 255 : 0;
    x.putImageData(im, 0, 0);
    c.className = 'px-ar'; c.setAttribute('aria-hidden', 'true');
    c.style.width = (c.width * scale) + 'px'; c.style.height = (c.height * scale) + 'px';
    el.setAttribute('aria-label', text);
    const old = done.get(el); if (old) old.remove();
    el.classList.add('px-on');
    el.appendChild(c); done.set(el, c);
  }

  function run(root = document) { root.querySelectorAll(SEL).forEach(draw); }
  window.PXTEXT = { run, draw };
  const go = () => run();
  (document.fonts ? document.fonts.ready : Promise.resolve()).then(go);
  let t; addEventListener('resize', () => { clearTimeout(t); t = setTimeout(go, 200); });
  // redraw when panes open (hidden elements have no width yet)
  document.addEventListener('click', () => setTimeout(go, 60));
})();
