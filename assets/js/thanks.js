// Poďakovanie po odoslaní formulára: slovo z guličiek sa poskladá z priestoru a pomaly sa natáča v 3D.
// Formuláre s data-async sa odošlú na pozadí a poďakovanie sa ukáže hneď, bez načítania stránky.
(() => {
  const show = (root) => {
  const canvas = root.querySelector('canvas');
  const ctx = canvas.getContext('2d');
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const word = root.dataset.word;
  const small = innerWidth < 700;
  const LAYERS = small ? 4 : 6; // hrúbka písmen: vrstvy guličiek za sebou (na mobile menej, nech je to plynulé)
  let dots = [], w = 0, h = 0, r = 2, depth = 6, raf = 0, start = 0, mx = 0, my = 0, tx = 0, ty = 0;

  const build = () => {
    w = canvas.clientWidth; h = canvas.clientHeight;
    const dpr = Math.min(window.devicePixelRatio || 1, small ? 1.5 : 2);
    canvas.width = w * dpr; canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    // slovo nakreslíme do pomocného plátna a prevedieme na mriežku bodov
    const off = document.createElement('canvas');
    const g = off.getContext('2d', { willReadFrequently: true });
    const font = (px) => '700 ' + px + "px 'Space Grotesk', Arial, sans-serif";
    g.font = font(100);
    const size = Math.min((Math.min(w * 0.9, 1100) / g.measureText(word).width) * 100, h * 0.55);
    g.font = font(size);
    const tw = Math.ceil(g.measureText(word).width), th = Math.ceil(size * 1.5);
    off.width = tw; off.height = th;
    g.font = font(size); g.textBaseline = 'middle'; g.fillStyle = '#fff';
    g.fillText(word, 0, th / 2);
    const px = g.getImageData(0, 0, tw, th).data;
    const gap = Math.max(3.6, size / 30);
    r = gap * 0.38; depth = gap * 1.25;

    dots = [];
    for (let x = gap / 2; x < tw; x += gap) {
      for (let y = gap / 2; y < th; y += gap) {
        if (px[(Math.floor(y) * tw + Math.floor(x)) * 4 + 3] < 128) continue;
        // náhodné miesto na veľkej guli, odkiaľ bod priletí
        const a = Math.random() * 6.2832, b = Math.acos(2 * Math.random() - 1), far = Math.max(w, h) * (0.5 + Math.random() * 0.5);
        const from = [Math.sin(b) * Math.cos(a) * far, Math.sin(b) * Math.sin(a) * far, Math.cos(b) * far];
        const delay = (x / tw) * 350 + Math.random() * 150;
        for (let l = 0; l < LAYERS; l++) dots.push({ x: x - tw / 2, y: y - th / 2, l, from, delay: delay + l * 25 });
      }
    }
    dots.sort((p, q) => q.l - p.l); // najprv zadné vrstvy
  };

  // predná strana bielo-ružová, boky do tmavoružovej — tak vznikne dojem hĺbky
  const color = (l, x) => {
    if (l === 0) {
      const t = Math.min(1, Math.max(0, x / (w * 0.8) + 0.5));
      return `rgb(255, ${Math.round(255 - 160 * t)}, ${Math.round(255 - 90 * t)})`;
    }
    const k = 1 - (l - 1) / LAYERS;
    return `rgb(${Math.round(244 * k)}, ${Math.round(49 * k)}, ${Math.round(130 * k)})`;
  };

  const draw = (time) => {
    const t = still ? 1e6 : time - start;
    tx += (mx - tx) * 0.05; ty += (my - ty) * 0.05;
    const yaw = still ? -0.25 : Math.sin(t * 0.0007) * 0.42 + tx * 0.5;
    const pitch = still ? 0.06 : Math.sin(t * 0.0011) * 0.09 - ty * 0.3;
    const cy = Math.cos(yaw), sy = Math.sin(yaw), cp = Math.cos(pitch), sp = Math.sin(pitch);
    const F = Math.max(900, w), ox = w / 2, oy = h * 0.42;
    ctx.clearRect(0, 0, w, h);
    let layer = -1, shade = '';
    const flush = () => { if (shade) ctx.fill(); };
    for (const d of dots) {
      const k = Math.min(1, Math.max(0, (t - d.delay) / 1050));
      const e = 1 - Math.pow(1 - k, 4); // rýchly nálet, mäkké dosadnutie
      const x = d.from[0] + (d.x - d.from[0]) * e;
      const y = d.from[1] + (d.y - d.from[1]) * e;
      const z = d.from[2] + ((d.l - LAYERS / 2) * depth - d.from[2]) * e;
      const x1 = x * cy + z * sy, z1 = z * cy - x * sy;
      const y2 = y * cp - z1 * sp, z2 = y * sp + z1 * cp;
      const s = F / (F + z2);
      if (s <= 0) continue;
      const fill = color(d.l, Math.round(d.x / 40) * 40); // farby po pásoch, nech sa kreslí naraz
      if (d.l !== layer || fill !== shade) { flush(); layer = d.l; shade = fill; ctx.fillStyle = fill; ctx.beginPath(); }
      const rad = r * s * (0.35 + 0.65 * e);
      ctx.moveTo(ox + x1 * s + rad, oy + y2 * s);
      ctx.arc(ox + x1 * s, oy + y2 * s, rad, 0, 6.2832);
    }
    flush();
  };

  const tick = (time) => { if (!start) start = time; draw(time); raf = requestAnimationFrame(tick); };

  const close = () => {
    cancelAnimationFrame(raf);
    root.classList.remove('is-open');
    document.documentElement.classList.remove('has-thanks');
    setTimeout(() => { root.hidden = true; }, 350);
    root.dispatchEvent(new Event('thanks:close'));
  };

  const open = () => {
    root.hidden = false;
    document.documentElement.classList.add('has-thanks');
    build();
    requestAnimationFrame(() => root.classList.add('is-open'));
    if (still) draw(0); else raf = requestAnimationFrame(tick);
    root.querySelector('[data-thanks-close]').focus({ preventScroll: true });
  };

  root.querySelector('[data-thanks-close]').addEventListener('click', close);
  root.addEventListener('click', (e) => { if (e.target === root || e.target === canvas) close(); });
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && !root.hidden) close(); });
  addEventListener('pointermove', (e) => { mx = e.clientX / innerWidth - 0.5; my = e.clientY / innerHeight - 0.5; });
  addEventListener('resize', () => { if (!root.hidden && canvas.clientWidth !== w) { build(); if (still) draw(0); } });

  // počkáme na písmo, inak by sa slovo poskladalo z náhradného
  (document.fonts ? document.fonts.load("700 100px 'Space Grotesk'", word) : Promise.resolve()).then(open, open);
  };

  const initial = document.querySelector('[data-thanks]');
  if (initial) {
    show(initial);
    // po obnovení stránky sa poďakovanie nemá zopakovať
    const url = new URL(location.href);
    url.searchParams.delete('odoslane');
    url.searchParams.delete('rezervovane');
    if (!location.pathname.endsWith('/konzultacia')) history.replaceState(null, '', url);
  }

  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-async]');
    if (!form || e.defaultPrevented || !window.fetch) return;
    e.preventDefault();
    if (form.dataset.busy) return;
    form.dataset.busy = '1';
    const data = new FormData(form);
    try {
      const res = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' });
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const box = doc.querySelector('[data-thanks]');
      // server vrátil chyby vo formulári: odošleme ho klasicky, nech sa zobrazia
      if (!res.ok || !box) throw new Error('form');
      document.querySelectorAll('[data-thanks]').forEach((old) => old.remove());
      document.body.append(box);
      box.addEventListener('thanks:close', () => {
        if (form.dataset.async === 'reload') { location.assign(location.pathname); return; }
        form.reset();
        const done = doc.querySelector('.form-alert--success');
        form.parentElement.querySelectorAll('.form-alert, .field-error').forEach((el) => el.remove());
        if (done) form.before(done);
      }, { once: true });
      show(box);
      delete form.dataset.busy;
    } catch {
      form.submit();
    }
  });
})();
