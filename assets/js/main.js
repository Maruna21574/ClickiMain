(function () {
  'use strict';

  document.documentElement.classList.replace('no-js', 'js');

  /* ---------- header scroll state ---------- */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- floating scroll-to-top ---------- */
  var scrollTopBtn = document.querySelector('.scroll-top');
  if (scrollTopBtn) {
    var toggleScrollTop = function () {
      scrollTopBtn.classList.toggle('is-visible', window.scrollY > 600);
    };
    toggleScrollTop();
    window.addEventListener('scroll', toggleScrollTop, { passive: true });
    scrollTopBtn.addEventListener('click', function () {
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });
  }

  /* ---------- hlavné menu: podmenu a mobilné menu ---------- */
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.main-nav');
  if (header && toggle && nav) {
    var mobile = window.matchMedia('(max-width: 960px)');
    var subs = Array.prototype.slice.call(header.querySelectorAll('.nav-item--sub'));
    var timer;
    var outside = document.querySelectorAll('main, .site-footer');

    var setSub = function (item, open) {
      item.classList.toggle('is-open', open);
      item.querySelector('.sub-toggle').setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    var openOnly = function (item) {
      clearTimeout(timer);
      subs.forEach(function (s) { setSub(s, s === item); });
      header.classList.toggle('has-sub-open', !!item && !mobile.matches);
    };
    var setNav = function (open) {
      nav.classList.toggle('is-open', open);
      header.classList.toggle('nav-is-open', open);
      document.body.classList.toggle('nav-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
      outside.forEach(function (el) { el.inert = open; });
      if (!open) openOnly(null);
    };

    toggle.addEventListener('click', function () { setNav(!nav.classList.contains('is-open')); });

    subs.forEach(function (item) {
      var button = item.querySelector('.sub-toggle');
      var link = item.querySelector('[data-sub-link]');
      button.addEventListener('click', function () { openOnly(item.classList.contains('is-open') ? null : item); });
      // na mobile ťuknutie na názov sekciu rozbalí (odkaz na celú stránku je vnútri)
      if (link) link.addEventListener('click', function (e) {
        if (mobile.matches) { e.preventDefault(); openOnly(item.classList.contains('is-open') ? null : item); }
      });
      item.addEventListener('pointerenter', function (e) {
        if (!mobile.matches && e.pointerType === 'mouse') openOnly(item);
      });
      item.addEventListener('pointerleave', function (e) {
        if (!mobile.matches && e.pointerType === 'mouse') { clearTimeout(timer); timer = setTimeout(function () { openOnly(null); }, 220); }
      });
      item.addEventListener('focusout', function (e) {
        if (!mobile.matches && e.relatedTarget && !item.contains(e.relatedTarget)) setSub(item, false), header.classList.toggle('has-sub-open', !!header.querySelector('.nav-item--sub.is-open'));
      });
    });

    nav.addEventListener('click', function (e) {
      var a = e.target.closest('a');
      // názov sekcie s podmenu na mobile len rozbaľuje; ostatné odkazy menu zavrú,
      // aj keď klik prevzal iný skript (napr. výber služby na stránke, kde už sme)
      if (!a || (mobile.matches && a.hasAttribute('data-sub-link'))) return;
      setNav(false);
    });
    document.addEventListener('click', function (e) {
      if (!mobile.matches && !e.target.closest('.nav-item--sub')) openOnly(null);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      var open = header.querySelector('.nav-item--sub.is-open');
      if (nav.classList.contains('is-open')) { setNav(false); toggle.focus(); }
      else if (open) { openOnly(null); open.querySelector('.sub-toggle').focus(); }
    });
    mobile.addEventListener('change', function () { setNav(false); });
    window.addEventListener('pageshow', function (e) { if (e.persisted) setNav(false); });
  }

  /* ---------- scroll reveal ---------- */
  var revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* ---------- animated counters ---------- */
  var counters = document.querySelectorAll('[data-counter]');
  if (counters.length && 'IntersectionObserver' in window) {
    var animateCounter = function (el) {
      var raw = el.textContent.trim();
      var match = raw.match(/^([\d.,]+)(.*)$/);
      if (!match) return;
      var target = parseFloat(match[1].replace(',', '.'));
      var suffix = match[2] || '';
      var isInt = Number.isInteger(target);
      var duration = 1400;
      var start = null;
      var from = 0;
      function step(ts) {
        if (start === null) start = ts;
        var progress = Math.min((ts - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var value = from + (target - from) * eased;
        el.textContent = (isInt ? Math.round(value) : value.toFixed(1)) + suffix;
        if (progress < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    };
    var cIo = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          cIo.unobserve(entry.target);
        }
      });
    }, { threshold: 0.6 });
    counters.forEach(function (el) { cIo.observe(el); });
  }

  /* ---------- FAQ accordion ---------- */
  document.querySelectorAll('.faq-item').forEach(function (item) {
    var btn = item.querySelector('.faq-item__q');
    var answer = item.querySelector('.faq-item__a');
    if (!btn || !answer) return;
    btn.addEventListener('click', function () {
      var isOpen = item.classList.contains('is-open');
      document.querySelectorAll('.faq-item.is-open').forEach(function (other) {
        if (other !== item) {
          other.classList.remove('is-open');
          other.querySelector('.faq-item__a').style.maxHeight = null;
          other.querySelector('.faq-item__q').setAttribute('aria-expanded', 'false');
        }
      });
      if (isOpen) {
        item.classList.remove('is-open');
        answer.style.maxHeight = null;
        btn.setAttribute('aria-expanded', 'false');
      } else {
        item.classList.add('is-open');
        answer.style.maxHeight = answer.scrollHeight + 'px';
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });
})();

/* ---------- rozbaľovací zoznam v štýle webu; pôvodný <select> ostáva vo formulári ---------- */
document.querySelectorAll('select[data-select]').forEach(function (select, n) {
  var wrap = document.createElement('div');
  var btn = document.createElement('button');
  var label = document.createElement('span');
  var list = document.createElement('ul');
  var active = 0;
  var name = select.getAttribute('aria-label') || (select.labels && select.labels[0] ? select.labels[0].textContent.trim() : '');
  wrap.className = 'sel';
  btn.type = 'button';
  btn.className = 'sel__btn';
  btn.setAttribute('role', 'combobox');
  btn.setAttribute('aria-haspopup', 'listbox');
  btn.setAttribute('aria-expanded', 'false');
  btn.setAttribute('aria-controls', 'sel-' + n);
  list.id = 'sel-' + n;
  list.className = 'sel__list';
  list.setAttribute('role', 'listbox');
  list.setAttribute('aria-label', name);
  var items = [].map.call(select.options, function (option, i) {
    var li = document.createElement('li');
    li.id = 'sel-' + n + '-' + i;
    li.setAttribute('role', 'option');
    li.textContent = option.textContent;
    li.addEventListener('pointermove', function () { mark(i); });
    li.addEventListener('click', function () { choose(i); });
    list.appendChild(li);
    return li;
  });
  function sync() {
    label.textContent = select.options[select.selectedIndex].textContent;
    btn.setAttribute('aria-label', name + ': ' + label.textContent);
    items.forEach(function (li, i) { li.setAttribute('aria-selected', i === select.selectedIndex ? 'true' : 'false'); });
  }
  function mark(i) {
    active = Math.max(0, Math.min(items.length - 1, i));
    items.forEach(function (li, j) { li.classList.toggle('is-active', j === active); });
    btn.setAttribute('aria-activedescendant', items[active].id);
  }
  function open(state) {
    if (state) {
      var r = btn.getBoundingClientRect();
      wrap.classList.toggle('is-up', window.innerHeight - r.bottom < 320 && r.top > 320);
      mark(select.selectedIndex);
    } else btn.removeAttribute('aria-activedescendant');
    wrap.classList.toggle('is-open', state);
    btn.setAttribute('aria-expanded', state ? 'true' : 'false');
  }
  function choose(i) {
    select.selectedIndex = i;
    select.dispatchEvent(new Event('change', { bubbles: true }));
    sync();
    open(false);
    btn.focus({ preventScroll: true });
  }
  btn.addEventListener('click', function () { open(!wrap.classList.contains('is-open')); });
  btn.addEventListener('keydown', function (e) {
    var isOpen = wrap.classList.contains('is-open');
    var move = { ArrowDown: active + 1, ArrowUp: active - 1, Home: 0, End: items.length - 1 }[e.key];
    if (move !== undefined) { e.preventDefault(); if (!isOpen) open(true); else mark(move); }
    else if (isOpen && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); choose(active); }
    else if (isOpen && e.key === 'Escape') { e.preventDefault(); open(false); }
    else if (e.key === 'Tab') open(false);
  });
  document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) open(false); });

  select.parentNode.insertBefore(wrap, select);
  btn.appendChild(label);
  btn.insertAdjacentHTML('beforeend', '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>');
  select.tabIndex = -1;
  select.setAttribute('aria-hidden', 'true');
  wrap.append(select, btn, list);
  sync();
});

