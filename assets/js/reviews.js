/* Slider recenzií: šípky, automatické posúvanie dookola (pozastaví sa pri myši / mimo obrazovky). */
(function () {
  'use strict';

  var root = document.querySelector('[data-reviews]');
  if (!root) return;
  var track = root.querySelector('[data-reviews-track]');
  var prev = root.querySelector('[data-reviews-prev]');
  var next = root.querySelector('[data-reviews-next]');
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ľavý okraj obsahu -> prvá karta lícuje s nadpisom, zvyšok ide až k okraju okna
  function setEdge() {
    var box = root.querySelector('.container');
    if (!box) return;
    var wrap = track.parentElement.getBoundingClientRect();
    var left = Math.max(0, wrap.left);
    var right = Math.max(0, document.documentElement.clientWidth - wrap.right);
    track.style.setProperty('--edge', Math.min(left, right) + 'px');
  }
  setEdge();
  window.addEventListener('resize', setEdge);

  // nekonečná slučka: za kartami sú ich dve kópie a poloha sa nebadane vracia o jednu sadu
  var originals = [].slice.call(track.querySelectorAll('.review'));
  for (var copy = 0; copy < 2; copy++) {
    originals.forEach(function (card) {
      var clone = card.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      track.appendChild(clone);
    });
  }
  function setWidth() { return track.children[originals.length].offsetLeft - originals[0].offsetLeft; }
  function jump(by) {
    // offsetWidth vynúti prepočet: bez neho by prehliadač kartu "prichytil" späť na pôvodné miesto
    track.style.scrollSnapType = 'none';
    void track.offsetWidth;
    track.scrollLeft += by;
    void track.offsetWidth;
    track.style.scrollSnapType = '';
  }
  var settle;
  track.addEventListener('scroll', function () {
    clearTimeout(settle);
    settle = setTimeout(function () { if (track.scrollLeft >= setWidth() - 2) jump(-setWidth()); }, 160);
  }, { passive: true });

  function stepSize() {
    var card = track.querySelector('.review');
    if (!card) return track.clientWidth;
    return card.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
  }
  function go(dir) {
    if (dir > 0 && track.scrollLeft >= setWidth() - 2) jump(-setWidth());
    if (dir < 0 && track.scrollLeft < stepSize() - 2) jump(setWidth());
    track.scrollBy({ left: dir * stepSize(), behavior: 'smooth' });
  }

  prev.addEventListener('click', function () { go(-1); });
  next.addEventListener('click', function () { go(1); });
  track.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
    if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
  });

  if (reduceMotion) return;
  var paused = false, onScreen = false;
  root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') paused = true; });
  root.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') paused = false; });
  track.addEventListener('focusin', function () { paused = true; });
  track.addEventListener('focusout', function () { paused = false; });
  track.addEventListener('touchstart', function () { paused = true; }, { passive: true });
  track.addEventListener('touchend', function () { setTimeout(function () { paused = false; }, 4000); }, { passive: true });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (e) { onScreen = e[0].isIntersecting; }).observe(root);
  }
  setInterval(function () { if (!paused && onScreen && !document.hidden) go(1); }, 4000);
})();
