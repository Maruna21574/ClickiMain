/* Náhľady webov v kartách projektov sa samy prehrávajú, kým sú na obrazovke. */
(function () {
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var STEP = 1900;

  function start(card, strip) {
    strip.querySelectorAll('img[data-src]').forEach(function (img) { img.src = img.dataset.src; img.removeAttribute('data-src'); });
    var count = strip.querySelectorAll('img').length, frame = 0;
    card.reelTimer = setInterval(function () {
      // prepni až keď je ďalší obrázok načítaný, nech sa neukáže prázdne miesto
      var next = (frame + 1) % count;
      if (!strip.querySelectorAll('img')[next].complete) return;
      frame = next;
      card.classList.add('is-playing');
      strip.style.transform = 'translateY(' + (-100 * frame / count) + '%)';
    }, STEP);
  }

  function stop(card, strip) {
    clearInterval(card.reelTimer);
    card.reelTimer = null;
    card.classList.remove('is-playing');
    strip.style.transform = '';
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      var card = en.target, strip = card.querySelector('[data-strip]');
      if (en.isIntersecting && !card.reelTimer) start(card, strip);
      else if (!en.isIntersecting && card.reelTimer) stop(card, strip);
    });
  }, { threshold: 0.6 });

  document.querySelectorAll('.project-card').forEach(function (card) {
    if (card.querySelector('[data-strip]')) io.observe(card);
  });
})();

