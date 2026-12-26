<?php
/**
 * Veľká plocha webového projektu v archíve: panely sa pri skrolovaní vrstvia (assets/js/archive.js).
 * Očakáva $p (riadok projektu), $no (poradie) a $total (počet).
 */
$cover = cover_image($p);
[$name, $kicker] = array_pad(preg_split('/\s+[—–]\s+/u', field($p, 'title'), 2), 2, '');
$host = preg_match('#^https?://#i', (string)($p['live_url'] ?? '')) ? preg_replace('#^https?://(www\.)?#i', '', rtrim($p['live_url'], '/')) : '';
$tags = array_slice(array_values(array_filter(array_map('trim', explode(',', field($p, 'tags'))))), 0, 3);
$images = get_project_images((int)$p['id']);
$last = $images ? end($images)['image_path'] : '';
$phone = $last !== '' && is_mobile_mockup(SITE_ROOT . $last) ? $last : '';
$url = '/projekt?slug=' . urlencode($p['slug']);
?>
<article class="case" data-category="<?= h($p['category_slug']) ?>" style="--hue: <?= image_hue($cover) ?>; --i: <?= $no - 1 ?>">
  <div class="case__panel">
    <div class="case__text">
      <p class="case__no"><b><?= sprintf('%02d', $no) ?></b> / <?= sprintf('%02d', $total) ?></p>
      <h3><?= h($name) ?></h3>
      <?php if ($kicker !== ''): ?><p class="case__kicker"><?= h($kicker) ?></p><?php endif; ?>
      <p class="case__sum"><?= h(field($p, 'summary')) ?></p>
      <?php if ($tags): ?><ul class="case__tags"><?php foreach ($tags as $tag): ?><li><?= h($tag) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <a href="<?= h($url) ?>" class="case__link"><?= h(t('portfolio.view')) ?> <span><?= icon('arrow-up-right') ?></span></a>
    </div>
    <a href="<?= h($url) ?>" class="case__stage" tabindex="-1" aria-hidden="true">
      <span class="case__window">
        <span class="case__bar"><i></i><i></i><i></i><b><?= h($host) ?></b></span>
        <img src="<?= h(thumb($cover, 1200)) ?>" alt="" loading="lazy" decoding="async">
      </span>
      <?php if ($phone): ?><span class="case__phone"><span class="case__screen"><img src="<?= h($phone) ?>" alt="" loading="lazy" decoding="async"></span></span><?php endif; ?>
    </a>
  </div>
</article>
