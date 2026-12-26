<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.home_title');
$pageDesc = t('meta.home_desc');
$activeNav = 'home';

$homeFaq = td('home.faq');
$headExtra = '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $homeFaq),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . "</script>\n";

$serviceIcons = [
    'web' => 'code',
    'seo' => 'search',
    'sprava-webu' => 'shield',
    'socialne-siete' => 'share',
    'grafika' => 'palette',
    'foto' => 'camera',
];
$services = td('services');
$featured = get_projects(null, 6, true);

require __DIR__ . '/templates/header.php';
?>

<section class="hero hero--wall">
  <canvas class="hero__bg" data-hero-bg aria-hidden="true"></canvas>
  <div class="container hero__content hero__grid">
    <div>
    <h1 class="hero__title">
      <span class="line"><?= h(t('home.hero.title_start')) ?></span>
      <span class="line text-gradient--animated"><?= h(t('home.hero.title_highlight')) ?></span>
    </h1>
    <p class="hero__subtitle lead"><?= brand(t('home.hero.subtitle')) ?></p>
    <div class="hero__actions">
      <a href="/ponuka" class="btn btn--primary"><?= h(t('home.hero.cta_primary')) ?> <?= icon('arrow-right') ?></a>
      <a href="/portfolio" class="btn btn--ghost"><?= h(t('home.hero.cta_secondary')) ?> <?= icon('arrow-right') ?></a>
    </div>
    </div>
    <div class="hero-mark" data-dots="/assets/img/clicki_favicon_small.png" data-crop data-gap="62" data-tone="pink" data-labels="<?= h(json_encode(['Clicki', t('hero.morph.web'), t('hero.morph.app'), 'SEO', t('hero.morph.photo')], JSON_UNESCAPED_UNICODE)) ?>" aria-hidden="true"><canvas></canvas><p class="hero-mark__label" data-dots-label>Clicki</p></div>
  </div>
  <?php require __DIR__ . '/templates/hero-wall.php'; // skryté cez CSS (.wall), ostáva pripravené ?>
  <div class="hero__scroll">
    <span class="hero__scroll-line"><span class="scroll-cue__dot" style="position:absolute;top:0;left:-2px;width:5px;height:5px;border-radius:50%;background:var(--pink);"></span></span>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="grid stats-grid" data-reveal>
      <div class="stat"><div class="stat__value" data-counter><?= h(t('home.stats.1_value')) ?></div><div class="stat__label"><?= h(t('home.stats.1_label')) ?></div></div>
      <div class="stat"><div class="stat__value" data-counter><?= h(t('home.stats.2_value')) ?></div><div class="stat__label"><?= h(t('home.stats.2_label')) ?></div></div>
      <div class="stat"><div class="stat__value" data-counter><?= h(t('home.stats.3_value')) ?></div><div class="stat__label"><?= h(t('home.stats.3_label')) ?></div></div>
      <div class="stat"><div class="stat__value" data-counter><?= h(t('home.stats.4_value')) ?></div><div class="stat__label"><?= h(t('home.stats.4_label')) ?></div></div>
    </div>
  </div>
</section>

<section class="section section--alt">
  <div class="container home-split">
    <div class="home-split__head" data-reveal>
      <p class="eyebrow"><?= h(t('home.services.eyebrow')) ?></p>
      <h2><?= h(t('home.services.title')) ?></h2>
      <p class="lead"><?= h(t('home.services.subtitle')) ?></p>
      <a href="/sluzby" class="btn btn--chrome"><?= h(t('home.services.link')) ?> <?= icon('arrow-right') ?></a>
    </div>

    <ul class="svc-rows" data-reveal>
      <?php foreach ($services as $slug => $svc): ?>
      <li>
        <a href="/sluzby#<?= h($slug) ?>" class="svc-row">
          <?= icon($serviceIcons[$slug] ?? 'star', 'svc-row__icon') ?>
          <h3><?= h($svc['title']) ?></h3>
          <p><?= h($svc['teaser']) ?></p>
          <?= icon('arrow-up-right', 'svc-row__arrow') ?>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section process" data-process>
  <div class="container">
    <div class="section-head" data-reveal>
      <p class="eyebrow"><?= h(t('home.process.eyebrow')) ?></p>
      <h2><?= h(t('home.process.title')) ?></h2>
    </div>
    <ol class="timeline" data-reveal>
      <?php foreach (td('process') as $i => $step): ?>
      <li class="timeline__step" data-n="<?= sprintf('%02d', $i + 1) ?>">
        <span class="timeline__node"><?= icon(['mail', 'palette', 'code', 'shield'][$i] ?? 'check') ?></span>
        <h3><?= h($step['title']) ?></h3>
        <p><?= h($step['desc']) ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section section--alt">
  <div class="container">
    <?php require __DIR__ . '/templates/showcase.php'; ?>

    <div class="text-center" style="margin-top:3rem;">
      <a href="/portfolio" class="btn btn--ghost"><?= h(t('home.featured.link')) ?> <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<section class="section why">
  <?php if (is_file(SITE_ROOT . '/assets/video/cta.mp4')): ?>
  <video class="ambient" data-ambient muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"><source src="/assets/video/cta.mp4" type="video/mp4"></video>
  <?php endif; ?>
  <div class="container">
    <div class="section-head section-head--center" data-reveal>
      <p class="eyebrow" style="justify-content:center"><?= brand(t('home.why.eyebrow')) ?></p>
      <h2><?= h(t('home.why.title')) ?></h2>
    </div>
    <div class="why-cols" data-reveal>
      <?php foreach (td('differentiators') as $d): ?>
      <div class="why-col">
        <?= icon($d['icon'], 'why-col__icon') ?>
        <h3><?= h($d['title']) ?></h3>
        <p><?= h($d['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/templates/clients.php'; ?>

<?php require __DIR__ . '/templates/topics.php'; ?>

<?php require __DIR__ . '/templates/reviews.php'; ?>

<section class="section section--alt">
  <div class="container--narrow">
    <div class="section-head section-head--center" data-reveal>
      <h2><?= h(t('home.faq.title')) ?></h2>
    </div>
    <div class="faq-list" data-reveal>
      <?php foreach ($homeFaq as $item): ?>
      <div class="faq-item">
        <button type="button" class="faq-item__q" aria-expanded="false"><?= h($item[0]) ?> <?= icon('chevron-down') ?></button>
        <div class="faq-item__a"><p><?= h($item[1]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/templates/cta-band.php'; ?>

<?php $extraScripts = [asset('/assets/js/reviews.js'), asset('/assets/js/showcase.js')]; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>
