<?php
/**
 * "Najčastejšie hľadané" s bodkovou guľou. Používa sa na úvode aj na podstránkach.
 */
$topicSlugs = ['tvorba-webstranok', 'web-na-mieru', 'tvorba-eshopov', 'svadobna-fotografia', 'seo-optimalizacia', 'sprava-webu'];
?>
<section class="section section--tight topics">
  <div class="container">
    <canvas class="globe" data-globe aria-hidden="true"></canvas>
    <div class="section-head" data-reveal>
      <p class="eyebrow"><?= h(t('home.topics.eyebrow')) ?></p>
      <h2><?= h(t('home.topics.title')) ?></h2>
    </div>
    <ul class="topic-links" data-reveal>
      <?php foreach (array_intersect_key(landing_pages(), array_flip($topicSlugs)) as $lpSlug => $lpItem): ?>
      <li><a href="/<?= h($lpSlug) ?>"><?= h($lpSlug === 'svadobna-fotografia' ? td('services')['foto']['title'] : $lpItem['nav']) ?> <?= icon('arrow-up-right') ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
