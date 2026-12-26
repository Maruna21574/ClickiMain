<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.services_title');
$pageDesc = t('meta.services_desc');
$activeNav = 'services';

$services = td('services');
$serviceIcons = [
    'web' => 'code',
    'seo' => 'search',
    'sprava-webu' => 'shield',
    'socialne-siete' => 'share',
    'grafika' => 'palette',
    'foto' => 'camera',
];
// obrázky pre vizuály pri službách — berú sa z portfólia, chýbajúce projekty sa preskočia
$cover = function (string $slug): ?array {
    $p = get_project_by_slug($slug);
    if (!$p || empty($p['cover_image'])) return null;
    return ['src' => $p['cover_image'], 'url' => preg_replace('#^https?://(www\.)?#i', '', rtrim($p['live_url'] ?? '', '/')), 'id' => (int)$p['id']];
};
$photoSlugs = ['svadobna-fotografia', 'portretna-fotografia', 'eventova-fotografia', 'rodinna-fotografia', 'tehotenska-fotografia', 'atelierova-fotografia'];
$photoCovers = array_values(array_filter(array_map($cover, $photoSlugs)));
// 12 fotiek do mriežky + 4 do "stories": titulky albumov doplnené fotkami zo svadobného albumu
$social = array_column($photoCovers, 'src');
if ($photoCovers) {
    foreach (array_slice(get_project_images($photoCovers[0]['id']), 0, 16 - count($social)) as $im) {
        $social[] = $im['image_path'];
    }
}
$photoBySlug = array_column(array_filter(array_map(fn($s) => ($c = $cover($s)) ? ['slug' => $s, 'src' => $c['src']] : null, $photoSlugs)), 'src', 'slug');
$media = [
    'web' => array_values(array_filter([$cover('hotel-hradok'), $cover('regen-zilina-masaze')])),
    'seo_bg' => $cover('makiva-epoxidovy-nabytok')['src'] ?? null,
    'social' => array_slice($social, 0, 12),
    'stories' => array_slice($social, 12, 4),
    'photos' => array_values(array_filter([$photoBySlug['svadobna-fotografia'] ?? null, $photoBySlug['portretna-fotografia'] ?? null, $photoBySlug['rodinna-fotografia'] ?? null])),
];

require __DIR__ . '/templates/header.php';
?>

<?php
$hero = ['eyebrow' => t('services.hero.eyebrow'), 'title' => h(t('services.hero.title')), 'lead' => t('services.hero.subtitle'),
    'shapes' => ['web' => t('hero.morph.web'), 'seo' => 'SEO', 'wrench' => $services['sprava-webu']['title'] ?? '', 'share' => $services['socialne-siete']['title'] ?? '', 'pen' => $services['grafika']['title'] ?? '', 'photo' => t('hero.morph.photo')]];
require __DIR__ . '/templates/sub-hero.php';
?>

<?php $lpMap = ['web' => 'tvorba-webstranok', 'seo' => 'seo-optimalizacia', 'sprava-webu' => 'sprava-webu', 'socialne-siete' => 'socialne-siete', 'grafika' => 'graficky-dizajn', 'foto' => 'svadobna-fotografia']; ?>
<section class="section section--tight svc" data-svc id="vyber">
  <div class="container">
    <h2 class="svc__question"><?= h(t('services.need_title')) ?></h2>

    <div class="svc__pick" role="tablist" aria-label="<?= h(t('services.nav')) ?>">
      <?php foreach ($services as $slug => $svc): ?>
      <button type="button" role="tab" class="svc__card" data-go="<?= h($slug) ?>" aria-controls="s-<?= h($slug) ?>">
        <span class="svc__icon"><?= icon($serviceIcons[$slug] ?? 'star') ?></span>
        <span class="svc__need"><?= h(t('services.need.' . $slug)) ?></span>
        <strong><?= h($svc['title']) ?></strong>
      </button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($services as $slug => $svc): ?>
    <article class="svc__panel" id="s-<?= h($slug) ?>" data-panel="<?= h($slug) ?>" role="tabpanel">
      <div class="svc__body">
        <h2><?= h($svc['title']) ?></h2>
        <p class="svc__lead"><?= h($svc['lead']) ?></p>
        <div class="service-detail__actions">
          <a href="<?= h(topic_url(topic_for($slug))) ?>" class="btn btn--primary"><?= h(t('services.cta')) ?> <?= icon('arrow-right') ?></a>
          <?php if (isset($lpMap[$slug])): ?><a href="/<?= h($lpMap[$slug]) ?>" class="btn btn--ghost"><?= h(landing_pages()[$lpMap[$slug]]['nav']) ?> <?= icon('arrow-right') ?></a><?php endif; ?>
        </div>
      </div>
      <div class="service-detail__visual" data-reveal>
        <?php require __DIR__ . '/templates/service-visual.php'; ?>
      </div>
      <div class="svc__list">
        <h3><?= h(t('services.bullets_title')) ?></h3>
        <ul class="svc__checks">
          <?php foreach ($svc['bullets'] as $b): ?><li><?= icon('check') ?> <span><?= h($b) ?></span></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="svc__list">
        <h3><?= h(t('services.deliverables_title')) ?></h3>
        <ul class="svc__checks svc__checks--get">
          <?php foreach ($svc['deliverables'] as $d): ?><li><?= icon('arrow-right') ?> <span><?= h($d) ?></span></li><?php endforeach; ?>
        </ul>
      </div>
      <div class="svc__end">
        <a href="<?= h(topic_url(topic_for($slug))) ?>" class="btn btn--primary"><?= h(t('services.cta')) ?> <?= icon('arrow-right') ?></a>
        <a href="#spat" class="btn btn--ghost"><?= icon('phone') ?> <?= h(t('cb.button')) ?></a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head" data-reveal>
      <h2><?= h(t('home.process.title')) ?></h2>
    </div>
    <ol class="svc-steps" data-reveal>
      <?php foreach (td('process') as $i => $step): ?>
      <li><b><?= sprintf('%02d', $i + 1) ?></b><h3><?= h($step['title']) ?></h3><p><?= h($step['desc']) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section">
  <div class="container--narrow">
    <div class="section-head section-head--center" data-reveal>
      <h2><?= h(t('contact.faq.title')) ?></h2>
    </div>
    <div class="faq-list" data-reveal>
      <?php foreach (td('faq') as $item): ?>
      <div class="faq-item">
        <button type="button" class="faq-item__q" aria-expanded="false"><?= h($item['q']) ?> <?= icon('chevron-down') ?></button>
        <div class="faq-item__a"><p><?= h($item['a']) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/templates/topics.php'; ?>

<?php require __DIR__ . '/templates/cta-band.php'; ?>

<?php $extraScripts = [asset('/assets/js/services.js')]; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>
