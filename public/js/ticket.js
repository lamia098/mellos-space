/* من خيال إلى فضاء ميلو — page logic (no dependencies) */
(() => {
  'use strict';
  document.documentElement.classList.add('js');

  const body = document.body;
  const ar = document.documentElement.lang !== 'en';

  /* ---------- 1) صفحة الاسم ---------- */
  const nameForm = document.getElementById('nameForm');
  if (nameForm) {
    const input = nameForm.querySelector('input[name=name]');
    const err = document.getElementById('nameErr');
    nameForm.addEventListener('submit', e => {
      input.value = input.value.replace(/\s+/g, ' ').trim();
      if (!input.value) {
        e.preventDefault();
        err.textContent = nameForm.dataset.err;
        nameForm.classList.remove('shake'); void nameForm.offsetWidth; nameForm.classList.add('shake');
        input.focus();
      }
    });
    input.addEventListener('input', () => { err.textContent = ''; });
  }

  /* ---------- 2) MELLO يطبع التذكرة → العالم يتغير → LELLO تطلع ---------- */
  const lello = document.getElementById('lello');
  let lelloShown = false;
  function revealLello() {
    if (!lello || lelloShown) return;
    lelloShown = true;
    lello.classList.remove('wait');
    lello.classList.add('in');
    const txt = document.getElementById('lelloText');
    if (txt) {
      const full = txt.dataset.full; let i = 0;
      txt.textContent = '';
      const tick = setInterval(() => { txt.textContent = full.slice(0, ++i); if (i >= full.length) clearInterval(tick); }, 26);
    }
    setTimeout(() => lello.scrollIntoView({ behavior: 'smooth', block: 'start' }), 500);
  }
  function enterWorld() {
    body.classList.remove('stage-print');
    body.classList.add('stage-world');
    setTimeout(revealLello, 1100);
  }
  window.MELLO = { enterWorld, revealLello, reset() { lelloShown = false; } };

  const glow = document.querySelector('.print-out .ticket-glow');
  if (body.classList.contains('stage-print') && glow) {
    glow.addEventListener('animationend', e => { if (e.target === glow) enterWorld(); });
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) enterWorld();
  } else if (body.classList.contains('stage-world')) {
    body.classList.add('static');
  }

  /* ---------- 3) قائمة LELLO: خطوات + برومبت مباشر ---------- */
  const form = document.getElementById('gifForm');
  if (form) {
    const steps = [...form.querySelectorAll('.step')];
    const dots = [...document.querySelectorAll('#stepDots i')];
    const back = document.getElementById('stepBack');
    const next = document.getElementById('stepNext');
    const err = document.getElementById('nameErr');
    const live = document.getElementById('promptLive');
    const meterLbl = document.getElementById('meterLbl');
    const levels = JSON.parse(form.dataset.strength || '[]');
    let cur = 0;

    function go(i) {
      cur = Math.max(0, Math.min(steps.length - 1, i));
      steps.forEach((s, k) => s.classList.toggle('on', k === cur));
      dots.forEach((d, k) => d.classList.toggle('on', k <= cur));
      back.disabled = cur === 0;
      form.classList.toggle('last', cur === steps.length - 1);
    }
    back.addEventListener('click', () => go(cur - 1));
    next.addEventListener('click', () => go(cur + 1));
    go(0);

    const val = n => (form.querySelector(`[name=${n}]`)?.value || '').replace(/\s+/g, ' ').trim();
    function buildPrompt() {
      const a = { action: val('action'), world: val('world'), colors: val('colors'), style: val('style'), extra: val('extra') };
      const labels = ar
        ? { action: 'الفكرة: ', world: 'المكان: ', colors: 'الألوان: ', style: 'الستايل: ', extra: '' }
        : { action: 'idea: ', world: 'place: ', colors: 'colors: ', style: 'style: ', extra: '' };
      const parts = [live.dataset.base];
      for (const k in labels) if (a[k]) parts.push(labels[k] + a[k]);
      live.textContent = parts.join(' — ') + '.';
      let score = ['action', 'world', 'colors', 'style'].filter(k => a[k]).length;
      if (a.extra.length > 12) score += 1.5;
      if ((a.action + a.world).length > 40) score += 1;
      const lvl = score >= 5.5 ? 3 : score >= 3.5 ? 2 : score >= 1.5 ? 1 : 0;
      form.dataset.level = lvl;
      if (meterLbl && levels[lvl]) meterLbl.textContent = levels[lvl];
    }
    form.querySelectorAll('.chip-btn').forEach(b => b.addEventListener('click', () => {
      document.getElementById(b.dataset.for).value = (b.dataset.value || b.textContent).trim();
      b.parentElement.querySelectorAll('.chip-btn').forEach(x => x.classList.toggle('on', x === b));
      buildPrompt();
      if (cur < steps.length - 1) setTimeout(() => go(cur + 1), 380);
    }));
    form.addEventListener('input', e => {
      err.textContent = '';
      const q = e.target.closest('.q');
      if (q) q.querySelectorAll('.chip-btn').forEach(x => x.classList.toggle('on', (x.dataset.value || x.textContent).trim() === e.target.value.trim()));
      buildPrompt();
    });
    form.addEventListener('keydown', e => {
      if (e.key === 'Enter' && e.target.tagName === 'INPUT' && cur < steps.length - 1) { e.preventDefault(); go(cur + 1); }
    });
    buildPrompt();

    const overlay = document.getElementById('genOverlay');
    function showError(msg) {
      overlay.hidden = true;
      err.textContent = msg;
      form.classList.remove('shake'); void form.offsetWidth; form.classList.add('shake');
    }
    form.addEventListener('submit', async e => {
      if (form.dataset.static) return;             // المعاينة تتعامل معه بنفسها
      if (!window.fetch) return;
      e.preventDefault();
      overlay.hidden = false;
      try {
        const res = await fetch(form.getAttribute('action'), {
          method: 'POST', body: new FormData(form),
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.url) { location.href = data.url; return; }
        showError(res.status === 429 ? form.dataset.tooMany : (data.message || form.dataset.genError));
      } catch {
        showError(form.dataset.genError);
      }
    });
  }

  /* ---------- 4) نسخ الرابط ---------- */
  const copyBtn = document.getElementById('copyBtn');
  if (copyBtn) {
    const label = copyBtn.querySelector('span');
    const original = label.textContent;
    copyBtn.addEventListener('click', async () => {
      const url = copyBtn.dataset.url;
      try { await navigator.clipboard.writeText(url); }
      catch {
        const ta = Object.assign(document.createElement('textarea'), { value: url });
        ta.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); } catch {}
        ta.remove();
      }
      label.textContent = copyBtn.dataset.done;
      copyBtn.classList.add('done');
      setTimeout(() => { label.textContent = original; copyBtn.classList.remove('done'); }, 1800);
    });
  }
})();
