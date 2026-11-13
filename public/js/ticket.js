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
    if (txt && !window.PXTEXT) {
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

  /* ---------- 3) أسئلة الطاقم: سؤال سؤال، وبعد آخر جواب يبدأ التوليد تلقائياً ---------- */
  const overlay = document.getElementById('genOverlay');
  document.querySelectorAll('form.builder').forEach(form => {
    const steps = [...form.querySelectorAll('.step')];
    const dots = [...form.querySelectorAll('.mdots i')];
    const err = form.querySelector('.err');
    let cur = 0, busy = false;
    function go(i) {
      cur = Math.max(0, Math.min(steps.length - 1, i));
      steps.forEach((s, k) => s.classList.toggle('on', k === cur));
      dots.forEach((d, k) => d.classList.toggle('on', k <= cur));
      if (window.PXTEXT) setTimeout(() => PXTEXT.run(form), 30);
    }
    form.reset = () => { busy = false; form.querySelectorAll('.chip-btn.on').forEach(x => x.classList.remove('on')); const first = form.querySelector('[data-when]')?.dataset.when; form.querySelectorAll('[data-when]').forEach(g => { g.hidden = g.dataset.when !== first; }); go(0); };
    form.querySelector('.mode-back')?.addEventListener('click', () => form.reset());
    go(0);

    async function send() {
      if (busy) return; busy = true;
      if (!window.fetch) { form.submit(); return; }
      overlay.hidden = false;
      try {
        const res = await fetch(form.getAttribute('action'), {
          method: 'POST', body: new FormData(form),
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          credentials: 'same-origin'
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.url) { location.href = data.url; return; }
        fail(res.status === 429 ? form.dataset.tooMany : (data.message || form.dataset.genError));
      } catch { fail(form.dataset.genError); }
    }
    function fail(msg) {
      overlay.hidden = true; busy = false;
      err.textContent = msg;
      form.classList.remove('shake'); void form.offsetWidth; form.classList.add('shake');
    }
    form.querySelectorAll('.chip-btn').forEach(b => b.addEventListener('click', () => {
      if (busy) return;
      form.querySelector(`input[name="${b.dataset.key}"]`).value = b.dataset.value;
      b.parentElement.querySelectorAll('.chip-btn').forEach(x => x.classList.toggle('on', x === b));
      err.textContent = '';
      // خيارات السؤال الجاي تعتمد على هذا الجواب (مثل: كورة → ملعب/فضاء، سباق → شارع/قمر)
      form.querySelectorAll('[data-when]').forEach(g => {
        const match = g.dataset.when === b.dataset.value;
        if (match || [...form.querySelectorAll('[data-when]')].some(x => x.dataset.when === b.dataset.value)) g.hidden = !match;
      });
      if (cur < steps.length - 1) setTimeout(() => go(cur + 1), 380);
      else setTimeout(send, 450);
    }));
    form.addEventListener('submit', e => { e.preventDefault(); send(); });
  });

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
