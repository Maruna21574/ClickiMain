<?php
/**
 * Pravá strana úvodu: dva stĺpce realizácií, ktoré sa posúvajú proti sebe (hore / dole).
 * Berie webové projekty z portfólia; pohyb je v CSS, paralaxu pri scrolle pridáva assets/js/scroll.js.
 */
$works = get_projects('web');
if (count($works) < 4) {
    return;
}
// druhý stĺpec začína od polovice, aby vedľa seba neboli rovnaké weby
$half = (int)ceil(count($works) / 2);
$columns = [$works, array_merge(array_slice($works, $half), array_slice($works, 0, $half))];
?>
<div class="wall" data-wall>
  <div class="wall__tilt">
    <?php foreach ($columns as $c => $items): ?>
    <div class="wall__col<?= $c ? ' wall__col--down' : '' ?>">
      <div class="wall__track" style="--wall-time: <?= count($items) * ($c ? 10 : 8) ?>s">
        <?php for ($g = 0; $g < 2; $g++): ?>
        <ul class="wall__group"<?= ($c || $g) ? ' aria-hidden="true"' : '' ?>>
          <?php foreach ($items as $i => $p): $name = preg_replace('/\s+spol\.\s*s\.?\s?r\.\s?o\.$/u', '', $p['client'] ?: field($p, 'title')); ?>
          <li class="wall__card">
            <a href="/projekt?slug=<?= h(rawurlencode($p['slug'])) ?>"<?= ($c || $g) ? ' tabindex="-1"' : '' ?>>
              <img src="<?= h(thumb(cover_image($p))) ?>" alt="<?= h(field($p, 'title')) ?>" width="640" height="480" decoding="async" loading="lazy">
              <span><?= h($name) ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endfor; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
