<?php
/**
 * Hlavička podstránky v štýle úvodu: mriežka v pozadí, text vľavo, znak z bodiek vpravo (assets/js/motion.js).
 * Očakáva $hero:
 *   'title'   => nadpis (hotové HTML)
 *   'lead'    => text (voliteľné); 'eyebrow' sa nevypisuje
 *   'shapes'  => ['web' => 'Weby', ...]  tvary znaku a ich popisy, v poradí striedania
 *   'before', 'actions' => HTML nad nadpisom / pod textom (voliteľné)
 */
$shapes = $hero['shapes'] ?? ['logo' => 'Clicki'];
?>
<section class="hero hero--sub">
  <canvas class="hero__bg" data-hero-bg aria-hidden="true"></canvas>
  <div class="container hero__content hero__grid">
    <div>
      <?= $hero['before'] ?? '' ?>
      <h1 class="hero__title"><?= $hero['title'] ?></h1>
      <?php if (!empty($hero['lead'])): ?><p class="hero__subtitle lead"><?= h($hero['lead']) ?></p><?php endif; ?>
      <?php if (!empty($hero['actions'])): ?><div class="hero__actions"><?= $hero['actions'] ?></div><?php endif; ?>
    </div>
    <div class="hero-mark" data-dots="/assets/img/clicki_favicon_small.png" data-crop data-gap="62" data-tone="pink" data-shapes="<?= h(implode(',', array_keys($shapes))) ?>" data-labels="<?= h(json_encode(array_values($shapes), JSON_UNESCAPED_UNICODE)) ?>" aria-hidden="true"><canvas></canvas><p class="hero-mark__label" data-dots-label><?= h(reset($shapes)) ?></p></div>
  </div>
</section>