// Bodkové plátno: logo vo footeri a v úvode znak "Li", ktorý sa sám premieňa na to, čo robíme.
// data-crop = orezať na samotný znak, data-gap = počet bodiek na šírku, data-tone="pink" = ružové bodky,
// data-labels = popisy tvarov [Li, web, aplikácia, SEO, foto] — zapne premieňanie
document.querySelectorAll('[data-dots]').forEach((box) => {
  const canvas = box.querySelector('canvas');
  const ctx = canvas.getContext('2d');
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const logo = new Image();
  const pink = box.dataset.tone === 'pink';
  const labels = box.dataset.labels ? JSON.parse(box.dataset.labels) : null;
  const label = box.querySelector('[data-dots-label]');
  const HOLD = 2000; // ako dlho tvar stojí (ms) — týmto číslom sa mení tempo
  let dots = [], shapes = [], w = 0, h = 0, raf = 0, seen = false, visible = false, current = 0, timer = 0, mx = -1e4, my = -1e4, crop = null;

  // ohraničenie samotného znaku (obrázok má okolo seba veľa prázdneho miesta)
  const inkBounds = (img) => {
    const c = document.createElement('canvas');
    const k = Math.min(1, 400 / img.naturalWidth);
    c.width = Math.round(img.naturalWidth * k); c.height = Math.round(img.naturalHeight * k);
    const g = c.getContext('2d', { willReadFrequently: true });
    g.drawImage(img, 0, 0, c.width, c.height);
    const p = g.getImageData(0, 0, c.width, c.height).data;
    let x0 = c.width, y0 = c.height, x1 = 0, y1 = 0;
    for (let i = 0; i < p.length; i += 4) {
      if (p[i + 3] < 128 || Math.max(p[i], p[i + 1], p[i + 2]) < 100) continue;
      const x = (i / 4) % c.width, y = Math.floor(i / 4 / c.width);
      x0 = Math.min(x0, x); x1 = Math.max(x1, x); y0 = Math.min(y0, y); y1 = Math.max(y1, y);
    }
    return x1 > x0 ? [x0 / k, y0 / k, (x1 - x0 + 1) / k, (y1 - y0 + 1) / k] : null;
  };

  // ikonky služieb, kreslené do rovnakej plochy ako znak (šírka w, výška lh)
  const icons = (lh) => {
    const cy = lh / 2;
    const rect = (g, x, y, rw, rh, r) => { g.beginPath(); g.roundRect(x * w, cy + y * w, rw * w, rh * w, r * w); };
    const dot = (g, x, y, r) => { g.beginPath(); g.arc(x * w, cy + y * w, r * w, 0, 6.2832); g.fill(); };
    const line = (g, ...p) => { g.beginPath(); g.moveTo(p[0] * w, cy + p[1] * w); for (let i = 2; i < p.length; i += 2) g.lineTo(p[i] * w, cy + p[i + 1] * w); g.stroke(); };
    const circle = (g, x, y, r) => { g.beginPath(); g.arc(x * w, cy + y * w, r * w, 0, 6.2832); };
    const path = (g, ...p) => { g.beginPath(); g.moveTo(p[0] * w, cy + p[1] * w); for (let i = 2; i < p.length; i += 2) g.lineTo(p[i] * w, cy + p[i + 1] * w); g.closePath(); };
    return {
      web: (g) => { // web: okno prehliadača
        rect(g, 0.04, -0.4, 0.92, 0.8, 0.07); g.stroke();
        line(g, 0.04, -0.22, 0.96, -0.22);
        [0.15, 0.24, 0.33].forEach((x) => dot(g, x, -0.31, 0.028));
        rect(g, 0.16, -0.1, 0.42, 0.08, 0.02); g.fill();
        rect(g, 0.16, 0.04, 0.3, 0.045, 0.02); g.fill();
        rect(g, 0.16, 0.18, 0.24, 0.11, 0.055); g.fill();
        rect(g, 0.66, -0.1, 0.18, 0.39, 0.03); g.fill();
      },
      app: (g) => { // aplikácia: telefón s ikonami
        rect(g, 0.22, -0.52, 0.56, 1.04, 0.11); g.stroke();
        rect(g, 0.41, -0.45, 0.18, 0.05, 0.025); g.fill();
        for (const x of [0.32, 0.535]) for (const y of [-0.3, -0.08, 0.14]) { rect(g, x, y, 0.145, 0.145, 0.035); g.fill(); }
        rect(g, 0.4, 0.4, 0.2, 0.035, 0.017); g.fill();
      },
      seo: (g) => { // SEO: lupa s rastúcim grafom
        g.beginPath(); g.arc(0.43 * w, cy - 0.08 * w, 0.36 * w, 0, 6.2832); g.stroke();
        g.save(); g.lineWidth = 0.14 * w; line(g, 0.71, 0.2, 0.92, 0.41); g.restore();
        [[0.24, 0.13], [0.38, 0.23], [0.52, 0.35]].forEach(([x, bh]) => { rect(g, x, 0.11 - bh, 0.1, bh, 0.015); g.fill(); });
      },
      photo: (g) => { // fotografia: foťák
        rect(g, 0.04, -0.27, 0.92, 0.66, 0.09); g.stroke();
        line(g, 0.3, -0.27, 0.38, -0.41, 0.62, -0.41, 0.7, -0.27);
        g.beginPath(); g.arc(0.5 * w, cy + 0.06 * w, 0.2 * w, 0, 6.2832); g.stroke();
        dot(g, 0.5, 0.06, 0.085);
        dot(g, 0.82, -0.13, 0.038);
      },
      mail: (g) => { // obálka
        rect(g, 0.05, -0.3, 0.9, 0.6, 0.07); g.stroke();
        line(g, 0.09, -0.25, 0.5, 0.06, 0.91, -0.25);
      },
      chat: (g) => { // správa
        rect(g, 0.05, -0.36, 0.9, 0.58, 0.14); g.stroke();
        path(g, 0.2, 0.2, 0.18, 0.44, 0.44, 0.22); g.fill();
        [0.32, 0.5, 0.68].forEach((x) => dot(g, x, -0.07, 0.055));
      },
      phone: (g) => { // slúchadlo
        g.save(); g.lineWidth = 0.17 * w;
        g.beginPath(); g.moveTo(0.22 * w, cy - 0.3 * w); g.quadraticCurveTo(0.24 * w, cy + 0.3 * w, 0.8 * w, cy + 0.3 * w); g.stroke();
        line(g, 0.22, -0.34, 0.34, -0.2); line(g, 0.84, 0.3, 0.68, 0.2);
        g.restore();
        g.save(); g.lineWidth = 0.05 * w;
        [0.2, 0.34].forEach((r) => { g.beginPath(); g.arc(0.52 * w, cy - 0.08 * w, r * w, -1.45, -0.12); g.stroke(); });
        g.restore();
      },
      calendar: (g) => { // kalendár
        rect(g, 0.08, -0.34, 0.84, 0.76, 0.08); g.stroke();
        line(g, 0.08, -0.14, 0.92, -0.14);
        line(g, 0.3, -0.45, 0.3, -0.27); line(g, 0.7, -0.45, 0.7, -0.27);
        for (const x of [0.22, 0.45, 0.68]) for (const y of [-0.03, 0.17]) { rect(g, x, y, 0.11, 0.11, 0.025); g.fill(); }
      },
      doc: (g) => { // článok
        rect(g, 0.17, -0.48, 0.66, 0.96, 0.07); g.stroke();
        rect(g, 0.29, -0.34, 0.3, 0.085, 0.02); g.fill();
        [-0.14, 0.02, 0.18].forEach((y) => { rect(g, 0.29, y, 0.42, 0.055, 0.02); g.fill(); });
        rect(g, 0.29, 0.31, 0.24, 0.055, 0.02); g.fill();
      },
      pen: (g) => { // ceruzka
        path(g, 0.6, -0.42, 0.82, -0.2, 0.36, 0.26, 0.14, 0.04); g.fill();
        path(g, 0.1, 0.12, 0.28, 0.3, 0.04, 0.37); g.fill();
        path(g, 0.66, -0.48, 0.74, -0.53, 0.93, -0.34, 0.88, -0.26); g.fill();
        g.save(); g.lineWidth = 0.05 * w; line(g, 0.4, 0.42, 0.92, 0.42); g.restore();
      },
      shield: (g) => { // štít s fajkou
        path(g, 0.5, -0.46, 0.86, -0.31, 0.82, 0.14, 0.5, 0.46, 0.18, 0.14, 0.14, -0.31); g.stroke();
        line(g, 0.34, -0.02, 0.46, 0.11, 0.68, -0.13);
      },
      cookie: (g) => { // sušienka
        circle(g, 0.5, 0, 0.42); g.stroke();
        [[0.36, -0.17], [0.62, -0.1], [0.45, 0.06], [0.32, 0.19], [0.66, 0.2]].forEach(([x, y]) => dot(g, x, y, 0.06));
      },
      cart: (g) => { // nákupný vozík
        line(g, 0.05, -0.34, 0.2, -0.34, 0.33, 0.14, 0.8, 0.14, 0.92, -0.2, 0.26, -0.2);
        dot(g, 0.39, 0.33, 0.07); dot(g, 0.74, 0.33, 0.07);
      },
      code: (g) => { // kód
        line(g, 0.28, -0.24, 0.07, 0, 0.28, 0.24); line(g, 0.72, -0.24, 0.93, 0, 0.72, 0.24); line(g, 0.6, -0.36, 0.4, 0.36);
      },
      wrench: (g) => { // správa: nastavovacie posuvníky
        [[-0.26, 0.66], [0, 0.34], [0.26, 0.56]].forEach(([y, x]) => { line(g, 0.08, y, 0.92, y); dot(g, x, y, 0.1); });
      },
      share: (g) => { // sociálne siete
        g.save(); g.lineWidth = 0.055 * w; line(g, 0.24, 0, 0.74, -0.29); line(g, 0.24, 0, 0.74, 0.29); g.restore();
        dot(g, 0.24, 0, 0.14); dot(g, 0.74, -0.29, 0.14); dot(g, 0.74, 0.29, 0.14);
      },
      heart: (g) => {
        g.beginPath(); g.moveTo(0.5 * w, cy + 0.4 * w);
        g.bezierCurveTo(-0.08 * w, cy - 0.02 * w, 0.14 * w, cy - 0.52 * w, 0.5 * w, cy - 0.2 * w);
        g.bezierCurveTo(0.86 * w, cy - 0.52 * w, 1.08 * w, cy - 0.02 * w, 0.5 * w, cy + 0.4 * w);
        g.fill();
      },
      lost: (g) => { // 404
        g.font = '700 ' + Math.round(w * 0.54) + 'px system-ui, sans-serif';
        g.textAlign = 'center'; g.textBaseline = 'middle';
        g.fillText('404', 0.5 * w, cy);
      },
    };
  };

  // nakreslí tvar do pomocného plátna a prevedie ho na zoznam bodiek
  const sample = (lh, pad, gap, paint) => {
    const off = document.createElement('canvas');
    off.width = w; off.height = lh;
    const o = off.getContext('2d', { willReadFrequently: true });
    paint(o);
    const px = o.getImageData(0, 0, w, lh).data;
    const out = [];
    // pri znaku rady počítame odspodu, aby posledný sedel presne na účiarí
    const first = crop ? (lh - gap / 2) % gap : gap / 2;
    for (let x = gap / 2; x < w; x += gap) { // po stĺpcoch: bodky sa pri premene presúvajú plynule zľava doprava
      for (let y = first; y < lh; y += gap) {
        const i = (Math.floor(y) * w + Math.floor(x)) * 4;
        if (px[i + 3] < 128 || Math.max(px[i], px[i + 1], px[i + 2]) < 100) continue; // priehľadné aj čierne pozadie
        out.push({ x, y: y + pad, a: pink ? 1 - (y / lh) * 0.3 : 0.95 - (y / lh) * 0.55 });
      }
    }
    return out;
  };

  // nové ciele pre bodky; prebytočné sa schovajú pod susedné
  const aim = (index, instant) => {
    const pts = shapes[index];
    let prev = -1;
    dots.forEach((d, i) => {
      const j = Math.floor((i * pts.length) / dots.length);
      const p = pts[j];
      d.ta = j === prev ? 0 : p.a;
      prev = j;
      d.nx = p.x; d.ny = p.y;
      d.wait = instant ? 0 : Math.floor(Math.random() * 8);
      if (instant) { d.hx = p.x; d.hy = p.y; }
    });
    if (label) label.textContent = labels[index];
  };

  const build = () => {
    w = box.clientWidth;
    if (!w || !logo.naturalWidth) return;
    const pad = w < 600 ? 14 : 36;
    const [sx, sy, sw, sh] = crop || [0, 0, logo.naturalWidth, logo.naturalHeight];
    const lh = Math.round(w * sh / sw);
    h = lh + pad * 2;
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    canvas.width = w * dpr; canvas.height = h * dpr; canvas.style.height = h + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const gap = box.dataset.gap ? w / +box.dataset.gap : Math.max(3.6, Math.min(8, w / 165));
    const logoShape = () => sample(lh, pad, gap, (o) => {
      // vlasové ťahy loga by sa rozpadli na jednotlivé bodky — mierne ich zhrubíme
      const bold = Math.min(2.4, w / 500);
      for (const [dx, dy] of [[0, 0], [-bold, 0], [bold, 0], [0, -bold / 2], [0, bold / 2]]) o.drawImage(logo, sx, sy, sw, sh, dx, dy, w, lh);
      // znak "Li": písmená spája dole vlasový oblúk — zhrubíme ho smerom hore, aby v ňom ostali bodky
      if (crop) for (let up = 1; up <= gap * 0.9; up++) o.drawImage(logo, sx, sy, sw, sh, 0, -up, w, lh);
    });
    // poradie tvarov: data-shapes, inak predvolené z úvodu; pri "obmedziť pohyb" sa ukáže iba prvý
    const names = box.dataset.shapes ? box.dataset.shapes.split(',') : (labels ? ['logo', 'web', 'app', 'seo', 'photo'] : ['logo']);
    const paints = icons(lh);
    shapes = (still ? names.slice(0, 1) : names).map((name) => (name === 'logo' || !paints[name] ? logoShape() : sample(lh, pad, gap, (o) => {
      o.fillStyle = o.strokeStyle = '#fff';
      o.lineWidth = w * 0.065; o.lineCap = o.lineJoin = 'round';
      paints[name](o);
    })));
    current %= shapes.length;
    const scatter = !seen && !still;
    dots = Array.from({ length: Math.max(...shapes.map((s) => s.length)) }, () => ({ r: gap * 0.36, vx: 0, vy: 0, al: 0 }));
    aim(current, true);
    for (const d of dots) {
      d.x = scatter ? d.hx + (Math.random() - 0.5) * w * 0.5 : d.hx;
      d.y = scatter ? Math.random() * h : d.hy;
      d.al = d.ta;
    }
    draw();
  };

  // bodky rovnakej farby sa kreslia jednou cestou — tisíce samostatných ťahov by brzdili
  const paths = new Map();
  const draw = () => {
    ctx.clearRect(0, 0, w, h);
    paths.clear();
    for (const d of dots) {
      if (d.al < 0.02) continue;
      const moved = Math.min(1, Math.hypot(d.x - d.hx, d.y - d.hy) / 26); // vychýlené bodky menia farbu
      const t = Math.round((pink ? 1 - moved : moved) * 6); // 0 = biela, 6 = ružová
      const a = Math.round((d.al + (1 - d.al) * moved * 0.6) * 20);
      const key = t * 100 + a;
      let path = paths.get(key);
      if (!path) paths.set(key, (path = new Path2D()));
      path.moveTo(d.x + d.r, d.y);
      path.arc(d.x, d.y, d.r, 0, 6.2832);
    }
    for (const [key, path] of paths) {
      const t = Math.floor(key / 100) / 6;
      ctx.fillStyle = `rgba(${255 - 11 * t}, ${255 - 206 * t}, ${255 - 125 * t}, ${(key % 100) / 20})`;
      ctx.fill(path);
    }
  };

  const tick = () => {
    let active = false;
    const reach = w < 600 ? 55 : 110;
    for (const d of dots) {
      if (d.wait > 0) { d.wait--; active = true; } else { d.hx = d.nx; d.hy = d.ny; }
      const dx = d.x - mx, dy = d.y - my, dist = Math.hypot(dx, dy);
      if (dist < reach && dist > 0.1) {
        const f = (1 - dist / reach) * 2.6;
        d.vx += (dx / dist) * f; d.vy += (dy / dist) * f;
      }
      d.vx = (d.vx + (d.hx - d.x) * 0.045) * 0.82;
      d.vy = (d.vy + (d.hy - d.y) * 0.045) * 0.82;
      d.x += d.vx; d.y += d.vy;
      d.al += (d.ta - d.al) * 0.1;
      if (Math.abs(d.vx) + Math.abs(d.vy) > 0.04 || Math.abs(d.ta - d.al) > 0.02) active = true;
    }
    // po doznení (bez kurzora) sadnú bodky presne do mriežky
    if (!active && mx < -9999) for (const d of dots) { d.x = d.hx; d.y = d.hy; d.vx = d.vy = 0; d.al = d.ta; }
    draw();
    raf = active ? requestAnimationFrame(tick) : 0;
  };
  const wake = () => { if (seen && !still && !raf) raf = requestAnimationFrame(tick); };

  // striedanie tvarov beží len vtedy, keď je plátno na obrazovke
  const cycle = () => {
    clearTimeout(timer);
    if (!visible || document.hidden || shapes.length < 2) return;
    timer = setTimeout(() => {
      current = (current + 1) % shapes.length;
      aim(current);
      wake();
      cycle();
    }, HOLD);
  };

  box.addEventListener('pointermove', (e) => {
    const r = canvas.getBoundingClientRect();
    mx = e.clientX - r.left; my = e.clientY - r.top; wake();
  });
  ['pointerleave', 'pointercancel', 'pointerup'].forEach((type) => box.addEventListener(type, () => { mx = my = -1e4; wake(); }));
  document.addEventListener('visibilitychange', cycle);

  logo.onload = () => {
    if ('crop' in box.dataset) crop = inkBounds(logo);
    build();
    new IntersectionObserver((entries) => {
      visible = entries[entries.length - 1].isIntersecting;
      if (visible && !seen) { seen = true; wake(); }
      cycle();
    }, { threshold: 0.35 }).observe(box);
    let last = w;
    addEventListener('resize', () => { if (box.clientWidth !== last) { last = box.clientWidth; build(); wake(); } });
  };
  logo.src = box.dataset.dots;
});

