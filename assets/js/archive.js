// Archív projektov: paralaxa a vrstvenie panelov. Hodnoty sa posielajú do CSS ako --p (príchod) a --c (prekrytie).
// Bez JavaScriptu alebo pri "obmedziť pohyb" ostane všetko v pokoji na svojom mieste.
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const clamp = (v) => Math.min(1, Math.max(0, v));
  const cases = [...document.querySelectorAll('.case')];
  const drift = [...document.querySelectorAll('[data-drift]')];
  let queued = false;

  const update = () => {
    queued = false;
    const vh = innerHeight;
    const shown = cases.filter((c) => c.offsetParent);
    // koľko z cesty od spodku obrazovky po miesto, kde panel zastane, má za sebou
    const arrived = shown.map((c) => {
      const stick = parseFloat(getComputedStyle(c).top) || vh * 0.15;
      return clamp((vh - c.getBoundingClientRect().top) / (vh - stick));
    });
    shown.forEach((c, i) => {
      c.style.setProperty('--p', arrived[i].toFixed(3));
      c.style.setProperty('--c', (arrived[i + 1] || 0).toFixed(3));
    });
    // ostatné prvky: 0 keď vchádzajú zospodu, 1 keď odchádzajú hore
    drift.forEach((el) => {
      const r = el.getBoundingClientRect();
      if (r.height) el.style.setProperty('--s', clamp((vh - r.top) / (vh + r.height)).toFixed(3));
    });
  };

  // Logá klientov: idú samy, skrolovanie ich posunie navyše; rady proti sebe. Beží len keď sú na obrazovke.
  const band = document.querySelector('.archive__clients');
  if (band) {
    const rows = [...band.querySelectorAll('.clients__row')];
    let raf = 0, clock = 0, last = 0;
    const move = (time) => {
      clock += Math.min(64, time - (last || time));
      last = time;
      const travel = clock * 0.045 + scrollY * 0.35;
      rows.forEach((row) => {
        const track = row.querySelector('.clients__track');
        const period = track.scrollWidth / 2; // zoznam je v páse dvakrát
        if (!period) return;
        const x = travel % period;
        track.style.transform = 'translate3d(' + (row.classList.contains('clients__row--reverse') ? x - period : -x) + 'px, 0, 0)';
      });
      raf = requestAnimationFrame(move);
    };
    new IntersectionObserver((entries) => {
      const on = entries[entries.length - 1].isIntersecting;
      if (on && !raf) { last = 0; raf = requestAnimationFrame(move); }
      else if (!on && raf) { cancelAnimationFrame(raf); raf = 0; }
    }, { rootMargin: '100px 0px' }).observe(band);
  }

  const queue = () => { if (!queued) { queued = true; requestAnimationFrame(update); } };
  document.documentElement.classList.add('has-archive');
  addEventListener('scroll', queue, { passive: true });
  addEventListener('resize', queue);
  addEventListener('load', queue);
  document.querySelector('[data-filter-bar]')?.addEventListener('click', () => setTimeout(queue, 50));
  update();
})();
