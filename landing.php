<?php
/**
 * SEO vstupná stránka (tvorba webstránok, web na mieru, tvorba e-shopov, svadobná fotografia, SEO...).
 * Obsah je v inc/landing.php, adresa /{slug} sa mapuje cez .htaccess.
 */
require_once __DIR__ . '/inc/functions.php';

$pages = landing_pages();
$slug = isset($_GET['slug']) ? (string)$_GET['slug'] : '';
$lp = $pages[$slug] ?? null;

if (!$lp) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $lp['title'];
$pageDesc = $lp['desc'];
$activeNav = 'services';
$canonical = site_url(lang_path('/' . $slug));

// projekty / galéria do sekcie "ukážky"
$showcase = [];
$gallery = [];
if (get_category_by_slug((string)$lp['projects'])) {
    $showcase = array_slice(get_projects($lp['projects']), 0, 3);
} else {
    $p = get_project_by_slug($lp['projects']);
    if ($p) {
        $gallery[] = $p['cover_image'];
        foreach (get_project_images((int)$p['id']) as $im) {
            $gallery[] = $im['image_path'];
        }
        $gallery = array_slice(array_values(array_unique(array_filter($gallery))), 0, 8);
    }
}

// štruktúrované dáta: služba, FAQ, omrvinková navigácia
$ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => $lp['nav'],
            'description' => $lp['desc'],
            'provider' => ['@id' => site_url('/#organization')],
            'areaServed' => ['SK', 'CZ'],
            'url' => $canonical,
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type' => 'Question',
                'name' => $f[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ], $lp['faq']),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Clicki', 'item' => site_url(lang_path('/'))],
                ['@type' => 'ListItem', 'position' => 2, 'name' => t('nav.services'), 'item' => site_url(lang_path('/sluzby'))],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $lp['nav'], 'item' => $canonical],
            ],
        ],
    ],
];
$headExtra = '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . "</script>\n";

$ctaTitle = $lp['cta'];
$ctaText = t('cta.subtitle');
$ctaButton = t('cta.button');
$ctaTopic = topic_for($slug);

require __DIR__ . '/templates/header.php';
?>

<?php
// tvar znaku podľa témy stránky
$lpShapes = ['tvorba-webstranok' => 'web', 'web-na-mieru' => 'code', 'tvorba-eshopov' => 'cart', 'svadobna-fotografia' => 'photo', 'portretna-fotografia' => 'photo', 'rodinna-fotografia' => 'photo', 'seo-optimalizacia' => 'seo', 'sprava-webu' => 'wrench', 'zrychlenie-webu' => 'seo', 'redizajn-webu' => 'pen', 'tvorba-webovych-aplikacii' => 'app', 'socialne-siete' => 'share', 'graficky-dizajn' => 'pen'];
$hero = ['eyebrow' => $lp['eyebrow'], 'title' => h($lp['h1']), 'lead' => $lp['lead'],
    'shapes' => [($lpShapes[$slug] ?? 'web') => $lp['nav'], 'logo' => 'Clicki'],
    'before' => '<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="/">Clicki</a> <span>/</span> <a href="/sluzby">' . h(t('nav.services')) . '</a> <span>/</span> <span aria-current="page">' . h($lp['nav']) . '</span></nav>',
    'actions' => '<a href="' . h(topic_url(topic_for($slug))) . '" class="btn btn--primary">' . h($lp['cta']) . ' ' . icon('arrow-right') . '</a><a href="/kontakt" class="btn btn--ghost">' . h(t('nav.contact')) . '</a>'];
require __DIR__ . '/templates/sub-hero.php';
?>

<section class="section section--tight">
  <?php require __DIR__ . '/templates/lp-sections.php'; ?>
</section>

<?php if ($gallery): ?>
<section class="section section--tight">
  <div class="container">
    <div class="lp-gallery" data-reveal>
      <?php foreach ($gallery as $i => $img): ?>
      <img src="<?= h($img) ?>" alt="<?= h($lp['nav'] . ' — ' . t('lp.sample') . ' ' . ($i + 1)) ?>" loading="lazy">
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section process" data-process>
  <div class="container">
    <div class="section-head" data-reveal>
      <h2><?= h($lp['nav']) ?>: <?= h(t('lp.how')) ?></h2>
    </div>
    <ol class="timeline" data-reveal>
      <?php foreach ($lp['steps'] as $i => $st): ?>
      <li class="timeline__step" data-n="<?= sprintf('%02d', $i + 1) ?>">
        <span class="timeline__node"><?= icon(['mail', 'palette', 'code', 'shield'][$i] ?? 'check') ?></span>
        <h3><?= h($st[0]) ?></h3>
        <p><?= h($st[1]) ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<?php if ($showcase): ?>
<section class="section">
  <div class="container">
    <div class="more-projects__head">
      <h2><?= h($lp['nav']) ?>: <?= h(t('lp.work')) ?></h2>
      <a href="/portfolio" class="btn btn--ghost btn--sm"><?= h(t('project.more_all')) ?> <?= icon('arrow-right') ?></a>
    </div>
    <div class="works__grid works__grid--<?= (($p0 = reset($showcase))['category_slug'] ?? '') === 'foto' ? 'foto' : 'three' ?>">
      <?php foreach ($showcase as $p): ?>
      <?php require __DIR__ . '/templates/work-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section--alt">
  <div class="container--narrow">
    <div class="section-head section-head--center" data-reveal>
      <h2><?= h(t('lp.faq')) ?></h2>
    </div>
    <div class="faq-list" data-reveal>
      <?php foreach ($lp['faq'] as $item): ?>
      <div class="faq-item">
        <button type="button" class="faq-item__q" aria-expanded="false"><?= h($item[0]) ?> <?= icon('chevron-down') ?></button>
        <div class="faq-item__a"><p><?= h($item[1]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section topics">
  <div class="container">
    <canvas class="globe" data-globe aria-hidden="true"></canvas>
    <div class="section-head" data-reveal>
      <h2><?= h(t('lp.related')) ?></h2>
    </div>
    <ul class="topic-links" data-reveal>
      <?php foreach ($lp['related'] as $rs): if (!isset($pages[$rs])) continue; ?>
      <li><a href="/<?= h($rs) ?>"><?= h($pages[$rs]['nav']) ?> <?= icon('arrow-up-right') ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php require __DIR__ . '/templates/cta-band.php'; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>
