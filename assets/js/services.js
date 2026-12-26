// Služby: výber karty ukáže len danú službu. Odkazy /sluzby#seo ju rovno otvoria.
// Bez JavaScriptu sú vypísané všetky služby pod sebou.
(() => {
  const root = document.querySelector('[data-svc]');
  if (!root) return;
  const cards = [...root.querySelectorAll('[data-go]')];
  const panels = [...root.querySelectorAll('[data-panel]')];
  const slugs = cards.map((c) => c.dataset.go);

  const select = (slug) => {
    cards.forEach((c) => c.setAttribute('aria-selected', String(c.dataset.go === slug)));
    panels.forEach((p) => p.classList.toggle('is-active', p.dataset.panel === slug));
    window.ScrollTrigger?.refresh();
  };
  // posunie tak, aby bol vybraný obsah na očiach (len keď nie je)
  const reveal = (slug) => {
    const panel = root.querySelector('[data-panel="' + slug + '"]');
    const top = panel.getBoundingClientRect().top;
    if (top > innerHeight * 0.6 || top < 0) scrollTo({ top: top + scrollY - 110, behavior: 'smooth' });
  };

  root.classList.add('is-ready');
  select(slugs[0]);
  cards.forEach((c) => c.addEventListener('click', () => {
    select(c.dataset.go);
    history.replaceState(null, '', '#' + c.dataset.go);
    reveal(c.dataset.go);
  }));

  const fromHash = () => {
    const slug = location.hash.slice(1);
    if (!slugs.includes(slug)) return;
    select(slug);
    requestAnimationFrame(() => reveal(slug));
  };
  addEventListener('hashchange', fromHash);
  // odkaz v menu na tej istej stránke
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href*="#"]');
    if (!a || a.pathname !== location.pathname || !slugs.includes(a.hash.slice(1))) return;
    e.preventDefault();
    history.replaceState(null, '', a.hash);
    fromHash();
  }, true);
  addEventListener('load', fromHash);
})();
