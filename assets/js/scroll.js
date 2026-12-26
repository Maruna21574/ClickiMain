// Scrollom riadené efekty (GSAP ScrollTrigger). Všetko je nadstavba: bez knižníc alebo
// pri "obmedziť pohyb" stránka funguje a vyzerá normálne.
(() => {
  if (!window.gsap || !window.ScrollTrigger || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const { gsap, ScrollTrigger } = window;
  gsap.registerPlugin(ScrollTrigger);
  ScrollTrigger.config({ ignoreMobileResize: true });
  document.documentElement.classList.add('has-motion');

  // koliesko ostáva natívne: prehliadač scrolluje mimo hlavného vlákna, takže ho animácie nebrzdia

  const mm = gsap.matchMedia();

  // ---------- úvod: vrstvy sa pri odchode rozídu do hĺbky ----------
  const hero = document.querySelector('.hero--wall, .hero--sub');
  if (hero) {
    mm.add('(min-width: 961px)', () => {
      const tl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
      tl.to(hero.querySelector('.hero__grid > div'), { y: -130, autoAlpha: 0.15 }, 0)
        // paralaxa: pri scrolle sa stĺpce rozídu ešte výraznejšie
        .to(hero.querySelector('.hero-mark'), { y: 120, autoAlpha: 0.2 }, 0)
        .to(hero.querySelectorAll('.wall__col'), { y: (i) => (i ? 170 : -170) }, 0)
        .to(hero.querySelector('.hero__bg'), { y: 180 }, 0);
    });
  }

  // ---------- postup spolupráce: obrazovka stojí, kroky sa striedajú ----------
  const process = document.querySelector('[data-process]');
  if (process) {
    mm.add('(min-width: 961px) and (min-height: 620px)', () => {
      const steps = [...process.querySelectorAll('.timeline__step')];
      process.classList.add('is-pinned');
      const bar = document.createElement('div');
      bar.className = 'process__bar';
      bar.setAttribute('aria-hidden', 'true');
      bar.innerHTML = steps.map(() => '<i><b></b></i>').join('');
      process.querySelector('.container').appendChild(bar);
      const fills = bar.querySelectorAll('b');
      const parts = (s) => s.querySelectorAll('h3, p, .timeline__node');
      steps.slice(1).forEach((s) => { gsap.set(s, { opacity: 0 }); gsap.set(parts(s), { yPercent: 60, opacity: 0 }); });

      const tl = gsap.timeline({ scrollTrigger: { trigger: process, start: 'top top', end: () => '+=' + innerHeight * 2.4, pin: true, scrub: 0.5, invalidateOnRefresh: true } });
      steps.forEach((step, i) => {
        tl.to(fills[i], { scaleX: 1, duration: 1, ease: 'none' }, i);
        const next = steps[i + 1];
        if (!next) return;
        tl.to(parts(step), { yPercent: -60, opacity: 0, duration: 0.22, stagger: 0.03, ease: 'power2.in' }, i + 0.68)
          .to(step, { opacity: 0, duration: 0.1 }, i + 0.9)
          .to(next, { opacity: 1, duration: 0.1 }, i + 0.9)
          .to(parts(next), { yPercent: 0, opacity: 1, duration: 0.24, stagger: 0.03, ease: 'power2.out' }, i + 0.92);
      });
      return () => { process.classList.remove('is-pinned'); bar.remove(); };
    });
  }

  // ---------- "prečo my": stĺpce prichádzajú z rôznej hĺbky ----------
  mm.add('(min-width: 961px)', () => {
    gsap.utils.toArray('.why-col').forEach((col, i) => {
      gsap.fromTo(col, { y: 50 + i * 45 }, { y: 0, ease: 'none', scrollTrigger: { trigger: col.parentNode, start: 'top bottom', end: 'top 45%', scrub: true } });
    });
  });

  // ---------- portfólio: fotky sa odkryjú spod opony ----------
  const shots = gsap.utils.toArray('.project-card');
  if (shots.length) {
    gsap.set(shots, { clipPath: 'inset(100% 0% 0% 0%)' });
    ScrollTrigger.batch(shots, {
      start: 'top 92%',
      once: true,
      onEnter: (els) => gsap.to(els, { clipPath: 'inset(0% 0% 0% 0%)', duration: 0.9, stagger: 0.12, ease: 'power3.inOut', clearProps: 'clipPath' }),
    });
  }

  // po prefiltrovaní portfólia sa karty presunú — prepočítať miesta, inak by ostali zakryté
  document.querySelector('.filter-bar, [data-filter]')?.parentNode.addEventListener('click', () => setTimeout(() => ScrollTrigger.refresh(), 450));
  addEventListener('load', () => ScrollTrigger.refresh());
})();
