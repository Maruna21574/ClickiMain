<?php
/**
 * Živá ukážka vybraných projektov na úvode: okno prehliadača, v ktorom sa web sám posúva,
 * mobilná verzia a automatické striedanie projektov (assets/js/showcase.js).
 * Očakáva $featured (riadky projektov).
 */
if (empty($featured)) {
    return;
}
?>
<div class="showcase" data-showcase data-reveal>
  <div class="showcase__slides">
    <?php foreach ($featured as $i => $p):
        $isWeb = ($p['category_slug'] ?? '') === 'web';
        $title = field($p, 'title');
        $paths = array_column(get_project_images((int)$p['id']), 'image_path');
        // posledný obrázok webu býva mobilný náhľad — ide do telefónu
        $mobile = null;
        if ($isWeb && $paths && is_mobile_mockup(SITE_ROOT . end($paths))) {
            $mobile = array_pop($paths);
        }
        $screens = array_slice($paths ?: [cover_image($p)], 0, 6);
        $liveUrl = preg_match('#^https?://#i', $p['live_url'] ?? '') ? $p['live_url'] : '';
        $host = $liveUrl ? preg_replace('#^https?://(www\.)?#i', '', rtrim($liveUrl, '/')) : 'clicki.sk';
        $src = $i === 0 ? 'src' : 'data-src'; // ostatné slajdy sa načítajú až pred zobrazením
        $url = '/projekt?slug=' . urlencode($p['slug']);
    ?>
    <article class="showcase__slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide>
      <div class="showcase__info">
        <span class="showcase__cat"><?= h(cat_name($p)) ?></span>
        <h3><?= h($title) ?></h3>
        <p><?= h(field($p, 'summary')) ?></p>
        <div class="showcase__actions">
          <a href="/ponuka" class="btn btn--primary"><?= h(t('showcase.quote')) ?> <?= icon('arrow-right') ?></a>
          <a href="<?= h($url) ?>" class="btn btn--ghost"><?= h(t('showcase.view')) ?></a>
        </div>
        <?php if ($liveUrl): ?>
        <a href="<?= h($liveUrl) ?>" class="showcase__live" target="_blank" rel="noopener"><i></i><?= h($host) ?> <?= icon('arrow-up-right') ?></a>
        <?php endif; ?>
      </div>

      <div class="showcase__visual">
        <a href="<?= h($url) ?>" class="showcase__browser" tabindex="-1" aria-hidden="true">
          <span class="showcase__bar"><i></i><i></i><i></i><span><?= h($host) ?></span></span>
          <span class="showcase__screen">
            <span class="showcase__reel" data-reel>
              <?php foreach ($screens as $n => $screen): ?>
              <img <?= $src ?>="<?= h(thumb($screen, 1200)) ?>" alt="">
              <?php endforeach; ?>
            </span>
          </span>
        </a>
        <?php if ($mobile): ?>
        <div class="showcase__phone">
          <div class="pd-phone">
            <div class="pd-phone__frame">
              <div class="pd-phone__screen"><img <?= $src ?>="<?= h(thumb($mobile, 1200)) ?>" alt="<?= h($title) ?>"></div>
              <span class="pd-phone__island"></span>
              <span class="pd-phone__glare"></span>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="showcase__nav" hidden data-showcase-nav>
    <button type="button" class="showcase__toggle" data-toggle aria-pressed="false"
            data-pause="<?= h(t('showcase.pause')) ?>" data-play="<?= h(t('showcase.play')) ?>" aria-label="<?= h(t('showcase.pause')) ?>">
      <span aria-hidden="true"></span>
    </button>
    <div class="showcase__tabs">
      <?php foreach ($featured as $i => $p): ?>
      <button type="button" class="showcase__tab<?= $i === 0 ? ' is-active' : '' ?>" data-tab>
        <span class="showcase__progress"><i></i></span>
        <span class="showcase__tab-name"><?= h($p['client'] ?: field($p, 'title')) ?></span>
      </button>
      <?php endforeach; ?>
    </div>
  </div>
</div>
