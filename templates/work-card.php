<?php
/**
 * Karta projektu v portfóliu: obrázok vypĺňa celú plochu (web naležato, fotografia ako plagát).
 * Očakáva $p (riadok projektu).
 */
$isWeb = ($p['category_slug'] ?? '') !== 'foto';
?>
<a href="/projekt?slug=<?= urlencode($p['slug']) ?>" class="work work--<?= $isWeb ? 'web' : 'foto' ?>" data-category="<?= h($p['category_slug']) ?>">
  <span class="work__stage">
    <img src="<?= h(thumb(cover_image($p), $isWeb ? 1200 : 960)) ?>" alt="<?= h(field($p, 'title')) ?>" loading="lazy" decoding="async">
  </span>
  <span class="work__info">
    <span class="work__text">
      <span class="work__title"><?= h(field($p, 'title')) ?></span>
      <span class="work__sub"><?= h($isWeb ? field($p, 'summary') : $p['client']) ?></span>
    </span>
    <span class="work__go" aria-hidden="true"><?= icon('arrow-up-right') ?></span>
  </span>
</a>
