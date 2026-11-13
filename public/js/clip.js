/* Mello & Lelo — مقطع من الاستديو ← GIF (كله داخل المتصفح) */
(function () {
  'use strict';

  /* ---------- مشفّر GIF صغير ---------- */
  function buildPalette(frames) {
    const counts = new Map();
    for (const f of frames) {
      const d = f.data;
      for (let i = 0; i < d.length; i += 8) {           // عيّنة: كل بكسل ثاني
        const k = ((d[i] >> 3) << 10) | ((d[i + 1] >> 3) << 5) | (d[i + 2] >> 3);
        counts.set(k, (counts.get(k) || 0) + 1);
      }
    }
    const top = [...counts.entries()].sort((a, b) => b[1] - a[1]);
    const pal = [];
    const far = (r, g, b) => pal.every(p => (p[0] - r) ** 2 + (p[1] - g) ** 2 + (p[2] - b) ** 2 > 180);
    for (const [k] of top) {                            // ألوان شائعة ومتباعدة شوي
      const c = [((k >> 10) & 31) * 8 + 4, ((k >> 5) & 31) * 8 + 4, (k & 31) * 8 + 4];
      if (far(...c)) pal.push(c);
      if (pal.length === 256) break;
    }
    for (const [k] of top) {                            // نكمّل لو باقي مكان
      if (pal.length >= 256) break;
      pal.push([((k >> 10) & 31) * 8 + 4, ((k >> 5) & 31) * 8 + 4, (k & 31) * 8 + 4]);
    }
    while (pal.length < 256) pal.push([0, 0, 0]);
    return pal;
  }

  function indexer(pal) {
    const cache = new Int16Array(32768).fill(-1);
    return (r, g, b) => {
      const k = ((r >> 3) << 10) | ((g >> 3) << 5) | (b >> 3);
      let v = cache[k];
      if (v < 0) {
        let best = 0, bd = 1e9;
        for (let i = 0; i < 256; i++) {
          const p = pal[i], d = (p[0] - r) ** 2 + (p[1] - g) ** 2 + (p[2] - b) ** 2;
          if (d < bd) { bd = d; best = i; }
        }
        v = cache[k] = best;
      }
      return v;
    };
  }

  function lzw(pixels, out) {
    const minCode = 8, clear = 256, eoi = 257;
    let size = 9, next = 258, dict = new Map();
    let cur = 0, bits = 0, block = [];
    const emit = code => {
      cur |= code << bits; bits += size;
      while (bits >= 8) { block.push(cur & 255); cur >>>= 8; bits -= 8; if (block.length === 255) { out.push(255, ...block); block = []; } }
    };
    out.push(minCode);
    emit(clear);
    let prefix = pixels[0];
    for (let i = 1; i < pixels.length; i++) {
      const c = pixels[i], key = prefix * 256 + c, hit = dict.get(key);
      if (hit !== undefined) { prefix = hit; continue; }
      emit(prefix);
      if (next < 4096) {
        dict.set(key, next++);
        if (next > (1 << size) && size < 12) size++;
      } else {
        emit(clear); dict = new Map(); next = 258; size = 9;
      }
      prefix = c;
    }
    emit(prefix);
    emit(eoi);
    if (bits > 0) block.push(cur & 255);
    if (block.length) out.push(block.length, ...block);
    out.push(0);
  }

  function encodeGif(frames, w, h, delayCs) {
    const pal = buildPalette(frames), idx = indexer(pal);
    const out = [];
    const str = s => { for (const ch of s) out.push(ch.charCodeAt(0)); };
    const u16 = v => out.push(v & 255, (v >> 8) & 255);
    str('GIF89a'); u16(w); u16(h); out.push(0xF7, 0, 0);
    for (const p of pal) out.push(p[0], p[1], p[2]);
    out.push(0x21, 0xFF, 11); str('NETSCAPE2.0'); out.push(3, 1, 0, 0, 0);
    const px = new Uint8Array(w * h);
    for (const f of frames) {
      const d = f.data;
      for (let i = 0, j = 0; j < px.length; i += 4, j++) px[j] = idx(d[i], d[i + 1], d[i + 2]);
      out.push(0x21, 0xF9, 4, 0, delayCs & 255, delayCs >> 8, 0, 0);
      out.push(0x2C); u16(0); u16(0); u16(w); u16(h); out.push(0);
      lzw(px, out);
    }
    out.push(0x3B);
    return new Blob([new Uint8Array(out)], { type: 'image/gif' });
  }
  window.MelloGif = { encodeGif };

  /* ---------- خياران: رفع مقطع أو GIF لـ Lelo و Mello ---------- */
  const modes = document.getElementById('modes');
  if (modes) {
    const panes = [...document.querySelectorAll('.mode-pane')];
    const show = m => {
      modes.hidden = !!m;
      panes.forEach(p => { p.hidden = p.dataset.pane !== m; });
      const target = m ? panes.find(p => p.dataset.pane === m) : modes;
      if (target) setTimeout(() => target.scrollIntoView({ behavior: 'smooth', block: 'center' }), 60);
    };
    modes.querySelectorAll('[data-mode]').forEach(b => b.addEventListener('click', () => show(b.dataset.mode)));
    document.querySelectorAll('.mode-back').forEach(b => b.addEventListener('click', () => show(null)));
  }

  /* ---------- الواجهة ---------- */
  const box = document.getElementById('clipMaker');
  if (!box) return;
  const file = document.getElementById('clipFile');
  const stage = document.getElementById('clipStage');
  const video = document.getElementById('clipVideo');
  const start = document.getElementById('clipStart');
  const startLbl = document.getElementById('clipStartLbl');
  const lens = [...box.querySelectorAll('[data-len]')];
  const make = document.getElementById('makeGif');
  const err = document.getElementById('clipErr');
  const overlay = document.getElementById('genOverlay');
  const W = 300, FPS = 10;
  let len = 2, url = null;

  const fmt = s => s.toFixed(1) + 's';
  const say = m => { err.textContent = m || ''; };

  file.addEventListener('change', () => {
    const f = file.files[0];
    say();
    if (!f) return;
    if (!/^video\//.test(f.type) && !/\.(mp4|mov|m4v|webm)$/i.test(f.name)) { say(box.dataset.errType); return; }
    if (url) URL.revokeObjectURL(url);
    url = URL.createObjectURL(f);
    video.src = url;
    video.load();
  });

  video.addEventListener('loadedmetadata', () => {
    const d = video.duration || 0;
    start.max = Math.max(0, d - 0.5).toFixed(1);
    start.value = 0;
    startLbl.textContent = fmt(0);
    stage.hidden = false;
    make.disabled = false;
    box.classList.add('ready');
    video.currentTime = 0;
    video.play().catch(() => {});
  });
  video.addEventListener('error', () => { if (video.src) say(box.dataset.errRead); });

  const s0 = () => parseFloat(start.value) || 0;
  video.addEventListener('timeupdate', () => {
    if (video.currentTime > s0() + len || video.currentTime < s0() - 0.2) video.currentTime = s0();
  });
  start.addEventListener('input', () => { startLbl.textContent = fmt(s0()); video.currentTime = s0(); });
  lens.forEach(b => b.addEventListener('click', () => {
    len = parseFloat(b.dataset.len);
    lens.forEach(x => x.classList.toggle('on', x === b));
    video.currentTime = s0();
  }));

  const seek = t => new Promise((res, rej) => {
    const done = () => { video.removeEventListener('seeked', done); clearTimeout(to); res(); };
    const to = setTimeout(done, 1500);
    video.addEventListener('seeked', done);
    video.currentTime = t;
  });

  async function capture() {
    video.pause();
    const h = Math.round(W * (video.videoHeight / video.videoWidth || 1)) & ~1;
    const c = document.createElement('canvas'); c.width = W; c.height = Math.min(h, 400);
    const ctx = c.getContext('2d', { willReadFrequently: true });
    const frames = [], s = s0(), end = Math.min(video.duration, s + len), n = Math.max(2, Math.round((end - s) * FPS));
    for (let i = 0; i < n; i++) {
      await seek(s + i / FPS);
      ctx.drawImage(video, 0, 0, c.width, c.height);
      frames.push(ctx.getImageData(0, 0, c.width, c.height));
    }
    await new Promise(r => setTimeout(r, 30));
    return encodeGif(frames, c.width, c.height, Math.round(100 / FPS));
  }

  function showLocal(blob) {
    const src = URL.createObjectURL(blob);
    let win = document.getElementById('gifWin');
    if (!win) {
      win = document.createElement('section');
      win.className = 'gif-win'; win.id = 'gifWin';
      win.innerHTML = '<div class="gw-bar"><span class="gw-title pixel">Mello.GIF</span><span class="gw-btns" aria-hidden="true"><i>_</i><i>□</i><i>×</i></span></div><div class="gw-body"><img class="gw-img" alt=""></div>';
      document.getElementById('lello').before(win);
    }
    win.querySelector('img').src = src;
    let a = document.getElementById('gifDl');
    if (!a) {
      a = document.createElement('a'); a.id = 'gifDl'; a.className = 'px-btn px-btn-pink gif-dl';
      win.after(a);
    }
    a.href = src; a.download = 'mello-gif.gif'; a.textContent = '⬇ ' + box.dataset.dl;
    win.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  make.addEventListener('click', async () => {
    if (!video.src || make.disabled) return;
    say(); make.disabled = true; overlay.hidden = false;
    let blob;
    try { blob = await capture(); } catch (e) {
      overlay.hidden = true; make.disabled = false; say(box.dataset.errRead); return;
    }
    try {
      const fd = new FormData();
      fd.append('_token', box.dataset.token);
      fd.append('name', box.dataset.name);
      fd.append('lang', box.dataset.lang);
      fd.append('gif', blob, 'clip.gif');
      const res = await fetch(box.dataset.upload, { method: 'POST', body: fd, credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.url) { location.href = data.url; return; }
      if (res.status === 429) say(box.dataset.tooMany);
    } catch (e) { /* نعرضه محلياً */ }
    overlay.hidden = true; make.disabled = false;
    showLocal(blob);
  });
})();
