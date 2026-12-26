/* Živá ukážka projektov na úvode: posúvanie screenshotov a automatické striedanie projektov. */
(function () {
  var root = document.querySelector('[data-showcase]');
  if (!root) return;
  var slides = [].slice.call(root.querySelectorAll('[data-slide]'));
  var tabs = [].slice.call(root.querySelectorAll('[data-tab]'));
  var toggle = root.querySelector('[data-toggle]');
  var STEP = 1700; // ako dlho stojí jeden pohľad na web (ms)

  var current = 0, elapsed = 0, last = null, raf = null;
  var visible = false, hovering = false;
  var paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function load(slide) {
    slide.querySelectorAll('img[data-src]').forEach(function (img) {
      img.src = img.dataset.src;
      img.removeAttribute('data-src');
    });
  }

  function frames(slide) { return slide.querySelectorAll('[data-reel] img').length; }

  function duration(slide) { return Math.max(4, frames(slide)) * STEP; }

  function scrollTo(slide, frame) {
    slide.querySelector('[data-reel]').style.transform = 'translateY(' + (-100 * frame) + '%)';
  }

  function show(index) {
    current = (index + slides.length) % slides.length;
    elapsed = 0;
    load(slides[current]);
    load(slides[(current + 1) % slides.length]);
    scrollTo(slides[current], 0);
    slides.forEach(function (s, i) {
      s.classList.toggle('is-active', i === current);
    });
    tabs.forEach(function (t, i) {
      t.classList.toggle('is-active', i === current);
      t.setAttribute('aria-current', i === current ? 'true' : 'false');
      t.querySelector('i').style.transform = 'scaleX(0)';
    });
    // vybraný projekt nech je vidno aj v posúvateľnom rade na mobile
    var row = tabs[current].parentNode;
    row.scrollTo({ left: tabs[current].offsetLeft - row.offsetLeft, behavior: 'smooth' });
  }

  function tick(now) {
    raf = null;
    if (!visible || paused || hovering) { last = null; return; }
    if (last !== null) elapsed += Math.min(now - last, 100);
    last = now;
    var slide = slides[current];
    var total = duration(slide);
    if (elapsed >= total) {
      show(current + 1);
    } else {
      scrollTo(slide, Math.min(frames(slide) - 1, Math.floor(elapsed / STEP)));
      tabs[current].querySelector('i').style.transform = 'scaleX(' + (elapsed / total) + ')';
    }
    run();
  }

  function run() {
    if (raf === null && visible && !paused && !hovering) raf = requestAnimationFrame(tick);
  }

  function renderToggle() {
    toggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
    toggle.setAttribute('aria-label', toggle.getAttribute(paused ? 'data-play' : 'data-pause'));
    root.classList.toggle('is-paused', paused);
  }

  toggle.addEventListener('click', function () {
    paused = !paused;
    renderToggle();
    run();
  });
  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { show(i); run(); });
  });
  // kým si návštevník prezerá okno alebo číta text, projekt sa neprepne
  root.querySelector('.showcase__slides').addEventListener('pointerenter', function (e) {
    if (e.pointerType === 'mouse') hovering = true;
  });
  root.querySelector('.showcase__slides').addEventListener('pointerleave', function () {
    hovering = false;
    run();
  });

  root.querySelector('[data-showcase-nav]').hidden = false;
  renderToggle();

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      visible = entries[0].isIntersecting;
      if (visible) { load(slides[current]); load(slides[(current + 1) % slides.length]); run(); }
    }, { threshold: 0.25 }).observe(root);
  } else {
    visible = true;
    run();
  }
})();
