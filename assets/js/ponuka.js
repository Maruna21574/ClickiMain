(function () {
  'use strict';

  /* Konfigurátor dopytu na ponuka.php — zostavuje zoznam výberu rovnako ako quote_selection() v inc/functions.php */
  var form = document.getElementById('quote-form');
  var cfgEl = document.getElementById('quote-config');
  if (!form || !cfgEl) return;
  var cfg = JSON.parse(cfgEl.textContent);

  var itemsEl = form.querySelector('[data-items]');
  var barType = form.querySelector('[data-bar-type]');
  var barCount = form.querySelector('[data-bar-count]');
  var checkIcon = itemsEl.querySelector('svg') ? itemsEl.querySelector('svg').outerHTML : '';

  function val(name) {
    var el = form.querySelector('[name="' + name + '"]:checked') || form.querySelector('[name="' + name + '"]:not([type="radio"]):not([type="checkbox"])');
    return el ? el.value : '';
  }

  // rovnaký text ako quote_pages() v inc/functions.php
  function pagesText(type) {
    var unsure = form.querySelector('[name="pages_unsure"]').checked;
    var box = form.querySelector('[data-pages]');
    box.classList.toggle('is-unsure', unsure);
    if (unsure) return cfg.i18n.unsure;
    var names = Array.prototype.map.call(form.querySelectorAll('[name="pagelist[]"]:checked'), function (el) { return cfg.pageList[el.value]; });
    var extra = Math.max(0, Math.min(20, parseInt(val('pages_extra'), 10) || 0));
    var count = Math.max(1, Math.min(type.pages.max, names.length + extra));
    if (extra) names.push(cfg.i18n.more.replace('%d', extra));
    return cfg.i18n.pages.replace('%d', count) + (names.length ? ' (' + names.join(', ') + ')' : '');
  }

  // "vybrať všetko / nič" a tlačidlá + − (bez JS sú skryté)
  form.querySelectorAll('[data-bulk], [data-step]').forEach(function (el) { el.hidden = false; });
  form.addEventListener('click', function (e) {
    var bulk = e.target.closest('[data-bulk-set]');
    var step = e.target.closest('[data-step]');
    if (bulk) {
      bulk.closest('fieldset').querySelectorAll('[name="features[]"]').forEach(function (box) { box.checked = bulk.getAttribute('data-bulk-set') === '1'; });
    } else if (step) {
      var input = form.querySelector('[name="pages_extra"]');
      input.value = Math.max(0, Math.min(20, (parseInt(input.value, 10) || 0) + +step.getAttribute('data-step')));
    } else return;
    update();
  });

  // dlhý zoznam sa dá posúvať — spodok sa plynule stratí, kým nie je zoskrolovaný dole
  function fadeList() {
    itemsEl.classList.toggle('is-more', itemsEl.scrollHeight - itemsEl.scrollTop - itemsEl.clientHeight > 4);
  }
  itemsEl.addEventListener('scroll', fadeList);
  addEventListener('resize', fadeList);

  // na mobile sú nepovinné kroky zbalené, otvoria sa ťuknutím na nadpis
  var phone = matchMedia('(max-width: 700px)');
  var folds = Array.prototype.filter.call(form.querySelectorAll('.quote-step'), function (step) {
    return step.hasAttribute('data-types') || step.querySelector('[name="care"]');
  });
  folds.forEach(function (step) {
    var title = step.querySelector('legend');
    step.classList.add('is-foldable');
    function toggle() {
      if (phone.matches) title.setAttribute('aria-expanded', step.classList.toggle('is-open'));
    }
    function sync() {
      if (phone.matches) {
        title.setAttribute('role', 'button');
        title.setAttribute('tabindex', '0');
        title.setAttribute('aria-expanded', step.classList.contains('is-open'));
      } else {
        ['role', 'tabindex', 'aria-expanded'].forEach(function (a) { title.removeAttribute(a); });
      }
    }
    title.addEventListener('click', toggle);
    title.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
    });
    phone.addEventListener('change', sync);
    sync();
  });

  function update() {
    // počet vybraných možností v zbalenom kroku
    folds.forEach(function (step) {
      step.setAttribute('data-count', step.querySelectorAll('input:checked:not([value="' + cfg.careNone + '"])').length);
    });
    var typeKey = cfg.types[val('type')] ? val('type') : Object.keys(cfg.types)[0];
    var type = cfg.types[typeKey];

    // zobraz len polia a skupiny, ktoré patria k zvolenému typu
    form.querySelectorAll('[data-show-for]').forEach(function (el) {
      el.hidden = el.getAttribute('data-show-for').split(' ').indexOf(typeKey) === -1;
    });
    form.querySelectorAll('[data-types]').forEach(function (el) {
      el.hidden = el.getAttribute('data-types').split(' ').indexOf(typeKey) === -1;
    });

    var list = [type.label];

    if (type.pages) list.push(pagesText(type));
    if (type.products && cfg.products[val('products')]) {
      list.push(cfg.products[val('products')]);
    }

    var chosen = Array.prototype.map.call(form.querySelectorAll('[name="features[]"]:checked'), function (el) { return el.value; });
    Object.keys(cfg.groups).forEach(function (gKey) {
      var g = cfg.groups[gKey];
      if (g.types.indexOf(typeKey) === -1) return;
      Object.keys(g.items).forEach(function (key) {
        if (chosen.indexOf(key) !== -1) list.push(g.items[key]);
      });
    });

    var langs = parseInt(val('languages'), 10) || 0;
    if (langs > 0 && cfg.languages[langs]) list.push(cfg.i18n.languages + ': ' + cfg.languages[langs]);

    var care = val('care');
    if (care && care !== cfg.careNone && cfg.care[care]) list.push(cfg.care[care]);
    if (form.querySelector('[name="express"]:checked')) list.push(cfg.express);

    itemsEl.innerHTML = '';
    list.forEach(function (label, i) {
      var li = document.createElement('li');
      li.innerHTML = checkIcon;
      var span = document.createElement('span');
      // zoznam stránok "Stránky: 5 (Domov, …)" ukážeme ako štítky
      var pages = type.pages && i === 1 && /^(.*?) \((.*)\)$/.exec(label);
      span.textContent = pages ? pages[1] : label;
      if (pages) {
        var chips = span.appendChild(document.createElement('span'));
        chips.className = 'quote-summary__chips';
        pages[2].split(', ').forEach(function (name) { chips.appendChild(document.createElement('i')).textContent = name; });
      }
      li.appendChild(span);
      itemsEl.appendChild(li);
    });

    fadeList();
    if (barType) barType.textContent = list[0];
    if (barCount) {
      barCount.hidden = list.length < 2;
      barCount.textContent = '+' + (list.length - 1);
    }
  }

  form.addEventListener('change', update);
  form.addEventListener('input', function (e) {
    if (e.target.type === 'number') update();
  });
  update();
})();