/* Ponuka jazyka podľa prehliadača. Nepresmerúva (Google by inak nevidel všetky verzie), len ponúkne odkaz. */
(() => {
  const page = document.documentElement.lang.slice(0, 2);
  const pref = (navigator.languages?.[0] || navigator.language || '').slice(0, 2).toLowerCase();
  if (!pref || page !== 'sk' || pref === 'sk') return;
  let seen = false;
  try { seen = !!localStorage.getItem('clicki-lang-hint'); } catch (e) {}
  if (seen) return;
  const code = pref === 'cs' ? 'cs' : 'en';
  const link = document.querySelector(`link[rel="alternate"][hreflang="${code}"]`);
  if (!link) return;
  const text = code === 'cs' ? ['Zobrazit web česky', 'Zavřít'] : ['View this site in English', 'Close'];
  const url = new URL(link.href);
  const bar = document.createElement('div');
  bar.className = 'lang-hint';
  bar.innerHTML = `<a lang="${code}" href="${url.pathname}${url.search}">${text[0]} →</a><button type="button" aria-label="${text[1]}">×</button>`;
  const done = () => { try { localStorage.setItem('clicki-lang-hint', '1'); } catch (e) {} };
  bar.querySelector('a').addEventListener('click', done);
  bar.querySelector('button').addEventListener('click', () => { done(); bar.remove(); });
  document.body.append(bar);
})();

/* Na telefóne sa plávajúce tlačidlo skryje, keď je na obrazovke päta. */
(() => {
  const footer = document.querySelector('.site-footer');
  if (!footer || !('IntersectionObserver' in window)) return;
  new IntersectionObserver(([e]) => document.body.classList.toggle('at-footer', e.isIntersecting)).observe(footer);
})();