// Úvod: stĺpce realizácií sa mimo obrazovky neanimujú.
(() => {
  const wall = document.querySelector('[data-wall]');
  if (wall) new IntersectionObserver((e) => wall.classList.toggle('is-off', !e[0].isIntersecting)).observe(wall);
})();

// Video v pozadí sekcie: stiahne sa a hrá len vtedy, keď ho je vidno.
document.querySelectorAll('[data-ambient]').forEach((video) => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  new IntersectionObserver((entries) => {
    if (entries[entries.length - 1].isIntersecting) video.play()?.catch(() => {});
    else video.pause();
  }, { rootMargin: '200px 0px' }).observe(video.parentElement);
});

// Guľa z bodiek: pomaly sa otáča, niekoľko bodov "svieti" ako miesta, kde vás hľadajú.
(() => {
  const canvas = document.querySelector('[data-globe]');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const N = 800, TILT = 0.42;
  // rovnomerné rozloženie bodov po guli (Fibonacciho špirála)
  const points = Array.from({ length: N }, (_, i) => {
    const y = 1 - (i / (N - 1)) * 2, r = Math.sqrt(1 - y * y), a = i * 2.399963;
    return { x: Math.cos(a) * r, y, z: Math.sin(a) * r, hot: i % 67 === 30 };
  });
  let size = 0, raf = 0, visible = false, drawn = 0;

  const resize = () => {
    size = canvas.clientWidth;
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    canvas.width = canvas.height = size * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    draw(0);
  };

  const draw = (time) => {
    ctx.clearRect(0, 0, size, size);
    const angle = still ? 0.6 : time * 0.00016;
    const c = Math.cos(angle), s = Math.sin(angle), ct = Math.cos(TILT), st = Math.sin(TILT);
    const R = size * 0.46, mid = size / 2;
    points.forEach((p, i) => {
      const x = p.x * c + p.z * s, z0 = p.z * c - p.x * s;
      const y = p.y * ct - z0 * st, z = p.y * st + z0 * ct;
      const depth = (z + 1) / 2; // 0 = vzadu, 1 = vpredu
      const px = mid + x * R, py = mid + y * R;
      if (p.hot && z > 0) {
        const pulse = ((time * 0.0006 + i * 0.13) % 1);
        ctx.strokeStyle = 'rgba(244, 49, 130, ' + ((1 - pulse) * depth * 0.8).toFixed(3) + ')';
        ctx.lineWidth = 1.2;
        ctx.beginPath(); ctx.arc(px, py, 3 + pulse * 13, 0, 6.2832); ctx.stroke();
      }
      ctx.fillStyle = p.hot ? 'rgba(244, 49, 130, ' + (0.3 + depth * 0.7).toFixed(3) + ')' : 'rgba(255, 255, 255, ' + (0.05 + depth * depth * 0.5).toFixed(3) + ')';
      ctx.beginPath(); ctx.arc(px, py, (p.hot ? 3.2 : 0.7 + depth * 1.2), 0, 6.2832); ctx.fill();
    });
  };

  const tick = (time) => {
    if (time - drawn >= 32) { drawn = time; draw(time); }
    raf = visible && !document.hidden ? requestAnimationFrame(tick) : 0;
  };
  const wake = () => { if (!still && visible && !raf) raf = requestAnimationFrame(tick); };

  resize();
  addEventListener('resize', resize);
  document.addEventListener('visibilitychange', wake);
  new IntersectionObserver((entries) => { visible = entries[entries.length - 1].isIntersecting; wake(); }).observe(canvas);
})();

// Automaticky prehrávané videá (napr. žiara pri výzve) bežia len vtedy, keď sú na obrazovke.
document.querySelectorAll('video[autoplay]:not([data-ambient])').forEach((video) => {
  if (!('IntersectionObserver' in window)) return;
  new IntersectionObserver((entries) => {
    if (entries[entries.length - 1].isIntersecting) video.play()?.catch(() => {});
    else video.pause();
  }, { rootMargin: '100px 0px' }).observe(video);
});
